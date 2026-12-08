<?php

namespace App\Http\Controllers;

use App\Services\FoodWasteReportExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FoodWasteReportController extends Controller
{
    public function __construct(private readonly FoodWasteReportExportService $exportService) {}

    /**
     * Unduh laporan riwayat konsumsi dan food waste milik pengguna yang sedang login.
     */
    public function exportUser(Request $request): StreamedResponse
    {
        return $this->exportService->streamUserUsageReport(
            (int) $request->user()->id,
            [
                'period' => $request->query('period', 'all'),
                'type' => $request->query('type', 'all'),
                'search' => $request->query('search', ''),
            ]
        );
    }

    /**
     * Unduh laporan riwayat konsumsi dan food waste seluruh platform untuk Administrator.
     */
    public function exportAdmin(Request $request): StreamedResponse
    {
        return $this->exportService->streamAdminPlatformReport([
            'period' => $request->query('period', 'all'),
            'type' => $request->query('type', 'all'),
        ]);
    }
}
