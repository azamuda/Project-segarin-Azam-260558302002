@props([
    'id' => 'segarin-modal',
    'title' => '',
    'closeAction' => "\$set('showModal', false)",
    'maxWidth' => 'max-w-lg',
    'headerVariant' => 'olive',
    'mode' => 'livewire',
    'alpineTitleExpression' => null,
])

@php
    $isAlpine = $mode === 'alpine';
    $trimmedCloseAction = trim((string) $closeAction);
    $escapeAction = str_contains($trimmedCloseAction, '(')
        ? $trimmedCloseAction
        : $trimmedCloseAction.'()';

    $headerBg = match ($headerVariant) {
        'deep' => 'bg-[#39442B] text-[#FCFBF7] border-b border-[#FCFBF7]/10',
        'light' => 'border-b border-[#EDE5D8] text-[#2C3026]',
        default => 'bg-[#556343] text-[#FCFBF7] border-b border-[#FCFBF7]/10',
    };

    $closeBtnClass = $headerVariant === 'light'
        ? 'text-[#6B6A62] hover:text-[#2C3026] hover:bg-[#EFE8DC]'
        : 'text-[#FCFBF7]/80 hover:text-[#FCFBF7] hover:bg-[#FCFBF7]/10';
@endphp

@if($isAlpine)
    <div x-show="open"
         @click.self="open = false"
         @keydown.escape.window="if (open) open = false"
         @keydown.tab="
            if (!open) return;
            const focusables = Array.from($el.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type=hidden]), select:not([disabled]), textarea:not([disabled]), [tabindex]')).filter(el => el.offsetParent !== null && el.tabIndex !== -1);
            if (focusables.length === 0) { $event.preventDefault(); return; }
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if ($event.shiftKey && (document.activeElement === first || !$el.contains(document.activeElement))) {
                $event.preventDefault();
                last.focus();
            } else if (!$event.shiftKey && (document.activeElement === last || !$el.contains(document.activeElement))) {
                $event.preventDefault();
                first.focus();
            }
         "
         role="dialog"
         aria-modal="true"
         aria-labelledby="{{ $id }}-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#39442B]/60 backdrop-blur-xs"
         style="display: none;">
        <div class="w-full {{ $maxWidth }} bg-[#FCFBF7] rounded-3xl border border-[#E5DDD0] shadow-raised overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 {{ $headerBg }} flex items-center justify-between shrink-0">
                @if($alpineTitleExpression)
                    <h3 id="{{ $id }}-title" class="font-serif font-bold text-lg" x-text="{{ $alpineTitleExpression }}"></h3>
                @else
                    <h3 id="{{ $id }}-title" class="font-serif font-bold text-lg">{{ $title }}</h3>
                @endif
                <button type="button"
                        @click="open = false"
                        aria-label="Tutup modal"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center -mr-2 rounded-full {{ $closeBtnClass }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="overflow-y-auto flex-1">
                {{ $slot }}
            </div>
        </div>
    </div>
@else
    <div wire:click.self="{{ $closeAction }}"
         @keydown.escape.window="$wire.{{ $escapeAction }}"
         @keydown.tab="
            const focusables = Array.from($el.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type=hidden]), select:not([disabled]), textarea:not([disabled]), [tabindex]')).filter(el => el.offsetParent !== null && el.tabIndex !== -1);
            if (focusables.length === 0) { $event.preventDefault(); return; }
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if ($event.shiftKey && (document.activeElement === first || !$el.contains(document.activeElement))) {
                $event.preventDefault();
                last.focus();
            } else if (!$event.shiftKey && (document.activeElement === last || !$el.contains(document.activeElement))) {
                $event.preventDefault();
                first.focus();
            }
         "
         x-data
         x-init="$nextTick(() => { const el = $el.querySelector('input:not([type=hidden]), select, textarea, button'); if (el) el.focus(); })"
         role="dialog"
         aria-modal="true"
         aria-labelledby="{{ $id }}-title"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#39442B]/60 backdrop-blur-xs">
        <div class="w-full {{ $maxWidth }} bg-[#FCFBF7] rounded-3xl border border-[#E5DDD0] shadow-raised overflow-hidden animate-in fade-in zoom-in-95 duration-150 max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 {{ $headerBg }} flex items-center justify-between shrink-0">
                <h3 id="{{ $id }}-title" class="font-serif font-bold text-lg">
                    {{ $title }}
                </h3>
                <button type="button"
                        wire:click="{{ $closeAction }}"
                        aria-label="Tutup modal"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center -mr-2 rounded-full {{ $closeBtnClass }} transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="overflow-y-auto flex-1">
                {{ $slot }}
            </div>
        </div>
    </div>
@endif
