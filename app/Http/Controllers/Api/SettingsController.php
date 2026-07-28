<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function verifyPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6'
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'verified' => false,
                'message' => 'Incorrect password'
            ], 401);
        }

        return response()->json([
            'verified' => true,
            'message' => 'Password verified'
        ]);
    }
}
