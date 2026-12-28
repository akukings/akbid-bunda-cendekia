<?php

namespace Tests\Feature;

use App\Support\PublicStorage;
use App\Support\SupabaseStorage;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class SupabaseStorageTest extends TestCase
{
    private function configureSupabase(): void
    {
        config([
            'services.supabase.url' => 'https://test.supabase.co',
            'services.supabase.key' => 'test-service-role-key',
            'services.supabase.bucket' => 'media',
        ]);
    }

    private function fakePng(string $name = 'gambar.png'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }

    public function test_upload_mengirim_berkas_ke_supabase_storage(): void
    {
        $this->configureSupabase();
        Http::fake([
            'https://test.supabase.co/storage/v1/object/media/*' => Http::response(['Key' => 'media'], 200),
        ]);

        $file = $this->fakePng();
        $bytes = file_get_contents($file->getRealPath());
        $path = app(SupabaseStorage::class)->upload($file, 'news');

        $this->assertStringStartsWith('news/', $path);
        $this->assertStringEndsWith('.png', $path);

        Http::assertSent(function (Request $request) use ($path, $bytes): bool {
            return $request->method() === 'POST'
                && $request->url() === 'https://test.supabase.co/storage/v1/object/media/'.$path
                && $request->hasHeader('Authorization', 'Bearer test-service-role-key')
                && $request->hasHeader('apikey', 'test-service-role-key')
                && $request->hasHeader('x-upsert', 'true')
                && $request->hasHeader('Content-Type', 'image/png')
                && $request->body() === $bytes;
        });
    }

    public function test_upload_gagal_melempar_exception_saat_supabase_menolak(): void
    {
        $this->configureSupabase();
        Http::fake([
            'https://test.supabase.co/storage/v1/object/media/*' => Http::response(['message' => 'Bucket not found'], 400),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Gagal mengunggah gambar ke Supabase Storage (HTTP 400).');

        app(SupabaseStorage::class)->upload($this->fakePng(), 'news');
    }

    public function test_hapus_hanya_mengirim_prefix_untuk_berkas_unggahan(): void
    {
        $this->configureSupabase();
        Http::fake([
            'https://test.supabase.co/storage/v1/object/media' => Http::response([], 200),
        ]);

        $storage = app(SupabaseStorage::class);
        $storage->delete('news/foto.png');
        $storage->delete('images/logo-bawaan.jpg');
        $storage->delete(null);

        Http::assertSentCount(1);
        Http::assertSent(function (Request $request): bool {
            return $request->method() === 'DELETE'
                && $request->url() === 'https://test.supabase.co/storage/v1/object/media'
                && $request->data() === ['prefixes' => ['news/foto.png']];
        });
    }

    public function test_url_publik_memakai_url_supabase_dan_path_bawaan_tetap_lokal(): void
    {
        $this->configureSupabase();

        $this->assertSame(
            'https://test.supabase.co/storage/v1/object/public/media/community-services/foto.png',
            PublicStorage::url('community-services/foto.png'),
        );
        $this->assertSame(asset('images/hero_kampus_kebidanan.jpg'), PublicStorage::url('images/hero_kampus_kebidanan.jpg'));
        $this->assertSame('https://contoh.test/gambar.jpg', PublicStorage::url('https://contoh.test/gambar.jpg'));
    }
}
