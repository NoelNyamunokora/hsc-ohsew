<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    /**
     * List incidents ready for claim compilation, and existing claims.
     */
    public function index()
    {
        // Incidents that are investigation_completed and have no claim yet
        $pendingIncidents = Incident::where('status', 'investigation_completed')
            ->whereDoesntHave('claim')
            ->with(['facility', 'medicalAssessment', 'investigation'])
            ->latest()
            ->get();

        // Already created claims (by this user or all)
        $claims = Claim::with('incident')
            ->latest()
            ->get();

        return view('claims.index', compact('pendingIncidents', 'claims'));
    }

    /**
     * Compile a claim for a specific incident.
     * Verifies that medical assessment and investigation exist.
     */
    public function compile(Incident $incident)
    {
        // Ensure incident is ready
        if ($incident->status !== 'investigation_completed') {
            return redirect()->route('claims.index')
                ->with('error', 'Incident is not ready for claim compilation.');
        }

        // Check required documents
        $missing = [];
        if (!$incident->medicalAssessment) {
            $missing[] = 'Medical Assessment (WCIF 3)';
        }
        if (!$incident->investigation) {
            $missing[] = 'Investigation Report';
        }

        if (!empty($missing)) {
            return redirect()->route('claims.index')
                ->with('error', 'Missing documents: ' . implode(', ', $missing));
        }

        // Generate claim number (if not already generated)
        $claimNumber = 'CLM-' . date('Y') . '-' . str_pad(Claim::count() + 1, 5, '0', STR_PAD_LEFT);

        // Create the claim
        $claim = Claim::create([
            'claim_number'    => $claimNumber,
            'incident_id'     => $incident->id,
            'submitted_by_user_id' => Auth::id(),
            'incident_date'   => $incident->incident_date,
            'status'          => 'draft',
            'submission_date' => now(),
        ]);

        return redirect()->route('claims.show', $claim)
            ->with('success', 'Claim compiled successfully. You can now submit it to NSSA.');
    }

    /**
     * Show a single claim.
     */
    public function show(Claim $claim)
    {
        $claim->load(['incident.facility', 'incident.medicalAssessment', 'incident.investigation', 'submittedBy']);
        return view('claims.show', compact('claim'));
    }

    /**
     * Submit the claim to NSSA (status change from draft/ready to submitted).
     */
    public function submit(Claim $claim)
    {
        if ($claim->status !== 'draft') {
            return redirect()->route('claims.show', $claim)
                ->with('error', 'Claim cannot be submitted in its current status.');
        }

        $claim->update(['status' => 'submitted']);

        // TODO: Notify NSSA officers (we'll add later)

        return redirect()->route('claims.show', $claim)
            ->with('success', 'Claim submitted to NSSA successfully.');
    }
}