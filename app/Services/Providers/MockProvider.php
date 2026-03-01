<?php

namespace App\Services\Providers;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MockProvider implements SmsProviderInterface
{
    public function send(string $phone, string $message): array
    {
        Log::info("MockProvider SMS yuborildi", [
            'phone'   => $phone,
            'message' => $message
        ]);

        return [
            'success'  => true,
            'response' => ['message_id' => Str::uuid(), 'status' => 'sent']
        ];
    }
}
