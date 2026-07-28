<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NSSAController extends Controller
{
    /**
     * NSSA Officer dashboard – list submitted claims.
     */
    public function dashboard()
    {
        $claims = Claim::whereIn('status', ['submitted', 'under_review', 'additional_info_requested'])
            ->with('incident')
            ->latest()
            ->get();

        return view('nssa.dashboard', compact('claims'));
    }

    /**
     * Show a claim for review.
     */
    public function show(Claim $claim)
    {
        $claim->load(['incident.facility', 'incident.medicalAssessment', 'incident.investigation', 'submittedBy']);
        $officers = User::role('NSSA Claims Officer')->where('status', 'active')->get();

        return view('nssa.show', compact('claim', 'officers'));
    }

    /**
     * Update claim status and details (NSSA processing).
     */
    public function update(Request $request, Claim $claim)
    {
        $validated = $request->validate([
            'status'                => 'required|in:under_review,additional_info_requested,approved,declined',
            'assigned_nssa_officer_id' => 'nullable|exists:users,id',
            'nssa_notes'            => 'nullable|string',
            'compensation_type'     => 'nullable|in:TTD,PD,death_benefits',
            'compensation_amount'   => 'nullable|numeric|min:0',
            'payment_date'          => 'nullable|date',
            'payment_reference'     => 'nullable|string|max:255',
        ]);

        $claim->update($validated);

        return redirect()->route('nssa.show', $claim)
            ->with('success', 'Claim updated.');
    }
}