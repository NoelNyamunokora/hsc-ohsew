<?php

namespace App\Http\Controllers;

use App\Models\HscDisabilityClaim;
use App\Models\Incident;
use App\Models\MedicalBoardAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HscDisabilityClaimController extends Controller
{
    /**
     * List incidents ready for HSC claim compilation and existing HSC claims.
     */
    public function index()
    {
        // Incidents that are investigation_completed and have no HSC claim yet
        $pendingIncidents = Incident::where('status', 'investigation_completed')
            ->whereDoesntHave('hscDisabilityClaim')
            ->with(['facility', 'medicalAssessment', 'investigation'])
            ->latest()
            ->get();

        // Already created HSC claims
        $claims = HscDisabilityClaim::with('incident')
            ->latest()
            ->get();

        return view('hsc-claims.index', compact('pendingIncidents', 'claims'));
    }

    /**
     * Compile an HSC disability claim for a specific incident.
     */
    public function compile(Incident $incident)
    {
        // Ensure incident is ready
        if ($incident->status !== 'investigation_completed') {
            return redirect()->route('hsc-claims.index')
                ->with('error', 'Incident is not ready for HSC claim compilation.');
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
            return redirect()->route('hsc-claims.index')
                ->with('error', 'Missing documents: ' . implode(', ', $missing));
        }

        // Generate claim number
        $claimNumber = 'HSC-' . date('Y') . '-' . str_pad(HscDisabilityClaim::count() + 1, 5, '0', STR_PAD_LEFT);

        // Create the claim
        $claim = HscDisabilityClaim::create([
            'claim_number'     => $claimNumber,
            'incident_id'      => $incident->id,
            'submitted_by_user_id' => Auth::id(),
            'submission_date'  => now(),
            'hsc_status'       => 'submitted',
        ]);

        return redirect()->route('hsc-claims.show', $claim)
            ->with('success', 'HSC Disability Claim compiled successfully.');
    }

    /**
     * Show a single HSC claim.
     */
    public function show(HscDisabilityClaim $claim)
    {
        $claim->load([
            'incident.facility',
            'incident.medicalAssessment',
            'incident.investigation',
            'medicalBoardAssessment',
            'submittedBy',
        ]);

        return view('hsc-claims.show', compact('claim'));
    }

    /**
     * Update HSC approval / treasury status (for HSC Desk Officer).
     */
    public function update(Request $request, HscDisabilityClaim $claim)
    {
        $validated = $request->validate([
            'hsc_status'          => 'required|in:under_review,approved,declined',
            'hsc_approval_date'   => 'nullable|date',
            'hsc_notes'           => 'nullable|string',
            'disablement_percentage' => 'nullable|numeric|min:0|max:100',
            'retirement_recommended' => 'boolean',
            'treasury_status'     => 'nullable|in:pending,paid,partially_paid',
            'payment_amount'      => 'nullable|numeric|min:0',
            'payment_date'        => 'nullable|date',
            'payment_reference'   => 'nullable|string|max:255',
        ]);

        $claim->update($validated);

        return redirect()->route('hsc-claims.show', $claim)
            ->with('success', 'HSC claim updated.');
    }
}