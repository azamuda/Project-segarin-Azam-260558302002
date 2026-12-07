<div class="space-y-6">

    {{-- ── 1. Header Banner Deep Olive (Warm Organic Editorial) ────────── --}}
    <div class="relative rounded-3xl overflow-hidden bg-[#39442B] text-[#F7F3EB] border border-[#4B583A] shadow-raised p-6 sm:p-8">
        {{-- Subtle Botanical Line-Art Corner Ornament --}}
        <svg class="pointer-events-none absolute -top-8 -right-8 w-52 h-52 text-[#FCFBF7]/[0.06]" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M175 20 C120 60, 85 100, 35 175" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M108 90 C140 78, 168 92, 172 122 C140 130, 118 116, 108 90 Z" stroke="currentColor" stroke-width="1.5"/>
            <path d="M82 128 C52 122, 36 100, 42 74 C70 80, 84 102, 82 128 Z" stroke="currentColor" stroke-width="1.5"/>
        </svg>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2.5 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $isLiveAiConfigured ? 'bg-[#E6EFE6]/18 text-[#C7D3BA] border border-[#C7D3BA]/30' : 'bg-[#F8EFE0]/15 text-[#E8D3B0] border border-[#E8D3B0]/30' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isLiveAiConfigured ? 'bg-[#A8C4A4] animate-pulse' : 'bg-[#E8D3B0]' }}"></span>
                        <span>{{ $isLiveAiConfigured ? 'Gemini AI Aktif' : 'Smart Local Engine' }}</span>
                    </span>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium bg-[#2B3420]/75 text-[#EFE8DC] border border-[#FCFBF7]/12">
                        <span>{{ $activeCount }} bahan aktif</span>
                        <span class="text-[#C7D3BA]/60">&bull;</span>
                        <span class="text-[#E8D3B0]">{{ $urgentCount }} segera olah</span>
                        @if($expiredCount > 0)
                            <span class="text-[#C7D3BA]/60">&bull;</span>
                            <span class="text-[#F7E6E4]">{{ $expiredCount }} kedaluwarsa</span>
                        @endif
                    </span>
                </div>

                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#FCFBF7] leading-tight">
                    Tanya Asisten Dapur AI
                </h1>
                <p class="text-xs sm:text-sm text-[#EFE8DC]/85 leading-relaxed">
                    Tanyakan apa saja seputar resep masakan favorit, tips memasak &amp; penyimpanan bahan, hingga rekomendasi menu dari isi kulkas Anda agar bebas mubazir.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('recipes') }}" wire:navigate
                   class="btn-press inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-semibold text-[#FCFBF7] border border-[#FCFBF7]/25 bg-[#FCFBF7]/10 hover:bg-[#FCFBF7]/18 transition-all">
                    <span>Lihat Saran Menu</span>
                </a>
                <button type="button"
                        wire:click="clearChat"
                        class="btn-press inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-semibold text-[#39442B] bg-[#F7F3EB] hover:bg-[#FCFBF7] transition-all shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Reset Obrolan</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ── 2. Area Percakapan Interaktif ───────────────────────────────── --}}
    <div class="rounded-3xl bg-[#FCFBF7] border border-[#E5DDD0] shadow-card overflow-hidden flex flex-col">

        {{-- Daftar Pesan --}}
        <div class="p-5 sm:p-7 space-y-5 max-h-[30rem] overflow-y-auto bg-[#FCFBF7]">
            @foreach($messages as $idx => $msg)
                <div wire:key="chat-msg-{{ $idx }}"
                     class="flex {{ $msg['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-2xl w-fit {{ $msg['role'] === 'user' ? 'items-end' : 'items-start' }} flex flex-col gap-1.5">

                        {{-- Label Pengirim --}}
                        <div class="flex items-center gap-2 px-1 text-[10px] font-semibold uppercase tracking-wider text-[#6B6A62]">
                            @if($msg['role'] === 'user')
                                <span>Anda</span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[#556343]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#556343]"></span>
                                    <span>Asisten SegarIn</span>
                                </span>
                                @if(!empty($msg['mode_label']))
                                    <span class="px-2 py-0.5 rounded-full bg-[#EFE8DC] text-[#6B6A62] border border-[#E2D9C8] normal-case tracking-normal font-medium">
                                        {{ $msg['mode_label'] }}
                                    </span>
                                @endif
                            @endif
                            <span class="font-mono text-[#8C8A80]">{{ $msg['time'] }}</span>
                        </div>

                        {{-- Bubble Pesan --}}
                        @if($msg['role'] === 'user')
                            <div class="rounded-2xl rounded-tr-sm px-4 py-3 bg-[#556343] text-[#FCFBF7] text-sm leading-relaxed shadow-xs">
                                {!! nl2br(e($msg['content'])) !!}
                            </div>
                        @else
                            <div class="rounded-2xl rounded-tl-sm px-5 py-3.5 bg-[#F7F3EB] border border-[#E5DDD0] text-[#2C3026] text-sm leading-relaxed">
                                {!! nl2br(e($msg['content'])) !!}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- Indikator Loading Livewire --}}
            <div wire:loading wire:target="ask,askQuickPrompt" class="flex justify-start">
                <div class="rounded-2xl rounded-tl-sm px-5 py-3.5 bg-[#EFE8DC] border border-[#E2D9C8] text-[#6B6A62] text-xs font-medium inline-flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#556343] animate-ping"></span>
                    <span>Asisten SegarIn sedang menyiapkan jawaban berdasarkan stok dapur Anda...</span>
                </div>
            </div>
        </div>

        {{-- Pertanyaan Cepat (Quick Prompts) --}}
        <div class="px-5 sm:px-7 py-3.5 bg-[#EFE8DC]/65 border-t border-[#E5DDD0]">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#6B6A62] mb-2.5">
                Pertanyaan Cepat
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($quickPrompts as $promptIdx => $prompt)
                    <button type="button"
                            wire:key="quick-prompt-{{ $promptIdx }}"
                            wire:click="askQuickPrompt(@js($prompt))"
                            wire:loading.attr="disabled"
                            class="btn-press px-3.5 py-1.5 rounded-full text-xs font-medium bg-[#FCFBF7] hover:bg-[#E6EFE6] text-[#2C3026] hover:text-[#3A5A40] border border-[#DDD4C6] hover:border-[#3A5A40]/30 transition-all text-left disabled:opacity-50">
                        {{ $prompt }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Form Input Pertanyaan --}}
        <form wire:submit="ask" class="p-4 sm:p-5 bg-[#FCFBF7] border-t border-[#E5DDD0]">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="flex-1">
                    <label for="assistant-question" class="sr-only">Tulis pertanyaan untuk Asisten Dapur AI</label>
                    <input id="assistant-question"
                           type="text"
                           wire:model="question"
                           placeholder="Tanya apa saja, misal: 'Apa resep yang enak untuk memasak nasi goreng?' atau cek stok kulkas"
                           class="w-full rounded-xl border border-[#DDD4C6] bg-[#FCFBF7] px-4 py-3 text-sm text-[#2C3026] placeholder:text-[#8C8A80] focus:border-[#556343] focus:outline-none focus:ring-2 focus:ring-[#556343]/25" />
                </div>

                <button type="submit"
                        wire:loading.attr="disabled"
                        class="btn-press inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-sm font-semibold text-[#FCFBF7] bg-[#556343] hover:bg-[#445035] transition-all shadow-btn disabled:opacity-60 shrink-0">
                    <span wire:loading.remove wire:target="ask,askQuickPrompt">Kirim</span>
                    <span wire:loading wire:target="ask,askQuickPrompt">Mengirim...</span>
                    <svg wire:loading.remove wire:target="ask,askQuickPrompt" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
            @error('question')
                <p class="mt-2 text-xs font-medium text-[#A6443A]">{{ $message }}</p>
            @enderror
        </form>
    </div>

</div>
