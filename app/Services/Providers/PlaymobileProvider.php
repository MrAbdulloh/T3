<?php

namespace App\Services\Providers;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Translation\Provider\ProviderInterface;

class PlaymobileProvider implements SmsProviderInterface
{
    public function __construct(
        private string $login,
        private string $password
    )
    {
    }

    public function send(string $phone, string $message): array
    {

        Log::info("PlaymobileProvider SMS yuborildi", [
            'phone'   => $phone,
            'message' => $message
        ]);

        return [
            'success'  => true,
            'response' => ['message_id' => Str::uuid(), 'status' => 'sent']
        ];
    }
}
