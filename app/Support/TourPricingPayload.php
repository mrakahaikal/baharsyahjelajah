<?php

declare(strict_types=1);

namespace App\Support;

use App\Exceptions\MissingCurrencyRateException;
use App\Helpers\LocaleHelper;
use App\Models\TourPackage;
use App\Models\TourPriceTier;
use App\Services\CurrencyService;

class TourPricingPayload
{
    /**
     * @return array<string, array{name: string, prices: list<array{min_pax: int, max_pax: int|null, unit_price: float, formatted_unit: string, symbol: string, decimals: int, dec_sep: string, thousands_sep: string}>}>
     */
    public static function forPackage(TourPackage $package): array
    {
        $package->loadMissing('tiers.priceTiers');

        $currencyService = app(CurrencyService::class);
        $targetCurrency = strtoupper(LocaleHelper::currency());
        $baseCurrency = strtoupper((string) config('currencies.base'));

        $payload = [];

        foreach ($package->tiers as $tier) {
            $prices = $tier->priceTiers
                ->sortBy('min_pax')
                ->values()
                ->map(function (TourPriceTier $priceTier) use ($currencyService, $targetCurrency, $baseCurrency): array {
                    $sourceCurrency = strtoupper((string) ($priceTier->currency ?: $baseCurrency));
                    $effectiveCurrency = $targetCurrency;

                    try {
                        $unitPrice = $currencyService->convertRaw((float) $priceTier->price, $targetCurrency, $sourceCurrency);
                    } catch (MissingCurrencyRateException) {
                        $unitPrice = (float) $priceTier->price;
                        $effectiveCurrency = $sourceCurrency;
                    }

                    $metadata = config("currencies.supported.{$effectiveCurrency}", []);
                    $isBase = $effectiveCurrency === $baseCurrency;

                    return [
                        'min_pax' => (int) $priceTier->min_pax,
                        'max_pax' => $priceTier->max_pax !== null ? (int) $priceTier->max_pax : null,
                        'unit_price' => $unitPrice,
                        'formatted_unit' => $priceTier->formatted_price,
                        'symbol' => (string) ($metadata['symbol'] ?? $effectiveCurrency),
                        'decimals' => (int) ($metadata['decimals'] ?? 2),
                        'dec_sep' => $isBase ? ',' : '.',
                        'thousands_sep' => $isBase ? '.' : ',',
                    ];
                })
                ->all();

            $payload[(string) $tier->id] = [
                'name' => (string) $tier->name,
                'prices' => $prices,
            ];
        }

        return $payload;
    }
}
