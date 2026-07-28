<?php

namespace App\Http\Controllers;

use App\Models\ExposureIncident;

class OHOfficerDashboardController extends Controller
{
    /**
     * Show the Occupational Health Officer dashboard.
     */
    public function index()
    {
        $pendingExposures = ExposureIncident::where('status', 'reported')->count();
        $allExposures = ExposureIncident::count();
        $pepOngoing = ExposureIncident::where('pep_initiated', true)->where('status', '!=', 'closed')->count();

        return view('dashboards.oh-officer', compact('pendingExposures', 'allExposures', 'pepOngoing'));
    }
}