<?php

namespace App\Auth\Controllers;

use App\Auth\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RequestOtpController extends Controller
{
    public function store(Request $request, OtpService $otpService)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:9'],
        ]);

        $otpService->generate($validated['phone']);

        return response()->json([
            'message' => 'OTP envoyé avec succès',
        ], 200);
    }
}
