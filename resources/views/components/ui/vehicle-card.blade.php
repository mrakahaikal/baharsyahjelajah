@props(['vehicle', 'locale' => app()->getLocale(), 'compact' => false, 'area' => null])

@php
    $slug = $vehicle->getTranslation('slug', $locale, false) ?: $vehicle->getTranslation('slug', 'id', false) ?: $vehicle->getKey();
    $areaSlug = $area?->slug;
    $rate = $vehicle->relationLoaded('rentalRates') ? $vehicle->rentalRates->first() : null;
    $showUrl = route('transport.show', array_filter(['locale' => $locale, 'vehicle' => $slug, 'area' => $areaSlug]));
    $price = $area ? $rate?->formatted_price : $vehicle->formatted_starting_price;
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-xl border border-ota-border bg-ota-surface transition-shadow duration-200 hover:shadow-md']) }}>
    <a href="{{ $showUrl }}" class="relative block overflow-hidden bg-ota-canvas focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary" aria-label="{{ __('transport.card.details') }}: {{ $vehicle->name }}">
        <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->name }}" width="720" height="450" loading="lazy" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
        @if($vehicle->is_featured)
            <span class="absolute left-3 top-3 rounded-md bg-travel-primary px-2.5 py-1 text-[11px] font-bold text-white">
                {{ __('transport.card.featured') }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <span class="w-fit rounded-md bg-travel-tint px-2 py-0.5 text-[11px] font-semibold text-travel-primary">
            {{ $vehicle->category ? __('transport.category.'.$vehicle->category->value) : __('transport.index.all_categories') }}@if($area) · {{ $area->name }}@endif
        </span>

        <h3 class="mt-2.5 line-clamp-1 text-base font-extrabold text-ota-ink transition-colors group-hover:text-travel-primary">
            <a href="{{ $showUrl }}" class="focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                {{ $vehicle->name }}
            </a>
        </h3>

        <div class="mt-3 grid grid-cols-2 gap-2 rounded-lg bg-ota-canvas p-2.5 text-xs font-semibold text-ota-body">
            <span class="inline-flex items-center gap-1.5 truncate">
                <x-tabler-users class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                <span class="truncate">{{ $vehicle->capacity_display }}</span>
            </span>
            <span class="inline-flex items-center gap-1.5 truncate">
                <x-tabler-clock class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                <span class="truncate">{{ $area ? trans_choice('transport.index.minimum_days', $area->minimum_rental_days, ['count' => $area->minimum_rental_days]) : trans_choice('transport.card.available_areas', $vehicle->available_area_count ?? 0, ['count' => $vehicle->available_area_count ?? 0]) }}</span>
            </span>
        </div>

        <div class="mt-auto flex items-center justify-between gap-3 border-t border-ota-border pt-4">
            <div class="min-w-0">
                <p class="text-[11px] text-ota-muted">{{ $area ? __('transport.card.daily') : __('transport.card.starting_price') }}</p>
                <p class="tabular-nums truncate text-base font-extrabold text-travel-primary">{{ $price ?? __('transport.booking.on_request') }}</p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <a
                    href="{{ $showUrl }}"
                    class="inline-flex items-center justify-center rounded-lg border border-ota-border bg-ota-surface px-3.5 py-2 text-xs font-bold text-ota-ink transition-colors hover:border-travel-primary hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                >
                    {{ __('transport.card.details') }}
                </a>
                @unless($compact)
                    <a
                        href="{{ route('transport.booking', array_filter(['locale' => $locale, 'vehicle' => $slug, 'area' => $areaSlug])) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-travel-primary px-3.5 py-2 text-xs font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                    >
                        {{ __('transport.card.book') }}
                    </a>
                @endunless
            </div>
        </div>
    </div>
</article>
