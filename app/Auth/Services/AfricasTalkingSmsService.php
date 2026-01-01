<?php

namespace App\Auth\Services;

use AfricasTalking\SDK\AfricasTalking;

class AfricasTalkingSmsService
{
    protected $sms;

    public function __construct()
    {
        $africasTalking = new AfricasTalking(
            config('services.africastalking.username'),
            config('services.africastalking.api_key')
        );

        $this->sms = $africasTalking->sms();
    }

    public function send(string $phone, string $message): void
    {
        $this->sms->send([
            'to'      => $phone,
            'message' => $message,
            'from'    => config('services.africastalking.from'),
        ]);
    }
}
