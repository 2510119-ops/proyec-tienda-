<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CurrencyConverter
{
    /**
     * Tasas de respaldo si la API externa no responde (aproximadas, demo).
     */
    private const TASAS_RESPALDO = [
        'USD' => ['MXN' => 17.50, 'EUR' => 0.92],
        'EUR' => ['MXN' => 19.00, 'USD' => 1.09],
        'MXN' => ['USD' => 0.057, 'EUR' => 0.053],
    ];

    /**
     * Convierte un monto a la moneda destino (MXN por defecto).
     */
    public function convert(float $amount, string $from = 'USD', string $to = 'MXN'): float
    {
        return round($amount * $this->tasa($from, $to), 2);
    }

    /**
     * Convierte un monto a la moneda configurada para la tienda.
     */
    public function aMonedaTienda(float $amount, string $from = 'USD'): float
    {
        return $this->convert($amount, $from, config('tienda.moneda', 'MXN'));
    }

    /**
     * Tasa de cambio entre dos monedas. Se cachea 12 horas para no golpear la
     * API en cada precio renderizado del catálogo.
     */
    public function tasa(string $from = 'USD', string $to = 'MXN'): float
    {
        if ($from === $to) {
            return 1.0;
        }

        return Cache::remember("tasa:{$from}:{$to}", now()->addHours(12), function () use ($from, $to) {
            try {
                $response = Http::timeout(5)->get(
                    config('services.currency.url', 'https://api.exchangerate.host/latest'),
                    ['base' => $from, 'symbols' => $to]
                );

                if ($response->successful()) {
                    $tasa = data_get($response->json(), 'rates.'.$to);

                    if (is_numeric($tasa) && (float) $tasa > 0) {
                        return (float) $tasa;
                    }
                }
            } catch (\Throwable $e) {
                // Se usa la tasa de respaldo cuando el servicio no está disponible.
            }

            return (float) (self::TASAS_RESPALDO[$from][$to] ?? 1.0);
        });
    }
}
