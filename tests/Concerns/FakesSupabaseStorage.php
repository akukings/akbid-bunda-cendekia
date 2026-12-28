<?php

namespace Tests\Concerns;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

trait FakesSupabaseStorage
{
    protected function fakeSupabaseStorage(): void
    {
        config([
            'services.supabase.url' => 'https://test.supabase.co',
            'services.supabase.key' => 'test-service-role-key',
            'services.supabase.bucket' => 'media',
        ]);

        Http::fake([
            'https://test.supabase.co/storage/v1/object/*' => Http::response(['Key' => 'media'], 200),
        ]);
    }

    protected function assertSupabaseFileUploaded(string $path): void
    {
        Http::assertSent(function (Request $request) use ($path): bool {
            return $request->method() === 'POST'
                && $request->url() === 'https://test.supabase.co/storage/v1/object/media/'.$path
                && $request->hasHeader('Authorization', 'Bearer test-service-role-key')
                && $request->hasHeader('apikey', 'test-service-role-key')
                && $request->hasHeader('x-upsert', 'true');
        });
    }

    protected function assertSupabaseFileDeleted(string $path): void
    {
        Http::assertSent(function (Request $request) use ($path): bool {
            return $request->method() === 'DELETE'
                && $request->url() === 'https://test.supabase.co/storage/v1/object/media'
                && $request->data() === ['prefixes' => [$path]]
                && $request->hasHeader('Authorization', 'Bearer test-service-role-key')
                && $request->hasHeader('apikey', 'test-service-role-key');
        });
    }

    protected function supabasePublicUrl(string $path): string
    {
        return 'https://test.supabase.co/storage/v1/object/public/media/'.$path;
    }
}
