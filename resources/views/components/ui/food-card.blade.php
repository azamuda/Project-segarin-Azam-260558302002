@props([
    'item',
    'showPrice' => false,
    'wireKeyPrefix' => 'food-card',
    'ownerName' => null,
])

@php
    $condition = $item->condition_status;
    $badgeStyle = match ($condition) {
        'expired' => 'bg-[#F7E6E4] text-[#A6443A] border-[#A6443A]/20',
        'expiring_soon' => 'bg-[#F8EFE0] text-[#7D5312] border-[#7D5312]/20',
        default => 'bg-[#E6EFE6] text-[#3A5A40] border-[#3A5A40]/20',
    };
@endphp

<div wire:key="{{ $wireKeyPrefix }}-{{ $item->id }}"
     {{ $attributes->merge(['class' => 'rounded-2xl overflow-hidden border border-[#E5DDD0] bg-[#FCFBF7] shadow-xs hover:shadow-card transition-all flex flex-col justify-between group']) }}>

    {{-- Visual Header Card --}}
    <div class="p-4 relative {{ $item->photo_url ? 'h-36' : 'h-28' }} flex flex-col justify-between overflow-hidden"
         style="background: linear-gradient(145deg, {{ $item->card_color }}E6, {{ $item->card_color }});">
        @if($item->photo_url)
            <img src="{{ $item->photo_url }}"
                 alt="{{ $item->name }}"
                 loading="lazy"
                 decoding="async"
                 onerror="this.style.display='none'"
                 class="absolute inset-0 w-full h-full object-cover opacity-100 group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-[#2C3026]/65 via-transparent to-[#2C3026]/30 pointer-events-none"></div>
        @endif
        <div class="relative z-10 flex items-center justify-between gap-2 min-w-0">
            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-[#FCFBF7]/92 text-[#2C3026] font-mono shrink-0">
                {{ $item->quantity }} {{ $item->unit }}
            </span>
            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border truncate {{ $badgeStyle }}">
                {{ $item->status_label }}
            </span>
        </div>
        <div class="relative z-10 text-xs text-[#FCFBF7]/95 flex items-center justify-between gap-1.5 min-w-0">
            <span class="flex items-center gap-1.5 font-medium truncate min-w-0">
                <svg class="w-3.5 h-3.5 text-[#E8D3B0] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                <span class="truncate">{{ $item->storage }}</span>
            </span>
            <span class="text-xs leading-none truncate shrink-0" @if(! $ownerName) aria-hidden="true" @endif>
                {{ $item->category_icon }}@if($ownerName) {{ $ownerName }}@endif
            </span>
        </div>
    </div>

    {{-- Body Card --}}
    <div class="p-4 flex-1 flex flex-col justify-between bg-[#FCFBF7]">
        <div>
            <h3 class="font-serif font-bold text-base text-[#2C3026] group-hover:text-[#556343] transition-colors">
                {{ $item->name }}
            </h3>
            <div class="flex items-center justify-between gap-2 mt-0.5">
                <p class="text-xs font-medium text-[#5A5952]">{{ $item->category }}</p>
                <span class="text-xs font-mono text-[#5A5952]">Exp: {{ $item->expiry_date->format('d M Y') }}</span>
            </div>

            @if($showPrice && $item->purchase_price > 0)
                <p class="text-xs text-[#7D5312] font-mono mt-1.5">
                    Beli: Rp {{ number_format($item->purchase_price, 0, ',', '.') }}
                    @if($item->purchase_date)
                        ({{ $item->purchase_date->format('d/m/Y') }})
                    @endif
                </p>
            @endif

            @if($item->notes)
                <p class="text-xs text-[#5A5952] italic mt-2 bg-[#F7F3EB] px-2.5 py-1.5 rounded-xl border border-[#EDE5D8] line-clamp-2">
                    "{{ $item->notes }}"
                </p>
            @endif
        </div>

        @if(isset($actions))
            <div class="mt-4 pt-3 border-t border-[#EDE5D8] flex items-center justify-between gap-2 flex-wrap">
                {{ $actions }}
            </div>
        @elseif(isset($footer))
            <div class="mt-4 pt-3 border-t border-[#EDE5D8] flex items-center justify-between gap-2 text-xs">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
