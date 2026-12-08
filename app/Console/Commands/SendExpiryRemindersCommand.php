<?php

namespace App\Console\Commands;

use App\Services\ExpiryReminderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendExpiryRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'segarin:send-expiry-reminders
                            {--force : Kirim ulang meski sudah dikirim hari ini}
                            {--dry-run : Simulasi tanpa mengirim email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim ringkasan pengingat email harian untuk bahan makanan mendekati atau melewati kedaluwarsa.';

    /**
     * Execute the console command.
     */
    public function handle(ExpiryReminderService $reminderService): int
    {
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');

        $summary = $reminderService->sendDailyDigests($force, $dryRun);
        $prefix = $dryRun ? '[DRY-RUN] ' : '';

        $this->info("{$prefix}Pemeriksaan selesai: {$summary['checked']} pengguna diperiksa, {$summary['sent']} dikirim, {$summary['skipped']} dilewati.");

        if (! $dryRun) {
            Log::info('SegarIn daily expiry reminders executed', $summary);
        }

        return self::SUCCESS;
    }
}
