<?php

namespace App\Services;

use App\Contracts\SmsProviderInterface;
use App\Services\Providers\EskizProvider;
use App\Services\Providers\MockProvider;
use App\Services\Providers\PlaymobileProvider;

class SmsProviderFactory
{
    public static function make(string $providerName): SmsProviderInterface
    {
        return match($providerName) {
            'eskiz'      => new EskizProvider(
                config('sms.eskiz.login'),
                config('sms.eskiz.password')
            ),
            'playmobile' => new PlaymobileProvider(
                config('sms.playmobile.login'),
                config('sms.playmobile.password')
            ),
            'mock'       => new MockProvider(),
            default      => throw new \InvalidArgumentException(
                "Provider topilmadi: {$providerName}"
            ),
        };
    }
}
