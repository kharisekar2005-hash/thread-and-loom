@props(['src' => null, 'label' => 'Product'])

@php
    $sourcePath = $src ? (parse_url($src, PHP_URL_PATH) ?: $src) : '';
    $isPlaceholder = ! $src || str_ends_with(strtolower($sourcePath), '.svg');
@endphp

<div {{ $attributes->class(['relative h-full w-full overflow-hidden']) }} data-image-frame>
    @if(! $isPlaceholder)
        <img data-main-image src="{{ $src }}" alt="{{ $label }}" class="w-full h-full object-cover">
    @endif

    <div
        data-photo-placeholder
        @class(['absolute inset-0 flex flex-col items-center justify-center bg-sand px-5 py-8 text-center', 'hidden' => ! $isPlaceholder])
        role="img"
        aria-label="Genuine product photo coming soon: {{ $label }}"
    >
        <svg class="mb-4 h-11 w-11 text-muted/70" viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <rect x="7" y="9" width="34" height="30" rx="4" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="18" cy="19" r="3" stroke="currentColor" stroke-width="1.5"/>
            <path d="m10 34 10-9 6 5 5-4 7 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="font-editorial text-lg font-medium text-ink">Product photo coming soon</span>
        <span data-photo-placeholder-label class="mt-1 text-xs leading-relaxed text-muted">{{ $label }}</span>
    </div>
</div>
