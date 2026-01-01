<?php

namespace App\Auth\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class SetPinController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pin' => ['required', 'digits:4'],
        ]);

        $user = $request->user();

        $user->update([
            'pin_hash' => Hash::make($validated['pin']),
        ]);

        return response()->json([
            'message' => 'PIN défini avec succès',
        ]);
    }
}
