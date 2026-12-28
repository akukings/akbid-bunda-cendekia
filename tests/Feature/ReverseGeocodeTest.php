<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReverseGeocodeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_koordinat_diterjemahkan_menjadi_detail_alamat_lengkap(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                'display_name' => 'Jalan Melati, Rangkapan Jaya, Pancoran Mas, Depok, Jawa Barat, 16435, Indonesia',
                'name' => '',
                'address' => [
                    'road' => 'Jalan Melati',
                    'village' => 'Rangkapan Jaya',
                    'city_district' => 'Pancoran Mas',
                    'city' => 'Depok',
                    'state' => 'Jawa Barat',
                    'postcode' => '16435',
                    'country' => 'Indonesia',
                ],
            ], 200),
        ]);

        $this->getJson('/lokasi/alamat?latitude=-6.4025&longitude=106.7942')
            ->assertOk()
            ->assertJson([
                'display_name' => 'Jalan Melati, Rangkapan Jaya, Pancoran Mas, Depok, Jawa Barat, 16435, Indonesia',
                'street' => 'Jalan Melati',
                'village' => 'Rangkapan Jaya',
                'district' => 'Pancoran Mas',
                'city' => 'Depok',
                'province' => 'Jawa Barat',
                'postcode' => '16435',
                'country' => 'Indonesia',
            ]);

        Http::assertSent(function (Request $request): bool {
            $userAgent = $request->header('User-Agent')[0] ?? '';

            return str_starts_with($request->url(), 'https://nominatim.openstreetmap.org/reverse')
                && (float) $request['lat'] === -6.4025
                && (float) $request['lon'] === 106.7942
                && $request['format'] === 'jsonv2'
                && (int) $request['addressdetails'] === 1
                && str_contains($userAgent, (string) config('app.name'))
                && $request->hasHeader('Accept-Language', 'id');
        });
    }

    public function test_hasil_alamat_disimpan_di_cache(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                'display_name' => 'Depok, Jawa Barat, Indonesia',
                'address' => [
                    'city' => 'Depok',
                    'state' => 'Jawa Barat',
                    'country' => 'Indonesia',
                ],
            ], 200),
        ]);

        $this->getJson('/lokasi/alamat?latitude=-6.4025&longitude=106.7942')->assertOk();
        $this->getJson('/lokasi/alamat?latitude=-6.4025&longitude=106.7942')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_validasi_menolak_koordinat_tidak_valid(): void
    {
        Http::fake();

        $this->getJson('/lokasi/alamat?latitude=bukan-angka&longitude=200')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['latitude', 'longitude']);

        Http::assertNothingSent();
    }

    public function test_layanan_geocoding_gagal_menghasilkan_502(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response('Service unavailable', 503),
        ]);

        $this->getJson('/lokasi/alamat?latitude=-6.4025&longitude=106.7942')
            ->assertStatus(502)
            ->assertJson([
                'message' => 'Layanan pencarian alamat sedang tidak tersedia.',
            ]);
    }

    public function test_titik_tanpa_alamat_mengembalikan_data_kosong(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                'error' => 'Unable to geocode',
            ], 200),
        ]);

        $this->getJson('/lokasi/alamat?latitude=-6.4025&longitude=106.7942')
            ->assertOk()
            ->assertJson([
                'display_name' => '',
                'street' => '',
                'village' => '',
                'district' => '',
                'city' => '',
                'province' => '',
                'postcode' => '',
            ]);
    }
}
