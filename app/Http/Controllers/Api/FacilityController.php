<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    /**
     * Return facilities filtered by province_id.
     */
    public function index(Request $request)
    {
        $request->validate([
            'province_id' => 'required|integer|exists:provinces,id',
        ]);

        $facilities = Facility::where('province_id', $request->province_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($facilities);
    }
}