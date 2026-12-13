<?php

namespace App\Livewire\User;

use App\Models\FoodItem;
use App\Services\KitchenAiService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Tanya Asisten AI — SegarIn')]
class KitchenAssistant extends Component
{
    public string $question = '';

    /**
     * @var array<int, array{role: string, content: string, mode_label?: string, time: string}>
     */
    #[Locked]
    public array $messages = [];

    public function mount(): void
    {
        $saved = session($this->sessionKey());
        if (is_array($saved) && count($saved) > 0) {
            $sanitized = collect($saved)
                ->filter(fn (mixed $msg): bool => is_array($msg)
                    && in_array($msg['role'] ?? '', ['user', 'assistant'], true)
                    && is_string($msg['content'] ?? null)
                    && is_string($msg['time'] ?? null))
                ->take(-20)
                ->values()
                ->all();

            if (count($sanitized) > 0) {
                $this->messages = $sanitized;

                return;
            }
        }

        $this->initWelcomeMessage();
        $this->persistMessages();
    }

    /**
     * Kirim pertanyaan pengguna ke Asisten Dapur AI dengan konteks stok aktif.
     */
    public function ask(KitchenAiService $aiService): void
    {
        $this->validate([
            'question' => ['required', 'string', 'min:2', 'max:500'],
        ], [
            'question.required' => 'Tuliskan pertanyaan terlebih dahulu sebelum mengirim.',
            'question.min' => 'Pertanyaan minimal terdiri dari 2 karakter.',
            'question.max' => 'Pertanyaan maksimal 500 karakter.',
        ]);

        $throttleKey = 'ai-assistant:'.auth()->id();
        if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->dispatch('notify', message: "Terlalu banyak permintaan ke Asisten AI. Silakan tunggu {$seconds} detik lagi.");

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        $cleanQuestion = trim($this->question);

        $history = collect($this->messages)
            ->take(-6)
            ->map(fn (array $msg): array => [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ])
            ->values()
            ->all();

        $this->messages[] = [
            'role' => 'user',
            'content' => $cleanQuestion,
            'time' => now()->format('H:i'),
        ];

        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $response = $aiService->askKitchenAssistant($cleanQuestion, $activeItems, $history);

        $this->messages[] = [
            'role' => 'assistant',
            'content' => $response['answer'],
            'mode_label' => $response['mode_label'],
            'time' => now()->format('H:i'),
        ];

        $this->persistMessages();
        $this->reset('question');
    }

    /**
     * Jalankan salah satu pertanyaan cepat yang dipilih pengguna.
     */
    public function askQuickPrompt(string $prompt, KitchenAiService $aiService): void
    {
        $this->question = $prompt;
        $this->ask($aiService);
    }

    /**
     * Bersihkan riwayat obrolan dan tampilkan sapaan awal terbaru.
     */
    public function clearChat(): void
    {
        session()->forget($this->sessionKey());
        $this->messages = [];
        $this->initWelcomeMessage();
        $this->persistMessages();
        $this->reset('question');
        $this->resetValidation();
        $this->dispatch('notify', message: 'Percakapan dengan Asisten Dapur AI telah direset.');
    }

    public function render(): View
    {
        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $urgentCount = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS)->count();
        $expiredCount = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining < 0)->count();

        $quickPrompts = [
            'Apa resep yang enak untuk memasak nasi goreng?',
            'Menu apa yang cocok dimasak hari ini dari isi kulkas saya?',
            'Bahan apa saja yang hampir kedaluwarsa dan perlu diprioritaskan?',
            'Bagaimana cara menyimpan sayuran dan protein agar lebih awet?',
        ];

        return view('livewire.user.kitchen-assistant', [
            'activeCount' => $activeItems->count(),
            'urgentCount' => $urgentCount,
            'expiredCount' => $expiredCount,
            'isLiveAiConfigured' => app(KitchenAiService::class)->isLiveAiConfigured(),
            'quickPrompts' => $quickPrompts,
        ]);
    }

    private function initWelcomeMessage(): void
    {
        $activeItems = FoodItem::where('user_id', auth()->id())
            ->active()
            ->orderBy('expiry_date', 'asc')
            ->limit(100)
            ->get();

        $activeCount = $activeItems->count();
        $urgentCount = $activeItems->filter(fn (FoodItem $item): bool => $item->days_remaining >= 0 && $item->days_remaining <= FoodItem::EXPIRING_SOON_DAYS)->count();

        $intro = $activeCount > 0
            ? "Halo! Saya Asisten Dapur SegarIn. Saat ini terdapat {$activeCount} bahan aktif di dapur Anda"
                .($urgentCount > 0 ? ' ('.$urgentCount.' di antaranya perlu segera diolah dalam '.FoodItem::EXPIRING_SOON_DAYS.' hari).' : ' dan semuanya dalam pantauan baik.')
            : 'Halo! Saya Asisten Dapur SegarIn. Saat ini stok dapur Anda masih kosong, namun Anda tetap bisa bertanya seputar resep hemat dan tips penyimpanan bahan.';

        $this->messages[] = [
            'role' => 'assistant',
            'content' => "{$intro}\n\nAnda bebas menanyakan resep masakan apa saja (misal resep nasi goreng, soto, atau ide sarapan), teknik memasak, cara menyimpan bahan agar awet, maupun ide olahan dari isi kulkas Anda.",
            'mode_label' => app(KitchenAiService::class)->isLiveAiConfigured() ? 'Gemini AI Siap' : 'Smart Local Engine',
            'time' => now()->format('H:i'),
        ];
    }

    private function sessionKey(): string
    {
        return 'kitchen_assistant_messages_'.auth()->id();
    }

    private function persistMessages(): void
    {
        if (count($this->messages) > 20) {
            $this->messages = array_values(array_slice($this->messages, -20));
        }

        session([$this->sessionKey() => $this->messages]);
    }
}
