<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Incident;
use App\Models\Claim;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function global(Request $request)
    {
        $query = $request->input('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $results = [];

        // Search Facilities
        $facilities = Facility::where('name', 'like', "%{$query}%")
            ->orWhere('code', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function($facility) {
                return [
                    'type' => 'Facility',
                    'id' => $facility->id,
                    'title' => $facility->name,
                    'subtitle' => $facility->code . ' · ' . ($facility->district?->name ?? 'N/A'),
                    'icon' => 'fa-hospital',
                    'color' => 'emerald',
                    'url' => route('facilities.show', $facility->id)
                ];
            });
        $results = array_merge($results, $facilities->toArray());

        // Search Incidents
        $incidents = Incident::where('description', 'like', "%{$query}%")
            ->orWhere('id', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function($incident) {
                return [
                    'type' => 'Incident',
                    'id' => $incident->id,
                    'title' => 'Incident #' . $incident->id,
                    'subtitle' => ucfirst($incident->status) . ' · ' . ($incident->facility?->name ?? 'N/A'),
                    'icon' => 'fa-triangle-exclamation',
                    'color' => 'amber',
                    'url' => route('incidents.show', $incident->id)
                ];
            });
        $results = array_merge($results, $incidents->toArray());

        // Search Claims
        $claims = Claim::where('id', 'like', "%{$query}%")
            ->orWhereHas('user', function($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                  ->orWhere('last_name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->limit(5)
            ->get()
            ->map(function($claim) {
                return [
                    'type' => 'Claim',
                    'id' => $claim->id,
                    'title' => 'Claim #' . $claim->id,
                    'subtitle' => ucfirst($claim->status) . ' · ' . ($claim->user?->first_name ?? 'N/A') . ' ' . ($claim->user?->last_name ?? ''),
                    'icon' => 'fa-file-lines',
                    'color' => 'pink',
                    'url' => route('claims.show', $claim->id)
                ];
            });
        $results = array_merge($results, $claims->toArray());

        // Search Users/Employees
        $users = User::where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('ec_number', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function($user) {
                return [
                    'type' => 'User',
                    'id' => $user->id,
                    'title' => $user->first_name . ' ' . $user->last_name,
                    'subtitle' => $user->email . ' · ' . ($user->facility?->name ?? 'N/A'),
                    'icon' => 'fa-user',
                    'color' => 'blue',
                    'url' => route('users.show', $user->id)
                ];
            });
        $results = array_merge($results, $users->toArray());

        return response()->json(['results' => array_slice($results, 0, 15)]);
    }
}
