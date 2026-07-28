<?php

namespace App\Http\Controllers;

use App\Models\InjuryLeave;
use App\Models\Claim;
use App\Models\User;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HRDashboardController extends Controller
{
    /**
     * List all incidents for HR processing.
     */
    public function incidentsList()
    {
        $incidents = Incident::with(['facility', 'department', 'verifiedBy'])
            ->where(function ($query) {
                $query->where('status', 'pending_hr_review')
                    ->orWhere('status', 'hr_acknowledged')
                    ->orWhere('status', 'awaiting_additional_documents')
                    ->orWhere('status', 'hr_documents_complete');
            })
            ->latest()
            ->paginate(20);

        return view('hr.incidents-list', compact('incidents'));
    }

    /**
     * Show the HR Officer dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Pending incidents assigned to this HR officer (not yet acknowledged)
        $pendingIncidents = Incident::where('assigned_hr_officer_id', $user->id)
            ->where('status', 'pending_hr_review')
            ->where('hr_acknowledged_receipt', false)
            ->with(['facility', 'department', 'verifiedBy', 'referredMedicalPractitioner'])
            ->latest('hr_received_at')
            ->get();

        // Acknowledged but awaiting additional documents
        $awaitingDocuments = Incident::where('assigned_hr_officer_id', $user->id)
            ->where('status', 'awaiting_additional_documents')
            ->with(['facility', 'department'])
            ->latest()
            ->get();

        // Ready to forward to DMO (acknowledged + documents complete)
        $readyForDMO = Incident::where('assigned_hr_officer_id', $user->id)
            ->where('hr_acknowledged_receipt', true)
            ->where('status', 'hr_documents_complete')
            ->with(['facility', 'department'])
            ->latest()
            ->get();

        // Recently processed by this HR officer
        $processedIncidents = Incident::where('hr_processed_by_user_id', $user->id)
            ->with(['facility', 'department'])
            ->latest('hr_processed_at')
            ->take(10)
            ->get();

        $activeLeaves = InjuryLeave::where('status', 'active')->count();
        $pendingClaims = Claim::where('status', 'submitted')->count();

        $hrOfficerName = $user->full_name;

        return view('dashboards.hr', compact(
            'pendingIncidents',
            'awaitingDocuments',
            'readyForDMO',
            'processedIncidents',
            'activeLeaves',
            'pendingClaims',
            'hrOfficerName'
        ));
    }

    /**
     * Show incident for HR processing.
     */
    public function showIncident(Incident $incident)
    {
        $incident->load([
            'facility',
            'department',
            'designation',
            'reporter',
            'assignedSupervisor',
            'verifiedBy',
            'referredMedicalPractitioner',
            'medicalReportUploadedBy'
        ]);

        // Get worker's previous injury leaves for leave history
        $previousLeaves = InjuryLeave::whereHas('incident', function ($query) use ($incident) {
            $query->where('worker_employee_id', $incident->worker_employee_id);
        })
        ->orWhere(function ($query) use ($incident) {
            if ($incident->reported_by_user_id) {
                $query->where('user_id', $incident->reported_by_user_id);
            }
        })
        ->with('incident')
        ->orderBy('start_date', 'desc')
        ->get();

        // Get all employees for worker selection autocomplete
        $employees = User::where('status', 'active')->get();

        return view('incidents.hr-process', compact('incident', 'previousLeaves', 'employees'));
    }

    /**
     * Acknowledge receipt of incident from supervisor.
     */
    public function acknowledgeReceipt(Request $request, Incident $incident)
    {
        $request->validate([
            'hr_acknowledgment_notes' => ['nullable', 'string'],
        ]);

        $incident->update([
            'hr_acknowledged_receipt' => true,
            'hr_acknowledged_at' => now(),
            'hr_acknowledgment_notes' => $request->hr_acknowledgment_notes,
            'status' => 'hr_acknowledged',
        ]);

        return redirect()->route('hr.incidents.show', $incident)
            ->with('success', 'Receipt acknowledged. You can now review documents and upload additional files.');
    }

    /**
     * Request additional documents from worker.
     */
    public function requestAdditionalDocuments(Request $request, Incident $incident)
    {
        $request->validate([
            'missing_documents_list' => ['required', 'string', 'min:10'],
            'request_notes' => ['nullable', 'string'],
        ]);

        $incident->update([
            'status' => 'awaiting_additional_documents',
            'missing_documents_list' => $request->missing_documents_list,
            'documents_request_notes' => $request->request_notes,
            'documents_requested_at' => now(),
            'documents_requested_by' => Auth::id(),
        ]);

        // TODO: Notify worker to upload missing documents

        return redirect()->route('hr.dashboard')
            ->with('info', 'Additional documents requested from worker. They will be notified to upload via case tracking.');
    }

    /**
     * Upload additional HR documents.
     */
    public function uploadDocuments(Request $request, Incident $incident)
    {
        $request->validate([
            'hr_documents.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'], // 10MB max
            'document_notes' => ['nullable', 'string'],
        ]);

        $uploadedFiles = $incident->hr_uploaded_documents ?? [];
        
        if ($request->hasFile('hr_documents')) {
            foreach ($request->file('hr_documents') as $file) {
                $path = $file->store('hr-documents/' . $incident->id, 'public');
                $uploadedFiles[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'uploaded_at' => now()->toDateTimeString(),
                    'uploaded_by' => Auth::id(),
                ];
            }
        }

        $incident->update([
            'hr_uploaded_documents' => $uploadedFiles,
            'hr_document_notes' => $request->document_notes,
        ]);

        return redirect()->route('hr.incidents.show', $incident)
            ->with('success', 'Documents uploaded successfully.');
    }

    /**
     * Mark documents as complete and forward to DMO.
     */
    public function forwardToDMO(Request $request, Incident $incident)
    {
        $request->validate([
            'forwarding_notes' => ['nullable', 'string'],
        ]);

        // Verify that medical report exists
        if (!$incident->medical_report_uploaded) {
            return back()->with('error', 'Cannot forward to DMO without medical report.');
        }

        // Verify that leave and claim are already created
        if (!$incident->claim) {
            return back()->with('error', 'Please create leave and compensation claim before forwarding to DMO.');
        }

        // Find DMO (District Medical Officer) - this is an administrative role
        $dmo = User::role('District Medical Officer')
            ->where('status', 'active')
            ->first();

        $incident->update([
            'status' => 'pending_dmo_review',
            'hr_processed_by_user_id' => Auth::id(),
            'hr_processed_at' => now(),
            'hr_forwarding_notes' => $request->forwarding_notes,
            'assigned_dmo_id' => $dmo ? $dmo->id : null,
            'dmo_received_at' => now(),
        ]);

        return redirect()->route('hr.incidents.show', $incident)
            ->with('success', 'Case forwarded to District Medical Officer (DMO) for review.');
    }

    /**
     * Verify documents against checklist.
     */
    public function verifyDocuments(Request $request, Incident $incident)
    {
        $request->validate([
            'document_review_notes' => ['nullable', 'string'],
        ]);

        $incident->update([
            'document_review_notes' => $request->document_review_notes,
            'status' => 'hr_documents_verified',
        ]);

        return redirect()->route('hr.incidents.show', $incident)
            ->with('success', 'Documents verified. You can now initiate leave and compensation processing.');
    }

    /**
     * Initiate compensatory sick leave and compensation claim.
     */
    public function initiateLeaveAndClaim(Request $request, Incident $incident)
    {
        $request->validate([
            'worker_user_id' => ['nullable', 'exists:users,id'],
            'leave_start_date' => ['required', 'date'],
            'leave_end_date' => ['nullable', 'date', 'after_or_equal:leave_start_date'],
            'leave_history_notes' => ['required', 'string', 'min:10'],
            'compensation_type' => ['required', 'in:temporary_disability,permanent_disability,medical_expenses,income_replacement'],
            'compensation_amount' => ['nullable', 'numeric', 'min:0'],
            'claim_notes' => ['required', 'string', 'min:10'],
            'hr_processing_notes' => ['nullable', 'string'],
        ]);

        // Create compensatory sick leave record
        // If worker_user_id not found in system, use null (will be populated later or manually)
        $leave = InjuryLeave::create([
            'user_id' => $request->worker_user_id,
            'incident_id' => $incident->id,
            'start_date' => $request->leave_start_date,
            'end_date' => $request->leave_end_date,
            'status' => 'active',
            'notes' => "COMPENSATORY SICK LEAVE (State Service Disability Benefits Act)\n" . $request->leave_history_notes,
        ]);

        // Create compensation claim
        $claimNumber = 'CLM-' . date('Y') . '-' . str_pad(Claim::count() + 1, 5, '0', STR_PAD_LEFT);
        
        $claim = Claim::create([
            'claim_number' => $claimNumber,
            'incident_id' => $incident->id,
            'submitted_by_user_id' => Auth::id(),
            'submission_date' => now(),
            'incident_date' => $incident->incident_date,
            'status' => 'submitted',
            'compensation_type' => $request->compensation_type,
            'compensation_amount' => $request->compensation_amount,
            'nssa_notes' => $request->claim_notes,
            'wcif_form_deadline' => $incident->incident_date->addDays(14), // 14 days from accident
        ]);

        // Link leave to claim
        $leave->update(['claim_id' => $claim->id]);

        // Update incident with processing information
        $incident->update([
            'status' => 'hr_documents_complete',
            'hr_processed_by_user_id' => Auth::id(),
            'hr_processed_at' => now(),
            'leave_history_notes' => $request->leave_history_notes,
            'hr_forwarding_notes' => $request->hr_processing_notes,
        ]);

        return redirect()->route('hr.incidents.show', $incident)
            ->with('success', "Compensatory leave and compensation claim initiated successfully. Claim #: {$claim->claim_number}");
    }

    /**
     * Submit WCIF Form No. 14 to NSSA office.
     * Uploads the completed form as attachment for record keeping.
     * Must be done within 14 days of the accident.
     */
    public function submitWcifForm(Request $request, Claim $claim)
    {
        $request->validate([
            'wcif_form_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'nssa_office_name' => ['required', 'string', 'max:255'],
            'nssa_office_contact' => ['required', 'string', 'max:255'],
            'wcif_form_notes' => ['nullable', 'string'],
        ]);

        // Check if deadline has passed
        $deadline = $claim->wcif_form_deadline ?? $claim->incident_date->addDays(14);
        $isOverdue = now()->isAfter($deadline);

        // Upload WCIF form file
        if ($request->hasFile('wcif_form_file')) {
            $file = $request->file('wcif_form_file');
            $path = $file->store('wcif-forms/' . $claim->id, 'public');
            
            $claim->update([
                'wcif_form_file_path' => $path,
                'wcif_form_original_name' => $file->getClientOriginalName(),
                'wcif_form_uploaded_at' => now(),
                'nssa_office_name' => $request->nssa_office_name,
                'nssa_office_contact' => $request->nssa_office_contact,
                'wcif_form_notes' => $request->wcif_form_notes,
            ]);
        }

        $message = 'WCIF Form No. 14 uploaded and attached to case successfully.';
        if ($isOverdue) {
            $message .= ' (Note: Submission is OVERDUE - uploaded after the 14-day deadline)';
        }

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * Show incidents awaiting additional documents from worker/supervisor.
     */
    public function awaitingDocuments(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_hr_officer_id', $user->id)
            ->where('status', 'awaiting_additional_documents');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', '%' . $search . '%')
                  ->orWhere('worker_first_name', 'like', '%' . $search . '%')
                  ->orWhere('worker_last_name', 'like', '%' . $search . '%')
                  ->orWhereHas('facility', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $incidents = $query->with(['facility', 'department', 'reporter'])
            ->latest()
            ->paginate(20);

        $pageTitle = 'Incidents Awaiting Additional Documents';

        return view('hr.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show incidents ready to forward to DMO.
     */
    public function readyForDmo(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_hr_officer_id', $user->id)
            ->where('hr_acknowledged_receipt', true)
            ->where('status', 'hr_acknowledged')
            ->whereNotNull('hr_processed_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', '%' . $search . '%')
                  ->orWhere('worker_first_name', 'like', '%' . $search . '%')
                  ->orWhere('worker_last_name', 'like', '%' . $search . '%')
                  ->orWhereHas('facility', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $incidents = $query->with(['facility', 'department', 'reporter'])
            ->latest('hr_processed_at')
            ->paginate(20);

        $pageTitle = 'Ready to Forward to DMO';

        return view('hr.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show recently processed incidents.
     */
    public function recentlyProcessed(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_hr_officer_id', $user->id)
            ->where('hr_acknowledged_receipt', true)
            ->whereNotNull('hr_processed_at')
            ->where('created_at', '>=', now()->subDays(30));

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', '%' . $search . '%')
                  ->orWhere('worker_first_name', 'like', '%' . $search . '%')
                  ->orWhere('worker_last_name', 'like', '%' . $search . '%')
                  ->orWhereHas('facility', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $incidents = $query->with(['facility', 'department', 'reporter'])
            ->latest('hr_processed_at')
            ->paginate(20);

        $pageTitle = 'Recently Processed Incidents';

        return view('hr.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

}