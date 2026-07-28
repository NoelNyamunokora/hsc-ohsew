<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupervisorDashboardController extends Controller
{
    /**
     * Show the supervisor's verification dashboard.
     * Displays incidents at each stage of the supervisor workflow.
     */
    public function index()
    {
        $user = Auth::user();

        // Disable caching to ensure live data
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        // 1. Pending Incident Verification - incidents submitted awaiting supervisor verification
        $pendingVerification = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'awaiting_supervisor_verification')
            ->with(['facility', 'department', 'reporter'])
            ->latest()
            ->get();

        // 2. Awaiting Medical Reports - incidents verified but medical report not yet uploaded
        $awaitingMedicalReports = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'awaiting_medical_report')
            ->with(['facility', 'department'])
            ->latest()
            ->get();

        // 3. Medical Reports Awaiting Acknowledgement - medical report uploaded (by worker or supervisor), awaiting supervisor acknowledgement
        $medicalReportsAwaitingAcknowledgement = Incident::where('assigned_supervisor_id', $user->id)
            ->whereIn('status', ['medical_report_received', 'pending_supervisor_approval'])
            ->with(['facility', 'department'])
            ->latest()
            ->get();

        // 4. Cases Forwarded to HR - supervisor has acknowledged and forwarded to HR
        $forwardedToHr = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'pending_hr_review')
            ->where('supervisor_acknowledged_medical_report', true)
            ->with(['facility', 'department', 'assignedHrOfficer'])
            ->latest()
            ->get();

        // 5. Returned Cases - HR has returned case for supervisor correction/additional information
        $returnedCases = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'returned_to_supervisor')
            ->with(['facility', 'department'])
            ->latest()
            ->get();

        return view('dashboards.supervisor', compact(
            'pendingVerification',
            'awaitingMedicalReports',
            'medicalReportsAwaitingAcknowledgement',
            'forwardedToHr',
            'returnedCases'
        ));
    }

    /**
     * Show incident details for supervisor action.
     * Route to appropriate view based on incident status.
     */
    public function showIncident(Incident $incident)
    {
        $incident->load(['facility', 'department', 'designation', 'reporter', 'medicalReportUploadedBy']);
        
        // Determine which action is needed based on status
        if ($incident->status === 'awaiting_supervisor_verification') {
            // Show verification form (verify incident + refer for medical exam)
            return view('incidents.supervisor.verify', compact('incident'));
        } elseif ($incident->status === 'awaiting_medical_report') {
            // Show medical report upload or referral reminder
            return view('incidents.supervisor.upload-medical', compact('incident'));
        } elseif ($incident->status === 'medical_report_received' || $incident->status === 'pending_supervisor_approval') {
            // Show acknowledge & forward to HR form
            // (medical_report_received = supervisor uploaded; pending_supervisor_approval = worker uploaded)
            return view('incidents.supervisor.acknowledge-forward', compact('incident'));
        } elseif ($incident->status === 'pending_hr_review') {
            // Show read-only case progress
            return view('incidents.supervisor.case-progress', compact('incident'));
        } elseif ($incident->status === 'returned_to_supervisor') {
            // HR returned case - show what needs correction
            return view('incidents.supervisor.returned-case', compact('incident'));
        }

        // Default: show incident details
        return view('incidents.supervisor.show', compact('incident'));
    }

    /**
     * Verify an incident (first step in supervisor workflow).
     * Supervisor confirms injury occurred on duty and decides if medical exam needed.
     */
    public function verifyIncident(Request $request, Incident $incident)
    {
        $request->validate([
            'verification_status' => ['required', 'in:verified,return_for_information'],
            'first_aid_administered' => ['required', 'boolean'],
            'verification_notes' => ['required', 'string', 'max:1000'],
            'medical_referral_required' => ['required', 'boolean'],
            'medical_referral_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($request->verification_status === 'return_for_information') {
            // Supervisor is returning incident for additional information
            $incident->update([
                'status' => 'returned_to_reporter',
                'verified_by_user_id' => Auth::id(),
                'verified_at' => now(),
                'verification_notes' => $request->verification_notes,
                'first_aid_administered' => $request->first_aid_administered,
            ]);

            return redirect()->route('supervisor.dashboard')
                ->with('success', 'Incident returned to reporter for additional information.');
        }

        // Verify the incident
        $incident->update([
            'verified_by_user_id' => Auth::id(),
            'verified_at' => now(),
            'verification_notes' => $request->verification_notes,
            'first_aid_administered' => $request->first_aid_administered,
        ]);

        // Determine next status based on medical referral
        if ($request->medical_referral_required) {
            // Refer for medical examination - worker must get medical report
            $incident->update([
                'status' => 'awaiting_medical_report',
                'medical_referral_date' => now(),
                'medical_referral_notes' => $request->medical_referral_notes,
            ]);

            $message = 'Incident verified. Employee referred for medical examination.';
        } else {
            // No medical exam needed - forward directly to HR
            $this->assignHrOfficer($incident);

            $incident->update([
                'status' => 'pending_hr_review',
            ]);

            $message = 'Incident verified and forwarded to HR for processing.';
        }

        return redirect()->route('supervisor.dashboard')
            ->with('success', $message);
    }

    /**
     * Upload medical report.
     * Supervisor can upload medical report if worker has not already done so.
     */
    public function uploadMedicalReport(Request $request, Incident $incident)
    {
        $request->validate([
            'medical_report_files' => ['required', 'array'],
            'medical_report_files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $uploadedFiles = [];
        
        if ($request->hasFile('medical_report_files')) {
            foreach ($request->file('medical_report_files') as $file) {
                $path = $file->store('medical-reports/' . $incident->id, 'public');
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
            'medical_report_uploaded' => true,
            'medical_report_uploaded_at' => now(),
            'medical_report_uploaded_by' => Auth::id(),
            'medical_report_files' => $uploadedFiles,
            'status' => 'medical_report_received',
        ]);

        return redirect()->route('supervisor.incidents.show', $incident)
            ->with('success', 'Medical report uploaded. You can now acknowledge and forward to HR.');
    }

    /**
     * Acknowledge receipt of medical report and forward to HR.
     * Supervisor is NOT approving - only acknowledging receipt.
     * HR will do the actual assessment and approval.
     */
    public function acknowledgeMedicalReport(Request $request, Incident $incident)
    {
        $request->validate([
            'acknowledgement_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (!$incident->medical_report_uploaded) {
            return back()->with('error', 'Cannot forward - medical report not yet uploaded.');
        }

        // Assign to HR Officer
        $this->assignHrOfficer($incident);

        $incident->update([
            'status' => 'pending_hr_review',
            'supervisor_acknowledged_medical_report' => true,
            'supervisor_acknowledged_at' => now(),
            'supervisor_acknowledgment_notes' => $request->acknowledgement_notes,
            'forwarded_to_hr_with_medical' => true,
            'forwarded_to_hr_at' => now(),
        ]);

        return redirect()->route('supervisor.dashboard')
            ->with('success', 'Medical report acknowledged and case forwarded to HR. Supervisor role is now complete for this case.');
    }

    /**
     * Helper: Assign HR Officer to case based on facility/district.
     * Priority: 
     * 1. HR Officer at the same facility
     * 2. HR Officer in the same district
     * 3. If no HR officer in district, skip to DMO (escalate to clinical assessment)
     */
    private function assignHrOfficer(Incident $incident)
    {
        $facility = $incident->facility;
        
        if (!$facility) {
            return; // No facility, can't assign
        }

        // Priority 1: HR Officer at the same facility
        $hrOfficer = User::role('Human Resources Officer')
            ->where('status', 'active')
            ->where('facility_id', $facility->id)
            ->first();

        // Priority 2: HR Officer in the same district (if facility is in a district)
        if (!$hrOfficer && $facility->district_id) {
            $hrOfficer = User::role('Human Resources Officer')
                ->where('status', 'active')
                ->whereHas('facility', function ($q) use ($facility) {
                    $q->where('district_id', $facility->district_id);
                })
                ->first();
        }

        // Priority 3: If no HR officer found in the district, skip HR and go to DMO
        if (!$hrOfficer && $facility->district_id) {
            // No HR officer in district - escalate directly to DMO
            $this->assignDmo($incident);
            return;
        }

        // Assign HR Officer if found
        if ($hrOfficer) {
            $incident->update([
                'assigned_hr_officer_id' => $hrOfficer->id,
                'hr_received_at' => now(),
            ]);
        }
    }

    /**
     * Helper: Assign DMO (District Medical Officer) to case.
     * Used when escalating directly from supervisor (no HR officer available).
     */
    private function assignDmo(Incident $incident)
    {
        $facility = $incident->facility;
        
        if (!$facility || !$facility->district_id) {
            return; // No district, can't assign DMO
        }

        // Find active District Medical Officer in the same district
        $dmo = User::role('District Medical Officer')
            ->where('status', 'active')
            ->whereHas('facility', function ($q) use ($facility) {
                $q->where('district_id', $facility->district_id);
            })
            ->first();

        if ($dmo) {
            $incident->update([
                'assigned_dmo_id' => $dmo->id,
                'dmo_received_at' => now(),
                'status' => 'pending_dmo_review', // Skip HR stage, go directly to DMO
            ]);
        }
    }

    /**
     * View case progress timeline (read-only).
     * Supervisor can track case after forwarding to HR.
     */
    public function viewCaseProgress(Incident $incident)
    {
        $incident->load([
            'facility', 'department', 'reporter', 'verifiedBy',
            'assignedHrOfficer', 'assignedDmo', 'assignedPmd',
            'assignedMinistryHrDirector', 'assignedPermanentSecretary'
        ]);

        return view('incidents.supervisor.case-progress', compact('incident'));
    }

    /**
     * Show pending verification list page with live data and search.
     */
    public function pendingVerificationList(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'awaiting_supervisor_verification');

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

        $pageTitle = 'Pending Verification';

        return view('supervisor.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show awaiting medical reports list page with live data and search.
     */
    public function awaitingMedicalList(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'awaiting_medical_report');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', '%' . $search . '%')
                  ->orWhere('worker_first_name', 'like', '%' . $search . '%')
                  ->orWhere('worker_last_name', 'like', '%' . $search . '%');
            });
        }

        $incidents = $query->with(['facility', 'department'])
            ->latest()
            ->paginate(20);

        $pageTitle = 'Awaiting Medical Reports';

        return view('supervisor.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show medical reports list page with live data and search.
     */
    public function medicalReportsList(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_supervisor_id', $user->id)
            ->whereIn('status', ['medical_report_received', 'pending_supervisor_approval']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', '%' . $search . '%')
                  ->orWhere('worker_first_name', 'like', '%' . $search . '%')
                  ->orWhere('worker_last_name', 'like', '%' . $search . '%');
            });
        }

        $incidents = $query->with(['facility', 'department'])
            ->latest()
            ->paginate(20);

        $pageTitle = 'Medical Reports Ready for Acknowledgment';

        return view('supervisor.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show forwarded to HR list page with live data and search.
     */
    public function forwardedList(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_supervisor_id', $user->id)
            ->where('status', 'pending_hr_review')
            ->where('supervisor_acknowledged_medical_report', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', '%' . $search . '%')
                  ->orWhere('worker_first_name', 'like', '%' . $search . '%')
                  ->orWhere('worker_last_name', 'like', '%' . $search . '%');
            });
        }

        $incidents = $query->with(['facility', 'department', 'assignedHrOfficer'])
            ->latest()
            ->paginate(20);

        $pageTitle = 'Forwarded to HR';

        return view('supervisor.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }
}
