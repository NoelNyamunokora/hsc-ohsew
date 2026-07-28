<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\ProvincialMedicalReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PMDDashboardController extends Controller
{
    /**
     * Show the PMD (Provincial Medical Director) dashboard.
     * PMD reviews cases escalated from DMO and initiates Medical Board assessments.
     */
    public function index()
    {
        $user = Auth::user();

        // Cases awaiting PMD acknowledgment from DMO escalation
        $pendingAcknowledgment = Incident::where('assigned_pmd_id', $user->id)
            ->where('status', 'dmo_assessed')
            ->where('pmd_acknowledged_at', null)
            ->with(['facility', 'assignedDmo', 'assignedHrOfficer'])
            ->latest('pmd_received_at')
            ->get();

        // Cases acknowledged and awaiting review
        $awaitingReview = Incident::where('assigned_pmd_id', $user->id)
            ->where('status', 'dmo_assessed')
            ->where('pmd_acknowledged_at', '!=', null)
            ->where('pmd_review_completed_at', null)
            ->with(['facility', 'assignedDmo'])
            ->latest('pmd_acknowledged_at')
            ->get();

        // Cases reviewed and escalated to Medical Board
        $escalatedToMedicalBoard = Incident::where('assigned_pmd_id', $user->id)
            ->where('status', 'awaiting_medical_board')
            ->with(['facility', 'medicalBoardAssessment'])
            ->latest('pmd_review_completed_at')
            ->take(10)
            ->get();

        // Dashboard stats
        $totalIncidents = Incident::where('assigned_pmd_id', $user->id)->count();
        $totalFacilities = Incident::where('assigned_pmd_id', $user->id)->distinct('facility_id')->count();
        $pendingVerifications = $pendingAcknowledgment->count();
        $escalatedIncidents = $escalatedToMedicalBoard->count();
        $pendingClaims = Incident::where('assigned_pmd_id', $user->id)
            ->whereIn('status', ['awaiting_medical_board', 'medical_board_assessment', 'awaiting_compensation_action'])
            ->count();

        // Chart 1 Data: Incidents by Facility Type
        $incidentsByFacilityType = Incident::where('assigned_pmd_id', $user->id)
            ->join('facilities', 'incidents.facility_id', '=', 'facilities.id')
            ->join('facility_types', 'facilities.facility_type_id', '=', 'facility_types.id')
            ->select('facility_types.name as facility_type', \DB::raw('COUNT(incidents.id) as count'))
            ->groupBy('facility_types.id', 'facility_types.name')
            ->get();

        // Format facility type data for chart
        $facilityTypeLabels = $incidentsByFacilityType->pluck('facility_type')->toArray();
        $facilityTypeCounts = $incidentsByFacilityType->pluck('count')->toArray();

        // Chart 2 Data: Incident Status Distribution
        $incidentsByStatus = Incident::where('assigned_pmd_id', $user->id)
            ->select('status', \DB::raw('COUNT(id) as count'))
            ->groupBy('status')
            ->get();

        // Format status data with readable labels
        $statusMap = [
            'dmo_assessed' => 'Pending Acknowledgment',
            'awaiting_medical_board' => 'Awaiting Review',
            'medical_board_assessment' => 'Medical Board Assessment',
            'awaiting_compensation_action' => 'Escalated',
            'completed' => 'Completed',
        ];

        $statusLabels = [];
        $statusCounts = [];
        foreach ($incidentsByStatus as $statusRecord) {
            $statusLabels[] = $statusMap[$statusRecord->status] ?? ucfirst(str_replace('_', ' ', $statusRecord->status));
            $statusCounts[] = $statusRecord->count;
        }

        // Colors for charts
        $facilityTypeColors = ['#0d7a3d', '#1bb74d', '#06b6d4', '#8b5cf6', '#f59e0b', '#ef4444'];
        $statusColors = ['#fbbf24', '#3b82f6', '#8b5cf6', '#ef4444', '#0d7a3d'];

        return view('dashboards.provincial', compact(
            'pendingAcknowledgment',
            'awaitingReview',
            'escalatedToMedicalBoard',
            'totalIncidents',
            'totalFacilities',
            'pendingVerifications',
            'escalatedIncidents',
            'pendingClaims',
            'facilityTypeLabels',
            'facilityTypeCounts',
            'facilityTypeColors',
            'statusLabels',
            'statusCounts',
            'statusColors'
        ));
    }

    /**
     * Show all incidents assigned to PMD.
     */
    public function allIncidents(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        $status = $request->get('status');

        $query = Incident::where('assigned_pmd_id', $user->id);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('case_number', 'like', '%' . $search . '%')
                  ->orWhere('injury_description', 'like', '%' . $search . '%')
                  ->orWhereHas('facility', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Status filter
        if ($status) {
            $query->where('status', $status);
        }

        $incidents = $query->with(['facility', 'assignedDmo', 'reporter'])
            ->latest('created_at')
            ->paginate(20);

        return view('pmd.incidents-list', compact('incidents', 'search', 'status'));
    }

    /**
     * Show incidents pending PMD acknowledgment.
     */
    public function pendingAcknowledgment(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_pmd_id', $user->id)
            ->where('status', 'dmo_assessed')
            ->where('pmd_acknowledged_at', null);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('case_number', 'like', '%' . $search . '%')
                  ->orWhere('injury_description', 'like', '%' . $search . '%')
                  ->orWhereHas('facility', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $incidents = $query->with(['facility', 'assignedDmo', 'reporter'])
            ->latest('pmd_received_at')
            ->paginate(20);

        $pageTitle = 'Pending Acknowledgment';

        return view('pmd.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show escalated cases (awaiting medical board assessment).
     */
    public function escalatedCases(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = Incident::where('assigned_pmd_id', $user->id)
            ->where('status', 'awaiting_medical_board');

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('case_number', 'like', '%' . $search . '%')
                  ->orWhere('injury_description', 'like', '%' . $search . '%')
                  ->orWhereHas('facility', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $incidents = $query->with(['facility', 'medicalBoardAssessment', 'reporter'])
            ->latest('pmd_review_completed_at')
            ->paginate(20);

        $pageTitle = 'Escalated Cases';

        return view('pmd.incidents-list', compact('incidents', 'search', 'pageTitle'));
    }

    /**
     * Show incident for PMD review of DMO escalation.
     * PMD reviews the case and can escalate to Medical Board.
     */
    public function showIncident(Incident $incident)
    {
        // Load all related data for comprehensive review
        $incident->load([
            'facility',
            'facility.province',
            'facility.district',
            'department',
            'designation',
            'reporter',
            'assignedSupervisor',
            'verifiedBy',
            'assignedDmo',
            'medicalReportUploadedBy',
            'medicalBoardAssessment'
        ]);

        return view('incidents.pmd-review', compact('incident'));
    }

    /**
     * PMD acknowledges receipt of case from DMO.
     */
    public function acknowledgeReceipt(Request $request, Incident $incident)
    {
        $request->validate([
            'pmd_acknowledgment_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $incident->update([
            'pmd_acknowledged_at' => now(),
            'pmd_acknowledgment_notes' => $request->pmd_acknowledgment_notes,
        ]);

        return redirect()->route('provincial.incidents.show', $incident)
            ->with('success', 'Receipt acknowledged. You can now review the case.');
    }

    /**
     * PMD completes review of DMO escalation.
     * Confirms the referral and formally forwards to Medical Board.
     * PMD names Medical Board members by name when initiating.
     */
    public function completeReview(Request $request, Incident $incident)
    {
        $request->validate([
            'pmd_review_notes' => ['required', 'string', 'min:30'],
            'board_members' => ['required', 'string', 'min:10'],
            'board_scheduled_date' => ['required', 'date', 'after:today'],
        ]);

        // Create Medical Board Assessment with named members
        $medicalBoard = \App\Models\MedicalBoardAssessment::create([
            'incident_id' => $incident->id,
            'board_date' => $request->board_scheduled_date,
            'board_members' => $request->board_members,
            'assessed_by_user_id' => Auth::id(),
        ]);

        // Update incident with PMD review completion
        $incident->update([
            'pmd_review_completed_at' => now(),
            'pmd_review_notes' => $request->pmd_review_notes,
            'pmd_reviewed_by' => Auth::id(),
            'status' => 'awaiting_medical_board',
        ]);

        return redirect()->route('provincial.dashboard')
            ->with('success', 'Case review completed and escalated to Medical Board. Board members have been formally named and assessment scheduled.');
    }

    /**
     * PMD uploads Medical Board findings (hard copies scanned/uploaded).
     * This is when PMD receives the hard copies from Medical Board and uploads them to the system.
     */
    public function uploadBoardFindings(Request $request, Incident $incident)
    {
        $request->validate([
            'pmd_board_findings_files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
            'pmd_findings_upload_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $files = [];
        if ($request->hasFile('pmd_board_findings_files')) {
            foreach ($request->file('pmd_board_findings_files') as $file) {
                $path = $file->store('medical-board-findings/' . $incident->id, 'private');
                $files[] = [
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $incident->update([
            'pmd_uploaded_board_findings' => true,
            'pmd_uploaded_board_findings_at' => now(),
            'pmd_board_findings_files' => $files,
            'pmd_findings_upload_notes' => $request->pmd_findings_upload_notes,
        ]);

        return redirect()->route('provincial.incidents.show', $incident)
            ->with('success', 'Medical Board findings uploaded successfully.');
    }

    /**
     * PMD acknowledges receipt of board findings in the system.
     */
    public function acknowledgeBoardFindings(Request $request, Incident $incident)
    {
        $request->validate([
            'pmd_findings_acknowledgment_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $incident->update([
            'pmd_acknowledged_board_findings' => true,
            'pmd_acknowledged_board_findings_at' => now(),
            'pmd_findings_acknowledgment_notes' => $request->pmd_findings_acknowledgment_notes,
        ]);

        return redirect()->route('provincial.incidents.show', $incident)
            ->with('success', 'Medical Board findings acknowledged.');
    }

    /**
     * PMD reviews board findings for completeness.
     */
    public function reviewFindingsCompleteness(Request $request, Incident $incident)
    {
        $request->validate([
            'pmd_completeness_status' => ['required', 'in:complete,incomplete,requires_amendment'],
            'pmd_completeness_review_notes' => ['required', 'string', 'min:20'],
        ]);

        $incident->update([
            'pmd_reviewed_board_findings_completeness' => true,
            'pmd_reviewed_findings_completeness_at' => now(),
            'pmd_completeness_status' => $request->pmd_completeness_status,
            'pmd_completeness_review_notes' => $request->pmd_completeness_review_notes,
        ]);

        return redirect()->route('provincial.incidents.show', $incident)
            ->with('success', 'Findings completeness review submitted.');
    }

    /**
     * PMD forwards complete file to Ministry HR Director.
     */
    public function forwardToMinistryHr(Request $request, Incident $incident)
    {
        $request->validate([
            'pmd_ministry_handover_notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Find Ministry HR Director
        $ministryHrDirector = User::role('Ministry HR Director')
            ->where('status', 'active')
            ->first();

        if (!$ministryHrDirector) {
            return back()->with('error', 'No active Ministry HR Director found to assign the case.');
        }

        $incident->update([
            'pmd_forwarded_to_ministry_hr' => true,
            'pmd_forwarded_to_ministry_hr_at' => now(),
            'pmd_ministry_handover_notes' => $request->pmd_ministry_handover_notes,
            'assigned_ministry_hr_director_id' => $ministryHrDirector->id,
            'ministry_hr_received_at' => now(),
            'status' => 'awaiting_ministry_hr_processing',
        ]);

        return redirect()->route('provincial.dashboard')
            ->with('success', 'Complete file forwarded to Ministry HR Director for administrative action.');
    }
}
