<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

final class SupabaseStorage
{
    public function upload(UploadedFile $file, string $folder): string
    {
        $this->ensureConfigured();

        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $path = trim($folder, '/').'/'.Str::uuid().'.'.$extension;
        $contents = file_get_contents($file->getRealPath());

        $response = Http::withToken((string) config('services.supabase.key'))
            ->withHeaders([
                'apikey' => (string) config('services.supabase.key'),
                'x-upsert' => 'true',
            ])
            ->withBody($contents === false ? '' : $contents, $file->getMimeType() ?: 'application/octet-stream')
            ->timeout(60)
            ->post($this->objectUrl($path));

        if ($response->failed()) {
            Log::error('Supabase Storage upload failed.', [
                'path' => $path,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('Gagal mengunggah gambar ke Supabase Storage (HTTP '.$response->status().').');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if (! PublicStorage::isStored($path)) {
            return;
        }

        if (! $this->isConfigured()) {
            return;
        }

        $response = Http::withToken((string) config('services.supabase.key'))
            ->withHeaders(['apikey' => (string) config('services.supabase.key')])
            ->timeout(30)
            ->delete($this->bucketUrl(), ['prefixes' => [$path]]);

        if ($response->failed()) {
            Log::warning('Supabase Storage delete failed.', [
                'path' => $path,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    }

    public function publicUrl(?string $path): ?string
    {
        if (blank($path) || ! $this->isConfigured()) {
            return null;
        }

        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $bucket = trim((string) config('services.supabase.bucket'), '/');
        $encodedPath = implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));

        return $baseUrl.'/storage/v1/object/public/'.rawurlencode($bucket).'/'.$encodedPath;
    }

    public function isConfigured(): bool
    {
        return filled(config('services.supabase.url'))
            && filled(config('services.supabase.key'))
            && filled(config('services.supabase.bucket'));
    }

    private function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Konfigurasi Supabase Storage belum lengkap. Periksa SUPABASE_URL, SUPABASE_SERVICE_ROLE_KEY, dan SUPABASE_STORAGE_BUCKET.');
        }
    }

    private function bucketUrl(): string
    {
        return rtrim((string) config('services.supabase.url'), '/')
            .'/storage/v1/object/'.rawurlencode(trim((string) config('services.supabase.bucket'), '/'));
    }

    private function objectUrl(string $path): string
    {
        $encodedPath = implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));

        return $this->bucketUrl().'/'.$encodedPath;
    }
}
