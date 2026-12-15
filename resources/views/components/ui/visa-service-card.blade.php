@props(['service', 'locale' => app()->getLocale()])

@php
    $detailUrl = route('visa.show', ['locale' => $locale, 'visaService' => $service->slug]);
    $processing = match (true) {
        $service->processing_days_min && $service->processing_days_max => __('visa.card.processing_range', ['min' => $service->processing_days_min, 'max' => $service->processing_days_max]),
        (bool) $service->processing_days_min => __('visa.card.processing_from', ['days' => $service->processing_days_min]),
        (bool) $service->processing_days_max => __('visa.card.processing_until', ['days' => $service->processing_days_max]),
        default => __('visa.not_available'),
    };
@endphp

<article {{ $attributes->class('group flex h-full min-w-0 flex-col justify-between rounded-xl border border-ota-border bg-ota-surface p-5 shadow-2xs transition-shadow duration-200 hover:shadow-md') }}>
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-md bg-travel-aqua-tint px-2.5 py-1 text-xs font-bold text-travel-secondary">
                @if($service->country->flag_url)
                    <img src="{{ $service->country->flag_url }}" alt="" width="20" height="14" class="h-3.5 w-5 rounded-xs object-cover" aria-hidden="true">
                @else
                    <x-tabler-e-passport class="size-3.5" aria-hidden="true" />
                @endif
                <span>{{ $service->country->name }}</span>
            </span>

            <span class="inline-flex items-center gap-1 text-xs font-semibold text-ota-muted">
                <x-tabler-clock class="size-3.5 shrink-0" aria-hidden="true" />
                <span>{{ $processing }}</span>
            </span>
        </div>

        <h3 class="mt-3 line-clamp-2 text-base font-extrabold leading-snug text-ota-ink">
            <a href="{{ $detailUrl }}" class="transition-colors hover:text-travel-secondary focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-secondary">
                {{ $service->name }}
            </a>
        </h3>

        <div class="mt-3 flex flex-wrap gap-1.5">
            <span class="rounded-md bg-ota-canvas px-2.5 py-1 text-[11px] font-semibold text-ota-body">
                {{ $service->visa_type }}
            </span>
        </div>
    </div>

    <div class="mt-5 flex items-center justify-between gap-3 border-t border-ota-border pt-4">
        <div>
            <p class="text-[11px] text-ota-muted">{{ __('visa.card.price') }}</p>
            <p class="tabular-nums text-sm font-extrabold text-ota-ink">{{ $service->formatted_price ?? __('visa.price_on_request') }}</p>
        </div>

        <a
            href="{{ $detailUrl }}"
            class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-travel-secondary px-3.5 py-2 text-xs font-bold text-white transition-opacity hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-secondary"
        >
            <span>{{ __('visa.card.details') }}</span>
            <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
        </a>
    </div>
</article>
