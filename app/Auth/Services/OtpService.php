<?php

namespace App\Auth\Services;

use App\Models\OtpCode;

class OtpService
{
    public function generate(string $phone): void
    {
        $code = random_int(100000, 999999);

        OtpCode::create([
            'phone' => $phone,
            'code' => $code,
            'expires_at' => now()->addMinutes(5),
        ]);

        // Envoi SMS via Africa’s Talking
        app(AfricasTalkingSmsService::class)->send(
            $phone,
            "Senship : votre code de vérification est $code (valable 5 min)"
        );
    }

    public function verify(string $phone, string $code): bool
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('code', $code)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (! $otp) {
            return false;
        }

        $otp->update([
            'used_at' => now(),
        ]);

        return true;
    }
}
