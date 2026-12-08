<?php

namespace App\Services;

use App\Models\FoodUsage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FoodWasteReportExportService
{
    /**
     * Sanitasi nilai sel CSV agar aman dari CSV Formula Injection di spreadsheet.
     */
    public function sanitizeCsvCell(mixed $value): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", (string) ($value ?? ''));

        if ($text === '') {
            return '';
        }

        if (preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $text) === 1 || str_starts_with($text, "\t")) {
            return "'".$text;
        }

        return $text;
    }

    /**
     * Tentukan batas awal tanggal berdasarkan kode periode filter.
     */
    public function resolvePeriodStart(string $period): ?Carbon
    {
        return match ($period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
            '7_days' => now()->subDays(7),
            '30_days' => now()->subDays(30),
            default => null,
        };
    }

    /**
     * Ekspor riwayat penggunaan & food waste milik satu pengguna dalam format CSV streaming.
     *
     * @param  array{period?: mixed, type?: mixed, search?: mixed}  $filters
     */
    public function streamUserUsageReport(int $userId, array $filters = []): StreamedResponse
    {
        $filename = 'segarin-laporan-food-waste-'.now()->format('Y-m-d').'.csv';
        $headers = [
            'Tanggal',
            'Nama Bahan',
            'Kategori',
            'Jumlah',
            'Satuan',
            'Status',
            'Alasan / Catatan',
            'Estimasi Nilai (Rp)',
        ];

        $query = $this->buildFilteredQuery($filters, $userId);

        return $this->streamCsvDownload($filename, $headers, function ($handle) use ($query): void {
            foreach ($query->cursor() as $usage) {
                $this->writeCsvRow($handle, [
                    $usage->used_at?->format('Y-m-d H:i') ?? '',
                    $this->sanitizeCsvCell($usage->item_name),
                    $this->sanitizeCsvCell($usage->category),
                    $this->sanitizeCsvCell($usage->quantity),
                    $this->sanitizeCsvCell($usage->unit),
                    $this->formatUsageStatus($usage->type),
                    $this->sanitizeCsvCell($usage->reason),
                    number_format((float) ($usage->estimated_cost ?? 0), 2, '.', ''),
                ]);
            }
        });
    }

    /**
     * Ekspor laporan penggunaan & food waste lintas pengguna untuk Administrator.
     *
     * @param  array{period?: mixed, type?: mixed}  $filters
     */
    public function streamAdminPlatformReport(array $filters = []): StreamedResponse
    {
        $filename = 'segarin-laporan-platform-food-waste-'.now()->format('Y-m-d').'.csv';
        $headers = [
            'Tanggal',
            'Nama Pengguna',
            'Email Pengguna',
            'Nama Bahan',
            'Kategori',
            'Jumlah',
            'Satuan',
            'Status',
            'Alasan / Catatan',
            'Estimasi Nilai (Rp)',
        ];

        $query = $this->buildFilteredQuery($filters)->with('user:id,name,email');

        return $this->streamCsvDownload($filename, $headers, function ($handle) use ($query): void {
            foreach ($query->cursor() as $usage) {
                $this->writeCsvRow($handle, [
                    $usage->used_at?->format('Y-m-d H:i') ?? '',
                    $this->sanitizeCsvCell($usage->user?->name ?? 'Pengguna Terhapus'),
                    $this->sanitizeCsvCell($usage->user?->email ?? '-'),
                    $this->sanitizeCsvCell($usage->item_name),
                    $this->sanitizeCsvCell($usage->category),
                    $this->sanitizeCsvCell($usage->quantity),
                    $this->sanitizeCsvCell($usage->unit),
                    $this->formatUsageStatus($usage->type),
                    $this->sanitizeCsvCell($usage->reason),
                    number_format((float) ($usage->estimated_cost ?? 0), 2, '.', ''),
                ]);
            }
        });
    }

    /**
     * Susun query FoodUsage terfilter berdasarkan periode, tipe, dan kata kunci pencarian.
     *
     * @param  array{period?: mixed, type?: mixed, search?: mixed}  $filters
     * @return Builder<FoodUsage>
     */
    private function buildFilteredQuery(array $filters, ?int $userId = null): Builder
    {
        $period = is_string($filters['period'] ?? null) ? trim($filters['period']) : 'all';
        $type = is_string($filters['type'] ?? null) ? trim($filters['type']) : 'all';
        $search = is_string($filters['search'] ?? null) ? mb_substr(trim($filters['search']), 0, 100) : '';

        $startDate = $this->resolvePeriodStart($period);

        return FoodUsage::query()
            ->when($userId !== null, fn (Builder $query) => $query->where('user_id', $userId))
            ->when($startDate !== null, fn (Builder $query) => $query->where('used_at', '>=', $startDate))
            ->when(in_array($type, ['consumed', 'wasted'], true), fn (Builder $query) => $query->where('type', $type))
            ->when($search !== '', fn (Builder $query) => $query->whereLike('item_name', "%{$search}%"))
            ->orderBy('used_at', 'desc');
    }

    /**
     * Buat StreamedResponse CSV dengan UTF-8 BOM dan header keamanan standar.
     *
     * @param  array<int, string>  $headers
     * @param  callable(resource): void  $writer
     */
    private function streamCsvDownload(string $filename, array $headers, callable $writer): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $writer): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            $this->writeCsvRow($handle, $headers);
            $writer($handle);
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Tulis satu baris CSV dengan konfigurasi delimiter/escape eksplisit untuk PHP 8.4+.
     *
     * @param  resource  $handle
     * @param  array<int, string>  $row
     */
    private function writeCsvRow($handle, array $row): void
    {
        fputcsv($handle, $row, ',', '"', '');
    }

    /**
     * Format label status penggunaan bahan untuk laporan.
     */
    private function formatUsageStatus(string $type): string
    {
        return $type === 'wasted' ? 'Terbuang (Food Waste)' : 'Diolah';
    }
}
