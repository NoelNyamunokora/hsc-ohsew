<?php

namespace App\Http\Controllers;

use App\Models\ExposureIncident;
use Illuminate\Http\Request;

class TBExposureController extends Controller
{
    /**
     * List all TB exposure cases (airborne / TB type).
     */
    public function index()
    {
        $exposures = ExposureIncident::where(function ($query) {
                $query->where('exposure_type', 'airborne')
                      ->orWhere('exposure_type', 'like', '%tb%');
            })
            ->with(['facility', 'exposedUser'])
            ->latest('exposure_date')
            ->paginate(20);

        return view('tb-exposures.index', compact('exposures'));
    }

    /**
     * Show a TB exposure with all TB‑specific fields.
     */
    public function show(ExposureIncident $exposure)
    {
        $exposure->load(['facility', 'exposedUser']);
        return view('tb-exposures.show', compact('exposure'));
    }

    /**
     * Update the TB management fields (screening, labs, treatment, clearance).
     */
    public function update(Request $request, ExposureIncident $exposure)
    {
        $validated = $request->validate([
            'tb_screening_date'   => 'nullable|date',
            'tb_screening_method' => 'nullable|in:TST,IGRA',
            'tb_screening_result' => 'nullable|in:positive,negative',
            'chest_xray_date'     => 'nullable|date',
            'chest_xray_result'   => 'nullable|in:normal,abnormal',
            'sputum_test_date'    => 'nullable|date',
            'sputum_result'       => 'nullable|in:positive,negative',
            'culture_test_date'   => 'nullable|date',
            'culture_result'      => 'nullable|in:positive,negative',
            'tb_treatment_start'  => 'nullable|date',
            'tb_treatment_end'    => 'nullable|date',
            'tb_treatment_regimen'=> 'nullable|string|max:255',
            'tb_clearance_date'   => 'nullable|date',
            'tb_clearance_status' => 'nullable|in:cleared,not_cleared',
        ]);

        $exposure->update($validated);

        return redirect()->route('oh.tb-exposures.show', $exposure)
            ->with('success', 'TB exposure data updated.');
    }
}