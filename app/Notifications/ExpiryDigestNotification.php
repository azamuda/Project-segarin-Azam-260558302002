<?php

namespace App\Notifications;

use App\Models\FoodItem;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class ExpiryDigestNotification extends Notification
{
    use Queueable;

    /**
     * @param  Collection<int, FoodItem>  $expiringItems
     * @param  Collection<int, FoodItem>  $expiredItems
     */
    public function __construct(
        public readonly Collection $expiringItems,
        public readonly Collection $expiredItems,
        public readonly int $reminderDays = 3,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $totalCount = $this->expiringItems->count() + $this->expiredItems->count();
        $estimatedValue = (float) $this->expiringItems->sum('purchase_price')
            + (float) $this->expiredItems->sum('purchase_price');

        $mail = (new MailMessage)
            ->subject("Pengingat Dapur SegarIn: {$totalCount} Bahan Perlu Segera Diperhatikan")
            ->greeting("Halo {$notifiable->name},")
            ->line("Berikut ringkasan stok dapur SegarIn Anda per hari ini (jendela pengingat H-{$this->reminderDays} hari):");

        if ($this->expiringItems->isNotEmpty()) {
            $mail->line("Mendekati Kedaluwarsa ({$this->expiringItems->count()} bahan):");
            foreach ($this->expiringItems->take(10) as $item) {
                $daysLeft = $item->days_remaining;
                $whenLabel = $daysLeft === 0 ? 'hari ini' : "dalam {$daysLeft} hari";
                $mail->line("- {$item->name} ({$item->quantity} {$item->unit}) — kedaluwarsa {$whenLabel} ({$item->expiry_date->format('d M Y')})");
            }
        }

        if ($this->expiredItems->isNotEmpty()) {
            $mail->line("Sudah Melewati Kedaluwarsa ({$this->expiredItems->count()} bahan):");
            foreach ($this->expiredItems->take(10) as $item) {
                $mail->line("- {$item->name} ({$item->quantity} {$item->unit}) — lewat sejak {$item->expiry_date->format('d M Y')}");
            }
        }

        if ($estimatedValue > 0) {
            $formattedValue = number_format($estimatedValue, 0, ',', '.');
            $mail->line("Estimasi nilai bahan yang berisiko terbuang: Rp {$formattedValue}.");
        }

        return $mail
            ->action('Buka Dashboard Dapur', route('dashboard'))
            ->line('Anda dapat mengatur frekuensi pengingat kedaluwarsa kapan saja melalui halaman Profil ('.route('profile').').');
    }
}
