<?php

namespace App\Http\Controllers;

use App\Models\ExposureIncident;
use App\Models\PepTracking;
use Illuminate\Http\Request;

class ExposureController extends Controller
{
    /**
     * List all exposure incidents (for OH Officer).
     */
    public function index()
    {
        $exposures = ExposureIncident::with('facility', 'exposedUser')
            ->latest()
            ->paginate(20);
        return view('exposures.index', compact('exposures'));
    }

    /**
     * Show a single exposure incident with PEP details.
     */
    public function show(ExposureIncident $exposureIncident)
    {
        $exposureIncident->load(['facility', 'exposedUser', 'pepTracking', 'incident']);
        return view('exposures.show', compact('exposureIncident'));
    }

    /**
     * Add or update PEP tracking for an exposure.
     */
    public function updatePep(Request $request, ExposureIncident $exposureIncident)
    {
        $request->validate([
            'doses.*.dose_date' => 'required|date',
            'doses.*.dose_number' => 'required|integer',
            'doses.*.medication' => 'required|string',
            'doses.*.taken' => 'boolean',
            'doses.*.side_effects' => 'nullable|string',
        ]);

        // Delete existing and recreate (simple approach)
        $exposureIncident->pepTracking()->delete();
        if ($request->has('doses')) {
            foreach ($request->doses as $dose) {
                $exposureIncident->pepTracking()->create([
                    'dose_date'   => $dose['dose_date'],
                    'dose_number' => $dose['dose_number'],
                    'medication'  => $dose['medication'],
                    'taken'       => $dose['taken'] ?? false,
                    'side_effects'=> $dose['side_effects'] ?? null,
                ]);
            }
        }

        return redirect()->route('exposures.show', $exposureIncident)
            ->with('success', 'PEP tracking updated.');
    }
}