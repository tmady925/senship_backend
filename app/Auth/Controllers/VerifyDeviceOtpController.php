<?php

namespace App\Auth\Controllers;

use App\Auth\Services\OtpService;
use App\Models\User;
use App\Models\TrustedDevice;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VerifyDeviceOtpController extends Controller
{
    public function store(Request $request, OtpService $otpService)
    {
        $validated = $request->validate([
            'phone'       => ['required'],
            'code'        => ['required'],
            'fingerprint' => ['required'],
        ]);

        if (! $otpService->verify($validated['phone'], $validated['code'])) {
            return response()->json(['message' => 'OTP invalide'], 422);
        }

        $user = User::where('phone', $validated['phone'])->firstOrFail();

        TrustedDevice::create([
            'user_id' => $user->id,
            'fingerprint' => $validated['fingerprint'],
            'last_seen_at' => now(),
        ]);

        $user->tokens()->delete();

        return response()->json([
            'token' => $user->createToken('senship-mobile')->plainTextToken,
            'user'  => $user,
        ]);
    }
}
