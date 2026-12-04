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
            || isset($_ENV['VERCEL'])
            || isset($_SERVER['VERCEL']);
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
        if (blank($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            if ($this->isSupabaseStorageConfigured()) {
                $this->deleteFromSupabase($path);
            }

            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Ubah nilai photo_path menjadi URL publik yang siap dirender pada tag <img>.
     */
    public function resolveUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset('storage/'.$path);
    }

    /**
     * Unggah file foto ke Supabase Storage bucket publik menggunakan REST API.
     */
    private function storeToSupabase(UploadedFile $photo): string
    {
        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_key');
        $bucket = (string) config('services.supabase.bucket', 'food-photos');
        $extension = $photo->guessExtension() ?: 'jpg';
        $objectPath = 'food-photos/'.Str::uuid().'.'.$extension;
        $endpoint = "{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$serviceKey}",
                'apikey' => $serviceKey,
                'x-upsert' => 'true',
            ])
                ->withBody($photo->get(), $photo->getMimeType() ?: 'application/octet-stream')
                ->timeout(15)
                ->post($endpoint);

            if (! $response->successful()) {
                Log::warning('Supabase Storage upload failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new RuntimeException('Gagal mengunggah foto ke Supabase Storage.');
            }
        } catch (RuntimeException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::warning('Supabase Storage upload exception', [
                'message' => $e->getMessage(),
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
        $bucket = (string) config('services.supabase.bucket', 'food-photos');
        $prefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

        if (! str_starts_with($publicUrl, $prefix)) {
            return;
        }

        $objectPath = substr($publicUrl, strlen($prefix));
        if ($objectPath === '') {
            return;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$serviceKey}",
                'apikey' => $serviceKey,
            ])
                ->timeout(10)
                ->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

            if (! $response->successful()) {
                Log::warning('Supabase Storage delete failed', [
                    'status' => $response->status(),
                    'object' => $objectPath,
                ]);
            }
        } catch (Throwable $e) {
            Log::warning('Supabase Storage delete exception', [
                'message' => $e->getMessage(),
            ]);
        }
    }
}
