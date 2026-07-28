<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\MedicalBoardAssessment;
use App\Models\HscDisabilityClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalBoardAssessmentController extends Controller
{
    /**
     * List incidents that need a Medical Board assessment (HSC claim submitted or under review).
     */
    public function index()
    {
        $incidents = Incident::whereHas('hscDisabilityClaim', function ($query) {
                $query->whereIn('hsc_status', ['submitted', 'under_review']);
            })
            ->whereDoesntHave('medicalBoardAssessment')
            ->with(['hscDisabilityClaim', 'facility'])
            ->latest()
            ->get();

        return view('medical-board.index', compact('incidents'));
    }

    /**
     * Show the form to record a Medical Board assessment for a specific incident.
     */
    public function create(Incident $incident)
    {
        // The incident must have a submitted/under_review HSC claim and no existing board assessment
        if (!$incident->hscDisabilityClaim || !in_array($incident->hscDisabilityClaim->hsc_status, ['submitted', 'under_review'])) {
            abort(403, 'This incident does not have a pending HSC claim requiring a Medical Board assessment.');
        }
        if ($incident->medicalBoardAssessment) {
            return redirect()->route('medical-board.show', $incident->medicalBoardAssessment)
                ->with('info', 'A Medical Board assessment already exists.');
        }

        return view('medical-board.create', compact('incident'));
    }

    /**
     * Store the Medical Board assessment.
     */
    public function store(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'board_date'              => 'required|date',
            'board_members'           => 'nullable|string',
            'disablement_percentage'  => 'required|numeric|min:0|max:100',
            'fitness_for_duty'        => 'required|in:fit,temporarily_unfit,permanently_unfit,retired',
            'retirement_recommended'  => 'boolean',
            'remarks'                 => 'nullable|string',
        ]);

        $validated['incident_id'] = $incident->id;
        $validated['assessed_by_user_id'] = Auth::id();

        $assessment = MedicalBoardAssessment::create($validated);

        // Link the assessment to the HSC claim
        $claim = $incident->hscDisabilityClaim;
        if ($claim) {
            $claim->update([
                'medical_board_assessment_id' => $assessment->id,
                'disablement_percentage'      => $assessment->disablement_percentage,
                'retirement_recommended'      => $assessment->retirement_recommended,
            ]);
        }

        return redirect()->route('medical-board.show', $assessment)
            ->with('success', 'Medical Board assessment recorded.');
    }

    /**
     * Show a completed Medical Board assessment.
     */
    public function show(MedicalBoardAssessment $assessment)
    {
        $assessment->load(['incident.hscDisabilityClaim', 'assessedBy']);
        return view('medical-board.show', compact('assessment'));
    }
}