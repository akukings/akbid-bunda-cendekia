<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReverseGeocodeRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ReverseGeocodeController extends Controller
{
    public function __invoke(ReverseGeocodeRequest $request): JsonResponse
    {
        $latitude = round((float) $request->validated('latitude'), 5);
        $longitude = round((float) $request->validated('longitude'), 5);
        $cacheKey = sprintf('reverse-geocode:%.5f:%.5f', $latitude, $longitude);

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return response()->json($cached);
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => config('app.name').' ('.config('app.url').')',
                'Accept-Language' => 'id',
            ])
                ->acceptJson()
                ->timeout(8)
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'addressdetails' => 1,
                    'zoom' => 18,
                ]);
        } catch (ConnectionException) {
            return response()->json([
                'message' => 'Layanan pencarian alamat sedang tidak tersedia.',
            ], 502);
        }

        $payload = $response->json();

        if ($response->failed() || ! is_array($payload)) {
            return response()->json([
                'message' => 'Layanan pencarian alamat sedang tidak tersedia.',
            ], 502);
        }

        $address = $this->normalizeAddress($payload);

        Cache::put($cacheKey, $address, now()->addDay());

        return response()->json($address);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, string>
     */
    private function normalizeAddress(array $payload): array
    {
        $address = is_array($payload['address'] ?? null) ? $payload['address'] : [];
        $street = $this->firstValue($address, ['road', 'pedestrian', 'footway', 'path', 'residential', 'street']);
        $landmark = is_string($payload['name'] ?? null) ? trim($payload['name']) : '';
        $village = $this->firstValue($address, ['village', 'suburb', 'neighbourhood', 'quarter', 'hamlet', 'isolated_dwelling', 'locality']);
        $district = $this->firstValue($address, ['city_district', 'district']);
        $city = $this->firstValue($address, ['city', 'town', 'municipality', 'county']);
        $province = $this->firstValue($address, ['state', 'province', 'region']);
        $postcode = $this->firstValue($address, ['postcode']);
        $country = $this->firstValue($address, ['country']);
        $displayName = is_string($payload['display_name'] ?? null) ? trim($payload['display_name']) : '';

        if ($displayName === '') {
            $displayName = implode(', ', array_values(array_unique(array_filter([
                $street !== '' ? $street : $landmark,
                $village,
                $district,
                $city,
                $province,
                $postcode,
                $country,
            ]))));
        }

        return [
            'display_name' => $displayName,
            'street' => $street,
            'landmark' => $landmark,
            'village' => $village,
            'district' => $district,
            'city' => $city,
            'province' => $province,
            'postcode' => $postcode,
            'country' => $country,
        ];
    }

    /**
     * @param  array<string, mixed>  $address
     * @param  list<string>  $keys
     */
    private function firstValue(array $address, array $keys): string
    {
        foreach ($keys as $key) {
            if (isset($address[$key]) && is_scalar($address[$key])) {
                $value = trim((string) $address[$key]);

                if ($value !== '') {
                    return $value;
                }
            }
        }

        return '';
    }
}
