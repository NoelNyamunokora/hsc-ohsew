ged_at' => now(),
            'ministry_hr_logged_by' => Auth::id(),
        ]);

        return redirect()->route('ministry-hr.dashboard')
            ->with('success', 'Documents scanned and uploaded. Case ready for Permanent Secretary review.');
    }
}
_date' => $request->documents_scanned_date,
            'scanned_by_user_id' => Auth::id(),
            'uploaded_files' => $uploadedFiles,
            'logged_into_system_date' => now(),
            'digital_file_reference' => $request->digital_file_reference,
            'digital_system_notes' => $request->digital_system_notes,
            'ready_for_permanent_secretary' => true,
        ]);

        $incident->update([
            'status' => 'awaiting_permanent_secretary_review',
            'ministry_hr_logquest->file('scanned_documents') as $file) {
                $path = $file->store('ministry-documents/' . $incident->id, 'private');
                $uploadedFiles[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }

        $incident->ministryHrDocument->update([
            'documents_scanned
    }

    public function uploadScannedDocuments(Request $request, Incident $incident)
    {
        $request->validate([
            'documents_scanned_date' => ['required', 'date'],
            'scanned_documents.*' => ['required', 'file', 'max:10240'],
            'digital_file_reference' => ['required', 'string'],
            'digital_system_notes' => ['nullable', 'string'],
        ]);

        $uploadedFiles = [];
        
        if ($request->hasFile('scanned_documents')) {
            foreach ($re 'MOH-' . date('Y') . '-' . str_pad($incident->id, 6, '0', STR_PAD_LEFT);
            $incident->ministry_case_file_number = $caseNumber;
        }

        $incident->update([
            'status' => 'ministry_documents_received',
            'ministry_hr_notes' => $validated['documents_received_notes'] ?? null,
        ]);

        return redirect()->route('ministry-hr.dashboard')
            ->with('success', 'Physical documents received and logged. Case file number: ' . $incident->ministry_case_file_number);classification' => ['required', 'in:minor,moderate,severe,critical,permanent_disability'],
            'urgency_level' => ['required', 'in:normal,urgent,critical'],
            'special_considerations' => ['nullable', 'string'],
        ]);

        $ministryDoc = MinistryHRDocument::updateOrCreate(
            ['incident_id' => $incident->id],
            array_merge(['uploaded_by_user_id' => Auth::id()], $validated)
        );

        if (!$incident->ministry_case_file_number) {
            $caseNumber ='medical_certificates_received' => ['boolean'],
            'witness_statements_received' => ['boolean'],
            'investigation_report_received' => ['boolean'],
            'other_documents_received' => ['nullable', 'string'],
            'documents_legible' => ['required', 'boolean'],
            'documents_complete' => ['required', 'boolean'],
            'missing_or_illegible_notes' => ['nullable', 'string'],
            'case_summary' => ['required', 'string', 'min:50'],
            'injury_severity__date' => ['required', 'date'],
            'received_from' => ['required', 'string'],
            'documents_received_notes' => ['nullable', 'string'],
            'injury_on_duty_form_received' => ['required', 'boolean'],
            'supervisor_verification_received' => ['required', 'boolean'],
            'hr_leave_history_received' => ['required', 'boolean'],
            'clinical_assessment_received' => ['required', 'boolean'],
            'pmd_review_received' => ['required', 'boolean'],
            ,
            'reporter',
            'verifiedBy',
            'hrProcessedBy',
            'clinicalAssessmentCompletedBy',
            'clinicalAssessment',
            'pmdReviewedBy',
            'provincialMedicalReview',
            'ministryHrDocument'
        ]);

        return view('incidents.ministry-hr-receive', compact('incident'));
    }

    public function receiveDocuments(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'physical_documents_receivedy', 'ministryHrDocument'])
            ->latest('ministry_hr_logged_at')
            ->take(10)
            ->get();

        return view('dashboards.ministry-hr-director', compact(
            'newCases',
            'documentsReceived',
            'readyForPS',
            'processedCases'
        ));
    }

    public function showIncident(Incident $incident)
    {
        $incident->load([
            'facility',
            'facility.province',
            'facility.district',
            'department';

        $readyForPS = Incident::where('assigned_ministry_hr_director_id', $user->id)
            ->whereHas('ministryHrDocument', function ($query) {
                $query->where('ready_for_permanent_secretary', true)
                      ->whereNull('submitted_to_permanent_secretary_at');
            })
            ->with(['facility', 'ministryHrDocument'])
            ->latest()
            ->get();

        $processedCases = Incident::where('ministry_hr_logged_by', $user->id)
            ->with(['facilitncialMedicalReview', 'pmdReviewedBy'])
            ->latest('ministry_hr_received_at')
            ->get();

        $documentsReceived = Incident::where('assigned_ministry_hr_director_id', $user->id)
            ->where('status', 'awaiting_ministry_hr_processing')
            ->whereHas('ministryHrDocument', function ($query) {
                $query->where('ready_for_permanent_secretary', false);
            })
            ->with(['facility', 'ministryHrDocument'])
            ->latest()
            ->get()Models\Incident;
use App\Models\MinistryHRDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MinistryHRDirectorController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $newCases = Incident::where('assigned_ministry_hr_director_id', $user->id)
            ->where('status', 'awaiting_ministry_hr_processing')
            ->whereNull('ministry_hr_logged_at')
            ->with(['facility', 'provi<?php

namespace App\Http\Controllers;

use App\