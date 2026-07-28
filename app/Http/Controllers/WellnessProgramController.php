<?php

namespace App\Http\Controllers;

use App\Models\WellnessProgram;
use App\Models\Facility;
use Illuminate\Http\Request;

class WellnessProgramController extends Controller
{
    public function index()
    {
        $programs = WellnessProgram::with('facility')
            ->latest('start_date')
            ->paginate(20);
        return view('wellness.programs.index', compact('programs'));
    }

    public function create()
    {
        $facilities = Facility::orderBy('name')->get();
        return view('wellness.programs.create', compact('facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:active,completed,cancelled',
            'facility_id' => 'nullable|exists:facilities,id',
        ]);

        WellnessProgram::create($validated);

        return redirect()->route('oh.wellness.programs.index')
            ->with('success', 'Wellness program created.');
    }

    public function show(WellnessProgram $program)
    {
        $program->load(['facility', 'participants']);
        return view('wellness.programs.show', compact('program'));
    }

    public function edit(WellnessProgram $program)
    {
        $facilities = Facility::orderBy('name')->get();
        return view('wellness.programs.edit', compact('program', 'facilities'));
    }

    public function update(Request $request, WellnessProgram $program)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:active,completed,cancelled',
            'facility_id' => 'nullable|exists:facilities,id',
        ]);

        $program->update($validated);

        return redirect()->route('oh.wellness.programs.index')
            ->with('success', 'Wellness program updated.');
    }

    public function destroy(WellnessProgram $program)
    {
        $program->delete();
        return redirect()->route('oh.wellness.programs.index')
            ->with('success', 'Wellness program deleted.');
    }
}