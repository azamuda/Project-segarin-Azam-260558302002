<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class FoodPhotoStorageService
{
    /**
     * Periksa apakah Supabase Storage telah dikonfigurasi di environment.
     */
    public function isSupabaseStorageConfigured(): bool
    {
        return filled(config('services.supabase.url'))
            && filled(config('services.supabase.service_key'));
    }

    /**
     * Periksa apakah aplikasi berjalan di lingkungan serverless Vercel.
     */
    public function isRunningOnVercel(): bool
    {
        return (bool) config('services.vercel.enabled', false)
            || filter_var($_ENV['VERCEL'] ?? $_SERVER['VERCEL'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Periksa apakah penyimpanan foto dapat dilakukan pada environment saat ini.
     */
    public function canStorePhotos(): bool
    {
        return $this->isSupabaseStorageConfigured() || ! $this->isRunningOnVercel();
    }

    /**
     * Simpan foto bahan makanan ke Supabase Storage (jika tersedia) atau disk public lokal.
     */
    public function store(UploadedFile $photo): string
    {
        if ($this->isSupabaseStorageConfigured()) {
            return $this->storeToSupabase($photo);
        }

        return $photo->store('food-photos', 'public');
    }

    /**
     * Hapus foto lama dari Supabase Storage atau disk public lokal.
     */
    public function delete(?string $path): void
    {
        if (blank($path) || str_contains($path, '..')) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            if ($this->isSupabaseStorageConfigured()) {
                $this->deleteFromSupabase($path);
            }

            return;
        }

        if (! str_starts_with($path, 'food-photos/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Ubah nilai photo_path menjadi URL publik yang siap dirender pada tag <img>.
     */
    public function resolveUrl(?string $path): ?string
    {
        if (blank($path) || str_contains($path, '..')) {
            return null;
        }

        $trimmed = trim($path);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $normalized = ltrim($trimmed, '/');
        if ($normalized === '' || preg_match('/^[A-Za-z0-9\/._-]+$/', $normalized) !== 1) {
            return null;
        }

        return '/storage/'.$normalized;
    }

    /**
     * Unggah file foto ke Supabase Storage bucket publik menggunakan REST API.
     */
    private function storeToSupabase(UploadedFile $photo): string
    {
        $mimeType = (string) $photo->getMimeType();
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (! isset($allowedMimes[$mimeType])) {
            throw new RuntimeException('Format berkas foto tidak didukung.');
        }

        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_key');
        $bucket = rawurlencode((string) config('services.supabase.bucket', 'food-photos'));
        $extension = $allowedMimes[$mimeType];
        $objectPath = 'food-photos/'.Str::uuid().'.'.$extension;
        $endpoint = "{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

        try {
            $response = Http::connectTimeout(5)
                ->timeout(15)
                ->withHeaders([
                    'Authorization' => "Bearer {$serviceKey}",
                    'apikey' => $serviceKey,
                    'x-upsert' => 'true',
                ])
                ->withBody($photo->get(), $mimeType)
                ->post($endpoint);

            if (! $response->successful()) {
                Log::warning('Supabase Storage upload failed', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);

                throw new RuntimeException('Gagal mengunggah foto ke Supabase Storage.');
            }
        } catch (RuntimeException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::warning('Supabase Storage upload exception', [
                'error' => mb_substr(str_replace($serviceKey, '[REDACTED]', $e->getMessage()), 0, 300),
            ]);

            throw new RuntimeException('Gagal mengunggah foto ke Supabase Storage.');
        }

        return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
    }

    /**
     * Hapus objek dari Supabase Storage berdasarkan URL publiknya.
     */
    private function deleteFromSupabase(string $publicUrl): void
    {
        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_key');
        $bucket = rawurlencode((string) config('services.supabase.bucket', 'food-photos'));
        $prefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

        if (! str_starts_with($publicUrl, $prefix)) {
            return;
        }

        $objectPath = substr($publicUrl, strlen($prefix));
        if ($objectPath === '' || preg_match('/^food-photos\/[A-Za-z0-9._-]+$/', $objectPath) !== 1) {
            return;
        }

        try {
            $response = Http::connectTimeout(5)
                ->timeout(10)
                ->withHeaders([
                    'Authorization' => "Bearer {$serviceKey}",
                    'apikey' => $serviceKey,
                ])
                ->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

            if (! $response->successful()) {
                Log::warning('Supabase Storage delete failed', [
                    'status' => $response->status(),
                    'object' => $objectPath,
                ]);
            }
        } catch (Throwable $e) {
            Log::warning('Supabase Storage delete exception', [
                'error' => mb_substr(str_replace($serviceKey, '[REDACTED]', $e->getMessage()), 0, 300),
            ]);
        }
    }
}
