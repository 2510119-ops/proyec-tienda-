<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CurrencyConverter
{
    public function convert(float $amount, string $from = 'USD', string $to = 'EUR'): float
    {
        if ($from === $to) {
            return round($amount, 2);
        }

        try {
            $response = Http::timeout(5)->get(config('services.currency.url', 'https://api.exchangerate.host/latest'), [
                'base' => $from,
                'symbols' => $to,
            ]);

            if ($response->successful()) {
                $rate = data_get($response->json(), 'rates.'.$to, null);

                if (is_numeric($rate)) {
                    return round($amount * (float) $rate, 2);
                }
            }
        } catch (\Throwable $exception) {
            // Fallback to a stable demo rate if the external service is unavailable.
        }

        return round($amount * ($to === 'EUR' ? 0.92 : 1), 2);
    }
}
