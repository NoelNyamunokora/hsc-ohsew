<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Facility;
use App\Models\Claim;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProvincialDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $facility = $user->facility;

        // If the user is not linked to a facility, or the facility has no province, show empty state
        if (!$facility || !$facility->province_id) {
            return view('dashboards.provincial', [
                'totalFacilities' => 0,
                'totalIncidents' => 0,
                'pendingVerifications' => 0,
                'escalatedIncidents' => 0,
                'pendingClaims' => 0,
                'activeUsers' => 0,
                'provinceName' => 'Not assigned',
            ]);
        }

        $provinceId = $facility->province_id;
        $provinceName = $facility->province->name;

        // Get all facilities in the province
        $facilityIds = Facility::where('province_id', $provinceId)->pluck('id');

        // Stats
        $totalFacilities = Facility::where('province_id', $provinceId)->count();
        $totalIncidents = Incident::whereIn('facility_id', $facilityIds)->count();
        $pendingVerifications = Incident::whereIn('facility_id', $facilityIds)
            ->where('status', 'submitted')
            ->count();
        $escalatedIncidents = Incident::whereIn('facility_id', $facilityIds)
            ->where('status', 'escalated')
            ->count();
        $pendingClaims = Claim::whereHas('incident', function ($q) use ($facilityIds) {
                $q->whereIn('facility_id', $facilityIds);
            })
            ->where('status', 'submitted')
            ->count();
        $activeUsers = User::whereHas('facility', function ($q) use ($provinceId) {
                $q->where('province_id', $provinceId);
            })
            ->where('status', 'active')
            ->count();

        return view('dashboards.provincial', compact(
            'totalFacilities',
            'totalIncidents',
            'pendingVerifications',
            'escalatedIncidents',
            'pendingClaims',
            'activeUsers',
            'provinceName'
        ));
    }
}