<?php

namespace App\Http\Controllers;

use App\Models\OccupationalHealthRecord;
use App\Models\User;
use Illuminate\Http\Request;

class OccupationalHealthRecordController extends Controller
{
    /**
     * List all health records (for OH Officer).
     */
    public function index()
    {
        $records = OccupationalHealthRecord::with(['user', 'doctor'])
            ->latest('examination_date')
            ->paginate(20);

        return view('oh-records.index', compact('records'));
    }

    /**
     * Show form to create a new record.
     */
    public function create()
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $doctors = User::role('Medical Practitioner')->where('status', 'active')->orderBy('last_name')->get();
        // If no doctors with role, fallback to all active users (for testing)
        if ($doctors->isEmpty()) {
            $doctors = User::where('status', 'active')->orderBy('last_name')->get();
        }

        return view('oh-records.create', compact('workers', 'doctors'));
    }

    /**
     * Store a new record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'record_type'      => 'required|in:pre_employment,periodic,exit,return_to_work',
            'examination_date' => 'required|date',
            'doctor_user_id'   => 'required|exists:users,id',
            'findings'         => 'nullable|string',
            'fitness_status'   => 'required|in:fit,fit_with_restrictions,unfit',
            'restrictions'     => 'nullable|string',
            'next_review_date' => 'nullable|date',
        ]);

        OccupationalHealthRecord::create($validated);

        return redirect()->route('oh.records.index')
            ->with('success', 'Occupational health record created.');
    }

    /**
     * Show a single record.
     */
    public function show(OccupationalHealthRecord $record)
    {
        $record->load(['user', 'doctor']);
        return view('oh-records.show', compact('record'));
    }

    /**
     * Show form to edit a record.
     */
    public function edit(OccupationalHealthRecord $record)
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $doctors = User::role('Medical Practitioner')->where('status', 'active')->orderBy('last_name')->get();
        if ($doctors->isEmpty()) {
            $doctors = User::where('status', 'active')->orderBy('last_name')->get();
        }

        return view('oh-records.edit', compact('record', 'workers', 'doctors'));
    }

    /**
     * Update a record.
     */
    public function update(Request $request, OccupationalHealthRecord $record)
    {
        $validated = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'record_type'      => 'required|in:pre_employment,periodic,exit,return_to_work',
            'examination_date' => 'required|date',
            'doctor_user_id'   => 'required|exists:users,id',
            'findings'         => 'nullable|string',
            'fitness_status'   => 'required|in:fit,fit_with_restrictions,unfit',
            'restrictions'     => 'nullable|string',
            'next_review_date' => 'nullable|date',
        ]);

        $record->update($validated);

        return redirect()->route('oh.records.index')
            ->with('success', 'Occupational health record updated.');
    }

    /**
     * Delete a record.
     */
    public function destroy(OccupationalHealthRecord $record)
    {
        $record->delete();
        return redirect()->route('oh.records.index')
            ->with('success', 'Record deleted.');
    }
}