@props([
    'size' => 'md',
    'showText' => true,
    'tagline' => true,
    'inverted' => false,
])

@php
    $dimensions = match($size) {
        'sm' => ['box' => 'w-8 h-8', 'icon' => 'w-4 h-4', 'title' => 'text-lg', 'sub' => 'text-[9px]'],
        'lg' => ['box' => 'w-12 h-12', 'icon' => 'w-6 h-6', 'title' => 'text-2xl', 'sub' => 'text-xs'],
        default => ['box' => 'w-10 h-10', 'icon' => 'w-5 h-5', 'title' => 'text-xl', 'sub' => 'text-[10px]'],
    };

    $boxBg = $inverted
        ? 'bg-[#556343] text-[#FCFBF7] border border-[#445035]/20 shadow-xs'
        : 'bg-[#556343] text-[#FCFBF7] border border-[#FCFBF7]/20 shadow-xs';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    {{-- Circular Olive Leaf Emblem --}}
    <div class="{{ $dimensions['box'] }} rounded-full {{ $boxBg }} flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
        <svg class="{{ $dimensions['icon'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22V10" stroke-width="2"/>
            <path d="M12 12C12 6.5 7.5 3.5 3 4c0 6 3.5 9.5 9 8z" fill="currentColor" fill-opacity="0.25"/>
            <path d="M12 9c2.5-3 6.5-4 9-3.5 0 5-2.5 7.5-9 6.5" fill="currentColor" fill-opacity="0.18"/>
        </svg>
    </div>

    @if ($showText)
        <div class="flex flex-col text-left">
            <span class="font-serif {{ $dimensions['title'] }} font-bold tracking-tight {{ $inverted ? 'text-[#2C3026]' : 'text-[#FCFBF7]' }}">
                Segar<span class="{{ $inverted ? 'text-[#556343]' : 'text-[#E8D3B0]' }}">In</span>
            </span>
            @if ($tagline)
                <span class="{{ $dimensions['sub'] }} uppercase tracking-widest {{ $inverted ? 'text-[#6B6A62]' : 'text-[#EFE8DC]/75' }} -mt-0.5">
                    Manajemen Stok Dapur
                </span>
            @endif
        </div>
    @endif
</div>
