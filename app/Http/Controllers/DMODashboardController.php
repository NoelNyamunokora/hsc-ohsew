<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DMODashboardController extends Controller
{
    /**
     * Show all cases assigned to DMO with filtering and search.
     */
    public function allCases(Request $request)
    {
        $user = Auth::user();
        
        $query = Incident::where('assigned_dmo_id', $user->id)
            ->with(['facility', 'department', 'verifiedBy']);

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('incident_number', 'like', "%{$search}%")
                  ->orWhere('worker_first_name', 'like', "%{$search}%")
                  ->orWhere('worker_last_name', 'like', "%{$search}%")
                  ->orWhere('worker_employee_id', 'like', "%{$search}%");
            });
        }

        $incidents = $query->latest()->paginate(20);
        
        return view('dmo.incidents-list', compact('incidents'));
    }

    /**
     * Show DMO dashboard with cases assigned for review.
     * DMO remains in the loop to monitor district cases through the statutory process.
     */
    public function index()
    {
        $user = Auth::user();

        // Cases assigned to this DMO awaiting acknowledgment
        $pendingAcknowledgment = Incident::where('assigned_dmo_id', $user->id)
            ->where('dmo_acknowledged_receipt', false)
            ->where('status', 'pending_dmo_review')
            ->with(['facility', 'department', 'assignedHrOfficer'])
            ->latest('dmo_received_at')
            ->get();

        // Cases acknowledged but awaiting review completion
        $awaitingReview = Incident::where('assigned_dmo_id', $user->id)
            ->where('dmo_acknowledged_receipt', true)
            ->where('dmo_review_completed_at', null)
            ->with(['facility', 'department'])
            ->latest('dmo_acknowledged_at')
            ->get();

        // Cases DMO has assessed - now with PMD (DMO keeps loop visibility)
        $assessedCases = Incident::where('assigned_dmo_id', $user->id)
            ->where('status', 'dmo_assessed')
            ->with(['facility', 'department', 'assignedPmd'])
            ->latest('dmo_review_completed_at')
            ->take(10)
            ->get();

        return view('dashboards.dmo', compact(
            'pendingAcknowledgment',
            'awaitingReview',
            'assessedCases'
        ));
    }

    /**
     * Show case details for DMO review.
     */
    public function showIncident(Incident $incident)
    {
        // Load all related data - must include facility for escalation to work
        $incident->load([
            'facility',
            'facility.province',
            'facility.district',
            'department',
            'reporter',
            'assignedSupervisor',
            'verifiedBy',
            'medicalReportUploadedBy',
            'assignedHrOfficer',
            'assignedInvestigator'
        ]);

        return view('incidents.dmo-review', compact('incident'));
    }

    /**
     * DMO acknowledges receipt of case from HR.
     */
    public function acknowledgeReceipt(Request $request, Incident $incident)
    {
        $request->validate([
            'dmo_acknowledgment_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $incident->update([
            'dmo_acknowledged_receipt' => true,
            'dmo_acknowledged_at' => now(),
            'dmo_acknowledgment_notes' => $request->dmo_acknowledgment_notes,
        ]);

        return redirect()->route('district.incidents.show', $incident)
            ->with('success', 'Receipt acknowledged. You can now review the case.');
    }

    /**
     * DMO completes review of medical report and case record.
     * Validates completeness and consistency (no new clinical examination).
     * ALWAYS escalates to PMD in the province - DMO remains in loop.
     */
    public function completeReview(Request $request, Incident $incident)
    {
        // Reload incident with facility and province to ensure data is fresh
        $incident->load(['facility.province', 'facility.district']);
        
        \Log::info('DMODashboardController::completeReview called', [
            'incident_id' => $incident->id,
            'user_id' => \Auth::id(),
            'medical_report_uploaded' => $incident->medical_report_uploaded,
        ]);

        $request->validate([
            'dmo_review_notes' => ['required', 'string', 'min:20'],
        ]);

        // Find PMD (Provincial Medical Director) in the same province
        $pmd = $this->assignPmd($incident);

        if (!$pmd) {
            \Log::error('No PMD found for escalation', [
                'incident_id' => $incident->id,
                'facility_id' => $incident->facility_id,
                'province_id' => $incident->facility?->province_id
            ]);
            return back()->with('error', 'No PMD found in the province. Cannot escalate case.');
        }

        \Log::info('Found PMD for escalation', [
            'pmd_id' => $pmd->id,
            'pmd_email' => $pmd->email
        ]);

        // Update incident with review completion
        // DMO is kept in the loop via assigned_dmo_id field
        $incident->update([
            'dmo_review_completed_at' => now(),
            'dmo_review_notes' => $request->dmo_review_notes,
            'assigned_pmd_id' => $pmd->id,
            'status' => 'dmo_assessed', // Mark as assessed by DMO
            'pmd_received_at' => now(),
            'pmd_review_deadline' => now()->addDays(5), // 5 days for PMD review
        ]);

        \Log::info('Incident escalated to PMD', [
            'incident_id' => $incident->id,
            'pmd_id' => $pmd->id
        ]);

        return redirect()->route('district.dashboard')
            ->with('success', 'Case review completed and formally escalated to Provincial Medical Director (PMD). You will remain in the loop regarding case progress.');
    }

    /**
     * Helper: Assign PMD (Provincial Medical Director) from the same province.
     * 
     * Priority:
     * 1. Try to find PMD from incident's facility's province
     * 2. Fallback: Try to find PMD from incident's district's province
     * 3. Fallback: If no district/facility, use first active PMD
     */
    private function assignPmd(Incident $incident)
    {
        $provinceId = null;

        // First try: Get province from incident's facility
        $facility = $incident->facility;
        if ($facility && $facility->province_id) {
            $provinceId = $facility->province_id;
            \Log::info('assignPmd: Found province from facility', [
                'facility_id' => $facility->id,
                'province_id' => $provinceId
            ]);
        }

        // Second try: Get province from incident's district
        if (!$provinceId && $incident->district_id) {
            $district = $incident->district;
            if ($district && $district->province_id) {
                $provinceId = $district->province_id;
                \Log::info('assignPmd: Found province from district', [
                    'district_id' => $district->id,
                    'province_id' => $provinceId
                ]);
            }
        }

        // If we found a province, look for PMD there
        if ($provinceId) {
            $pmd = User::role(['Provincial Medical Director'])
                ->where('status', 'active')
                ->where('province_id', $provinceId)
                ->first();

            if ($pmd) {
                \Log::info('assignPmd: Found PMD in province', [
                    'province_id' => $provinceId,
                    'pmd_id' => $pmd->id,
                    'pmd_email' => $pmd->email
                ]);
                return $pmd;
            }
        }

        // Last resort: Get any active PMD
        $pmd = User::role(['Provincial Medical Director'])
            ->where('status', 'active')
            ->first();

        if ($pmd) {
            \Log::warning('assignPmd: Using first available PMD (fallback)', [
                'incident_id' => $incident->id,
                'pmd_id' => $pmd->id,
                'pmd_email' => $pmd->email
            ]);
            return $pmd;
        }

        \Log::error('assignPmd: No PMD found at all', [
            'incident_id' => $incident->id,
            'facility_id' => $incident->facility_id,
            'district_id' => $incident->district_id
        ]);
        return null;
    }
}
