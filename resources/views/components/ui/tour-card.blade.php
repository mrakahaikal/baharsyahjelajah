@props([
    'tour',
    'locale' => app()->getLocale(),
    'imageHeight' => 'h-52',
])

@php
    $previewPackage = $tour->packages->first();
    $startingPrice = $tour->packages
        ->map(fn ($package) => $package->startingPriceTier())
        ->filter()
        ->sortBy(fn ($priceTier) => (float) $priceTier->price)
        ->first();
    $durations = $tour->packages
        ->map(fn ($package) => $package->duration_label)
        ->unique()
        ->values();
    $tourSlug = $tour->localizedSlug($locale);
    $detailUrl = route('tour.show', ['locale' => $locale, 'tour' => $tourSlug]);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-ota-border bg-ota-surface transition-shadow duration-200 hover:shadow-md">
    <a href="{{ $detailUrl }}" class="relative block {{ $imageHeight }} overflow-hidden bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary">
        @if($previewPackage?->cover_url)
            <img src="{{ $previewPackage->cover_url }}" alt="{{ $tour->name }}" width="640" height="448" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="grid h-full place-items-center text-ota-muted/40">
                <x-tabler-map class="size-9" aria-hidden="true" />
            </div>
        @endif

        @if($tour->is_featured)
            <span class="absolute left-3 top-3 rounded-md bg-travel-primary px-2.5 py-1 text-[11px] font-bold text-white">
                {{ __('frontend.tour.featured') }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="rounded-md bg-travel-tint px-2 py-0.5 text-[11px] font-semibold text-travel-primary">
                {{ $tour->category?->name ?? $tour->tour_type->getLabel() }}
            </span>
            @if($durations->isNotEmpty())
                <span class="rounded-md bg-ota-canvas px-2 py-0.5 text-[11px] font-semibold text-ota-body">
                    {{ $durations->first() }}
                </span>
            @endif
        </div>

        <h3 class="mt-2.5 line-clamp-2 text-base font-extrabold leading-snug text-ota-ink transition-colors group-hover:text-travel-primary">
            <a href="{{ $detailUrl }}" class="focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                {{ $tour->name }}
            </a>
        </h3>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-ota-border pt-4">
            @if($startingPrice)
                <span class="text-xs font-medium text-ota-muted">
                    {{ $tour->packages_count ?? $tour->packages->count() }} {{ $locale === 'en' ? 'options' : ($locale === 'ms' ? 'pilihan' : 'pilihan') }}
                </span>
                <div class="text-right">
                    <span class="block text-[11px] text-ota-muted">{{ __('frontend.featured_tour.labels.start_from') }}</span>
                    <p class="tabular-nums text-lg font-extrabold text-travel-primary">{{ $startingPrice->formatted_price }}</p>
                </div>
            @else
                <span class="text-xs font-medium text-ota-muted">
                    {{ $tour->packages_count ?? $tour->packages->count() }} {{ $locale === 'en' ? 'package options' : ($locale === 'ms' ? 'pilihan pakej' : 'pilihan paket') }}
                </span>
                <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1 text-xs font-bold text-travel-primary hover:text-travel-primary-hover">
                    <span>{{ __('frontend.tour_card.view_packages') }}</span>
                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                </a>
            @endif
        </div>
    </div>
</article>
