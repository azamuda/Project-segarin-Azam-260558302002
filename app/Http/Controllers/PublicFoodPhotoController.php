<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicFoodPhotoController extends Controller
{
    /**
     * Sajikan foto bahan makanan dari disk publik saat symlink storage belum tersedia atau di serverless.
     */
    public function __invoke(Request $request, string $filename): StreamedResponse
    {
        if (
            basename($filename) !== $filename
            || str_contains($filename, '..')
            || preg_match('/^[A-Za-z0-9._-]+$/', $filename) !== 1
        ) {
            abort(404);
        }

        $path = "food-photos/{$filename}";
        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'public, max-age=2592000',
        ]);
    }
}
