<?php

namespace App\Http\Controllers;

use App\Models\VaccinationRecord;
use App\Models\User;
use Illuminate\Http\Request;

class VaccinationRecordController extends Controller
{
    /**
     * List all vaccination records.
     */
    public function index()
    {
        $records = VaccinationRecord::with('user')
            ->latest('date_administered')
            ->paginate(20);

        return view('vaccinations.index', compact('records'));
    }

    /**
     * Show form to create a new record.
     */
    public function create()
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        return view('vaccinations.create', compact('workers'));
    }

    /**
     * Store a new record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'vaccine_name'      => 'required|string|max:255',
            'date_administered' => 'required|date',
            'dose_number'       => 'nullable|integer|min:1',
            'next_due_date'     => 'nullable|date',
            'administered_by'   => 'nullable|string|max:255',
            'batch_number'      => 'nullable|string|max:100',
            'notes'             => 'nullable|string',
        ]);

        VaccinationRecord::create($validated);

        return redirect()->route('oh.vaccinations.index')
            ->with('success', 'Vaccination record created.');
    }

    /**
     * Show a single record.
     */
    public function show(VaccinationRecord $vaccination)
    {
        $vaccination->load('user');
        return view('vaccinations.show', compact('vaccination'));
    }

    /**
     * Show form to edit a record.
     */
    public function edit(VaccinationRecord $vaccination)
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        return view('vaccinations.edit', compact('vaccination', 'workers'));
    }

    /**
     * Update a record.
     */
    public function update(Request $request, VaccinationRecord $vaccination)
    {
        $validated = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'vaccine_name'      => 'required|string|max:255',
            'date_administered' => 'required|date',
            'dose_number'       => 'nullable|integer|min:1',
            'next_due_date'     => 'nullable|date',
            'administered_by'   => 'nullable|string|max:255',
            'batch_number'      => 'nullable|string|max:100',
            'notes'             => 'nullable|string',
        ]);

        $vaccination->update($validated);

        return redirect()->route('oh.vaccinations.index')
            ->with('success', 'Vaccination record updated.');
    }

    /**
     * Delete a record.
     */
    public function destroy(VaccinationRecord $vaccination)
    {
        $vaccination->delete();
        return redirect()->route('oh.vaccinations.index')
            ->with('success', 'Vaccination record deleted.');
    }
}