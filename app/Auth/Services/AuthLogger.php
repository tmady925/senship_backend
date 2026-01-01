<?php

namespace App\Auth\Services;

use App\Models\AuthLog;
use Illuminate\Http\Request;

class AuthLogger
{
    public function log(
        string $action,
        ?string $phone = null,
        ?string $userId = null,
        ?Request $request = null
    ): void {
        AuthLog::create([
            'action'     => $action,
            'phone'      => $phone,
            'user_id'    => $userId,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
