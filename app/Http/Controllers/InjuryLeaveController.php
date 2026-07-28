<?php

namespace App\Http\Controllers;

use App\Models\InjuryLeave;
use App\Models\User;
use App\Models\Incident;
use Illuminate\Http\Request;

class InjuryLeaveController extends Controller
{
    /**
     * List all injury leaves.
     */
    public function index()
    {
        $leaves = InjuryLeave::with(['user', 'incident'])
            ->latest('start_date')
            ->paginate(20);

        return view('hr.leaves.index', compact('leaves'));
    }

    /**
     * Show form to create a new leave record.
     */
    public function create()
    {
        $employees = User::where('status', 'active')->orderBy('last_name')->get();
        $incidents = Incident::whereIn('status', ['verified', 'medical_completed', 'investigation_completed'])
            ->orderBy('incident_date', 'desc')
            ->get();

        return view('hr.leaves.create', compact('employees', 'incidents'));
    }

    /**
     * Store a new leave record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'incident_id' => 'nullable|exists:incidents,id',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:active,completed,extended',
            'notes'       => 'nullable|string',
        ]);

        InjuryLeave::create($validated);

        return redirect()->route('hr.leaves.index')
            ->with('success', 'Injury leave recorded.');
    }

    /**
     * Show a single leave record.
     */
    public function show(InjuryLeave $leave)
    {
        $leave->load(['user', 'incident']);
        return view('hr.leaves.show', compact('leave'));
    }

    /**
     * Show form to edit a leave record.
     */
    public function edit(InjuryLeave $leave)
    {
        $employees = User::where('status', 'active')->orderBy('last_name')->get();
        $incidents = Incident::whereIn('status', ['verified', 'medical_completed', 'investigation_completed'])
            ->orderBy('incident_date', 'desc')
            ->get();

        return view('hr.leaves.edit', compact('leave', 'employees', 'incidents'));
    }

    /**
     * Update a leave record.
     */
    public function update(Request $request, InjuryLeave $leave)
    {
        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'incident_id' => 'nullable|exists:incidents,id',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'status'      => 'required|in:active,completed,extended',
            'notes'       => 'nullable|string',
        ]);

        $leave->update($validated);

        return redirect()->route('hr.leaves.index')
            ->with('success', 'Injury leave updated.');
    }

    /**
     * Delete a leave record.
     */
    public function destroy(InjuryLeave $leave)
    {
        $leave->delete();
        return redirect()->route('hr.leaves.index')
            ->with('success', 'Injury leave deleted.');
    }
}