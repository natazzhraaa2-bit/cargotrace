<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\RequestException;

class ExternalApiService
{
    private string $restCountriesBase = 'https://restcountries.com/v3.1';
    private string $openWeatherBase = 'https://api.openweathermap.org/data/2.5';
    private string $nominatimBase = 'https://nominatim.openstreetmap.org';

    /**
     * Get country information from Rest Countries API (free, no key required)
     */
    public function getCountryInfo(string $countryCode): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders(['Accept' => 'application/json'])
                ->get("{$this->restCountriesBase}/alpha/{$countryCode}");

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data[0])) {
                    $country = $data[0];
                    return [
                        'name'       => $country['name']['common'] ?? null,
                        'official'   => $country['name']['official'] ?? null,
                        'capital'    => $country['capital'][0] ?? null,
                        'region'     => $country['region'] ?? null,
                        'subregion'  => $country['subregion'] ?? null,
                        'population' => $country['population'] ?? null,
                        'timezones'  => $country['timezones'] ?? [],
                        'currencies' => array_keys($country['currencies'] ?? []),
                        'languages'  => array_values($country['languages'] ?? []),
                        'flag_emoji' => $country['flag'] ?? null,
                    ];
                }
            }
        } catch (RequestException $e) {
            Log::warning("ExternalApiService: RestCountries request failed for {$countryCode}: " . $e->getMessage());
        } catch (\Exception $e) {
            Log::error("ExternalApiService: Unexpected error for {$countryCode}: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Geocode a location name using Nominatim (OpenStreetMap, free)
     */
    public function geocodeLocation(string $query): ?array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'User-Agent' => 'CargoTrace/1.0 (cargotrace@example.com)',
                ])
                ->get("{$this->nominatimBase}/search", [
                    'q'              => $query,
                    'format'         => 'json',
                    'limit'          => 1,
                    'addressdetails' => 1,
                ]);

            if ($response->successful() && !empty($response->json())) {
                $result = $response->json()[0];
                return [
                    'lat'         => (float)$result['lat'],
                    'lng'         => (float)$result['lon'],
                    'display_name' => $result['display_name'] ?? null,
                    'country'     => $result['address']['country'] ?? null,
                    'country_code' => strtoupper($result['address']['country_code'] ?? ''),
                    'city'        => $result['address']['city'] ?? $result['address']['town'] ?? $result['address']['village'] ?? null,
                ];
            }
        } catch (RequestException $e) {
            Log::warning("ExternalApiService: Nominatim geocoding failed for '{$query}': " . $e->getMessage());
        } catch (\Exception $e) {
            Log::error("ExternalApiService: Unexpected geocoding error: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Get port/location exchange rate (using exchangerate.host - free tier)
     */
    public function getExchangeRate(string $from, string $to): ?float
    {
        try {
            $response = Http::timeout(10)
                ->get("https://api.exchangerate.host/convert", [
                    'from'   => strtoupper($from),
                    'to'     => strtoupper($to),
                    'amount' => 1,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['result'] ?? null;
            }
        } catch (\Exception $e) {
            Log::warning("ExternalApiService: Exchange rate fetch failed ({$from}->{$to}): " . $e->getMessage());
        }

        return null;
    }

    /**
     * Mock carrier API call (simulates integration with shipping carrier)
     */
    public function fetchCarrierTracking(string $carrierApiEndpoint, string $trackingNumber, string $apiKey): array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => "Bearer {$apiKey}",
                    'Accept'        => 'application/json',
                ])
                ->get("{$carrierApiEndpoint}/track/{$trackingNumber}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => "Carrier API returned HTTP {$response->status()}",
                'status'  => $response->status(),
            ];
        } catch (RequestException $e) {
            Log::error("ExternalApiService: Carrier tracking API error for {$trackingNumber}: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => 'Request failed: ' . $e->getMessage(),
            ];
        } catch (\Exception $e) {
            Log::error("ExternalApiService: Unexpected error fetching carrier tracking: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => 'Unexpected error: ' . $e->getMessage(),
            ];
        }
    }
}
