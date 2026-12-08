<?php

namespace App\Services;

use App\Models\FoodItem;
use App\Models\User;
use App\Notifications\ExpiryDigestNotification;
use Illuminate\Support\Collection;

class ExpiryReminderService
{
    public const ALLOWED_DAYS = [1, 2, 3, 5, 7];

    /**
     * Ambil daftar bahan aktif mendekati dan melewati kedaluwarsa untuk satu pengguna.
     *
     * @return array{expiring: Collection<int, FoodItem>, expired: Collection<int, FoodItem>, window_days: int}
     */
    public function getUrgentItemsForUser(User $user, ?int $days = null): array
    {
        $windowDays = max(1, min(14, (int) ($days ?? $user->expiry_reminder_days ?? FoodItem::EXPIRING_SOON_DAYS)));
        $cutoffDate = now()->addDays($windowDays)->toDateString();

        $items = FoodItem::query()
            ->where('user_id', $user->id)
            ->active()
            ->whereDate('expiry_date', '<=', $cutoffDate)
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expired = $items->filter(fn (FoodItem $item): bool => $item->days_remaining < 0)->values();
        $expiring = $items->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= $windowDays)->values();

        return [
            'expiring' => $expiring,
            'expired' => $expired,
            'window_days' => $windowDays,
        ];
    }

    /**
     * Kirim ringkasan pengingat kedaluwarsa kepada satu pengguna bila memenuhi syarat.
     */
    public function sendDigestForUser(User $user, bool $force = false, bool $dryRun = false): bool
    {
        if (! $force) {
            if (! $user->expiry_reminders_enabled) {
                return false;
            }

            if ($user->last_expiry_reminded_at?->isToday()) {
                return false;
            }
        }

        $urgent = $this->getUrgentItemsForUser($user);

        if ($urgent['expiring']->isEmpty() && $urgent['expired']->isEmpty()) {
            return false;
        }

        if (! $dryRun) {
            $user->notify(new ExpiryDigestNotification(
                $urgent['expiring'],
                $urgent['expired'],
                $urgent['window_days']
            ));

            $user->forceFill([
                'last_expiry_reminded_at' => now(),
            ])->save();
        }

        return true;
    }

    /**
     * Jalankan pengiriman digest pengingat harian untuk seluruh pengguna yang mengaktifkannya.
     *
     * @return array{checked: int, sent: int, skipped: int}
     */
    public function sendDailyDigests(bool $force = false, bool $dryRun = false): array
    {
        $checked = 0;
        $sent = 0;
        $skipped = 0;

        User::query()
            ->where('expiry_reminders_enabled', true)
            ->orderBy('id')
            ->chunkById(100, function (Collection $users) use ($force, $dryRun, &$checked, &$sent, &$skipped): void {
                foreach ($users as $user) {
                    $checked++;

                    if ($this->sendDigestForUser($user, $force, $dryRun)) {
                        $sent++;
                    } else {
                        $skipped++;
                    }
                }
            });

        return [
            'checked' => $checked,
            'sent' => $sent,
            'skipped' => $skipped,
        ];
    }
}
