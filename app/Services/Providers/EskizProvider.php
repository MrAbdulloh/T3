<?php

namespace App\Services\Providers;

use App\Contracts\SmsProviderInterface;
use App\Services\SmsProviderFactory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Contracts\Service\ServiceProviderInterface;

class EskizProvider implements SmsProviderInterface
{
    public function __construct(
        private string $login,
        private string $password
    ) {}

    public function send(string $phone, string $message): array
    {
        try {
            Log::info("EskizProvider SMS yuborildi", [
                'phone'   => $phone,
                'message' => $message
            ]);

            return [
                'success'  => true,
                'response' => ['message_id' => Str::uuid(), 'status' => 'sent']
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'response' => ['error' => $e->getMessage()]];
        }
    }
}
