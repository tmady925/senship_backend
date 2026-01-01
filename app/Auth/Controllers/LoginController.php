<?php

namespace App\Auth\Controllers;

use App\Models\User;
use App\Models\TrustedDevice;
use App\Models\LoginAttempt;
use App\Auth\Services\AuthLogger;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone'       => ['required', 'string'],
            'pin'         => ['required', 'digits:4'],
            'fingerprint' => ['required', 'string'],
        ]);

        $ip = $request->ip();

        /*
        |--------------------------------------------------------------------------
        | Anti-bruteforce PIN
        |--------------------------------------------------------------------------
        */
        $attempt = LoginAttempt::firstOrCreate(
            [
                'phone' => $validated['phone'],
                'ip_address' => $ip,
            ],
            [
                'attempts' => 0,
            ]
        );

        if ($attempt->locked_until && now()->lessThan($attempt->locked_until)) {
            return response()->json([
                'message' => 'Compte temporairement bloqué. Réessayez plus tard.',
            ], 429);
        }

        /*
        |--------------------------------------------------------------------------
        | Vérification utilisateur
        |--------------------------------------------------------------------------
        */
        $user = User::where('phone', $validated['phone'])->first();

        if (! $user || ! $user->pin_hash) {
            app(AuthLogger::class)->log(
                'login_failed',
                $validated['phone'],
                null,
                $request
            );

            return response()->json(['message' => 'Identifiants invalides'], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Vérification PIN
        |--------------------------------------------------------------------------
        */
        if (! Hash::check($validated['pin'], $user->pin_hash)) {
            $attempt->increment('attempts');

            if ($attempt->attempts >= 5) {
                $attempt->update([
                    'locked_until' => now()->addMinutes(15),
                ]);
            }

            app(AuthLogger::class)->log(
                'pin_incorrect',
                $validated['phone'],
                $user->id,
                $request
            );

            return response()->json(['message' => 'PIN incorrect'], 422);
        }

        // PIN correct → reset tentatives
        $attempt->delete();

        /*
        |--------------------------------------------------------------------------
        | Vérification Trusted Device
        |--------------------------------------------------------------------------
        */
        $trusted = TrustedDevice::where('user_id', $user->id)
            ->where('fingerprint', $validated['fingerprint'])
            ->first();

        if (! $trusted) {
            app(AuthLogger::class)->log(
                'new_device_detected',
                $validated['phone'],
                $user->id,
                $request
            );

            return response()->json([
                'message' => 'Nouvel appareil détecté',
                'requires_otp' => true,
            ], 403);
        }

        // Appareil connu → mise à jour
        $trusted->update(['last_seen_at' => now()]);

        /*
        |--------------------------------------------------------------------------
        | Génération token Sanctum
        |--------------------------------------------------------------------------
        */
        $user->tokens()->delete();

        $token = $user->createToken('senship-mobile')->plainTextToken;

        app(AuthLogger::class)->log(
            'login_success',
            $user->phone,
            $user->id,
            $request
        );

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ]);
    }
}
