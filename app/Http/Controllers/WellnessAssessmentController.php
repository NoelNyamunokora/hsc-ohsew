<?php

namespace App\Http\Controllers;

use App\Models\WellnessAssessment;
use App\Models\User;
use Illuminate\Http\Request;

class WellnessAssessmentController extends Controller
{
    public function index()
    {
        $assessments = WellnessAssessment::with(['user', 'assessedBy'])
            ->latest('assessment_date')
            ->paginate(20);
        return view('wellness.assessments.index', compact('assessments'));
    }

    public function create()
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $officers = User::role('Occupational Health Officer')->where('status', 'active')->orderBy('last_name')->get();
        return view('wellness.assessments.create', compact('workers', 'officers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'             => 'required|exists:users,id',
            'assessment_date'     => 'required|date',
            'assessment_type'     => 'required|in:mental_health,stress,burnout,general',
            'stress_score'        => 'nullable|integer|min:0|max:100',
            'risk_level'          => 'nullable|in:low,moderate,high',
            'notes'               => 'nullable|string',
            'referral_needed'     => 'boolean',
            'assessed_by_user_id' => 'nullable|exists:users,id',
        ]);

        WellnessAssessment::create($validated);

        return redirect()->route('oh.wellness.assessments.index')
            ->with('success', 'Wellness assessment created.');
    }

    public function show(WellnessAssessment $assessment)
    {
        $assessment->load(['user', 'assessedBy']);
        return view('wellness.assessments.show', compact('assessment'));
    }

    public function edit(WellnessAssessment $assessment)
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $officers = User::role('Occupational Health Officer')->where('status', 'active')->orderBy('last_name')->get();
        return view('wellness.assessments.edit', compact('assessment', 'workers', 'officers'));
    }

    public function update(Request $request, WellnessAssessment $assessment)
    {
        $validated = $request->validate([
            'user_id'             => 'required|exists:users,id',
            'assessment_date'     => 'required|date',
            'assessment_type'     => 'required|in:mental_health,stress,burnout,general',
            'stress_score'        => 'nullable|integer|min:0|max:100',
            'risk_level'          => 'nullable|in:low,moderate,high',
            'notes'               => 'nullable|string',
            'referral_needed'     => 'boolean',
            'assessed_by_user_id' => 'nullable|exists:users,id',
        ]);

        $assessment->update($validated);

        return redirect()->route('oh.wellness.assessments.index')
            ->with('success', 'Wellness assessment updated.');
    }

    public function destroy(WellnessAssessment $assessment)
    {
        $assessment->delete();
        return redirect()->route('oh.wellness.assessments.index')
            ->with('success', 'Wellness assessment deleted.');
    }
}