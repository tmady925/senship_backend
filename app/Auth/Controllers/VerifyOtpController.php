<?php

namespace App\Auth\Controllers;

use App\Auth\Services\OtpService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class VerifyOtpController extends Controller
{
    public function store(Request $request, OtpService $otpService)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string'],
            'code'  => ['required', 'string'],
        ]);

        $isValid = $otpService->verify(
            $validated['phone'],
            $validated['code']
        );

        if (! $isValid) {
            return response()->json([
                'message' => 'OTP invalide ou expiré',
            ], 422);
        }

        // Création utilisateur si inexistant
        $user = User::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'id' => (string) Str::uuid(),
                'phone_verified_at' => now(),
            ]
        );

        return response()->json([
            'message' => 'OTP validé',
            'user_id' => $user->id,
        ], 200);
    }
}
