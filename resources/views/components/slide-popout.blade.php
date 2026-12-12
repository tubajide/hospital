@props([
    'id',
    'title',
    'subtitle' => null,
    'badge' => null,
    'size' => 'max-w-lg',
])

<div id="{{ $id }}" data-popout class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    {{-- Backdrop --}}
    <div data-popout-backdrop
         data-close-popout="{{ $id }}"
         class="fixed inset-0 bg-zinc-950/45 backdrop-blur-[1px] opacity-0 transition-opacity duration-200">
    </div>

    {{-- Right Slide-Over Panel --}}
    <div class="fixed inset-y-0 right-0 flex max-w-full pl-8 sm:pl-12 pointer-events-none">
        <div data-popout-panel
             class="pointer-events-auto w-screen {{ $size }} bg-white shadow-2xl border-l border-stone-200 flex flex-col transform translate-x-full transition-transform duration-250 ease-out">

            {{-- Header --}}
            <div class="px-5 sm:px-6 py-4 border-b border-stone-200 bg-[#FAF9F6] flex items-start justify-between gap-4 shrink-0">
                <div class="min-w-0">
                    @if($badge)
                        <div class="mb-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider bg-teal-900/10 text-teal-900 tabular-nums-mono">
                                {{ $badge }}
                            </span>
                        </div>
                    @endif
                    <h2 id="{{ $id }}-title" class="text-[16px] font-semibold text-zinc-900 leading-snug">
                        {{ $title }}
                    </h2>
                    @if($subtitle)
                        <p class="text-xs text-stone-500 mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>
                <button type="button"
                        data-close-popout="{{ $id }}"
                        class="w-8 h-8 rounded-md text-stone-400 hover:text-zinc-900 hover:bg-stone-200/70 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                        aria-label="Close panel">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            {{-- Scrollable Body --}}
            <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-5">
                {{ $slot }}
            </div>

            {{-- Optional Footer --}}
            @isset($footer)
                <div class="px-5 sm:px-6 py-3.5 border-t border-stone-200 bg-[#FAF9F6] flex items-center justify-end gap-2.5 shrink-0">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
