@props(['package', 'tour', 'locale' => app()->getLocale()])

@php
    $startingPrice = $package->startingPriceTier();
    $includedItems = $package->includes->where('type', 'include')->values();
    $visibleIncludedItems = $includedItems->take(3);
    $remainingIncludedCount = $includedItems->count() - $visibleIncludedItems->count();
    $maximumHotelStars = $package->tiers->max('hotel_stars');
    $packageUrl = route('tour.package.show', [
        'locale' => $locale,
        'tour' => $tour->localizedSlug($locale),
        'package' => $package->localizedSlug($locale),
    ]);
@endphp

<article {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-ota-border bg-ota-surface transition-shadow duration-200 hover:shadow-md']) }}>
    <div class="grid md:grid-cols-[17rem_minmax(0,1fr)]">
        <a href="{{ $packageUrl }}" class="group relative block aspect-[16/10] overflow-hidden bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary md:aspect-auto md:min-h-64" aria-label="{{ __('frontend.tour.show.card.view_details') }}: {{ $package->name }}">
            <img src="{{ $package->cover_url }}" alt="{{ $package->name }}" width="680" height="680" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
            <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-md bg-white/95 px-2.5 py-1 text-xs font-bold text-ota-ink shadow-xs">
                <x-tabler-clock class="size-3.5 text-travel-primary" aria-hidden="true" />
                <span>{{ $package->duration_label }}</span>
            </span>
        </a>

        <div class="grid min-w-0 xl:grid-cols-[minmax(0,1fr)_14rem]">
            <div class="min-w-0 p-5 sm:p-6">
                <h3 class="text-lg font-extrabold leading-snug text-ota-ink sm:text-xl">
                    <a href="{{ $packageUrl }}" class="rounded-sm transition-colors hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                        {{ $package->name }}
                    </a>
                </h3>

                <div class="mt-4 grid gap-2.5 rounded-lg bg-ota-canvas p-3 text-xs font-semibold text-ota-body sm:grid-cols-2">
                    <div class="flex items-center gap-2">
                        <x-tabler-calendar-event class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                        <span>{{ trans_choice('frontend.tour.show.card.itinerary_count', $package->itineraries->count(), ['count' => $package->itineraries->count()]) }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-tabler-stack-2 class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                        <span>{{ trans_choice('frontend.tour.show.card.tier_count', $package->tiers->count(), ['count' => $package->tiers->count()]) }}</span>
                    </div>
                    @if($maximumHotelStars)
                        <div class="flex items-center gap-2 sm:col-span-2">
                            <x-tabler-bed class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                            <span>{{ __('frontend.tour.show.card.accommodation', ['stars' => $maximumHotelStars]) }}</span>
                        </div>
                    @endif
                </div>

                @if($visibleIncludedItems->isNotEmpty())
                    <div class="mt-4 border-t border-ota-border pt-4">
                        <p class="text-xs font-bold text-ota-muted">{{ __('frontend.tour.show.card.included') }}</p>
                        <ul class="mt-2.5 grid gap-1.5 text-xs font-medium text-ota-body sm:grid-cols-2 sm:text-sm">
                            @foreach($visibleIncludedItems as $item)
                                <li class="flex min-w-0 items-start gap-2">
                                    <x-tabler-circle-check class="mt-0.5 size-4 shrink-0 text-travel-secondary" aria-hidden="true" />
                                    <span>{{ $item->item }}</span>
                                </li>
                            @endforeach
                            @if($remainingIncludedCount > 0)
                                <li class="text-xs font-bold text-travel-primary sm:col-span-2">
                                    {{ __('frontend.tour.show.card.more_included', ['count' => $remainingIncludedCount]) }}
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            <div class="flex flex-col justify-between gap-4 border-t border-ota-border bg-ota-canvas/60 p-5 sm:p-6 xl:border-l xl:border-t-0 xl:text-right">
                <div>
                    @if($startingPrice)
                        <p class="text-[11px] font-medium text-ota-muted">{{ __('frontend.tour.show.card.starting_price') }}</p>
                        <p class="tabular-nums mt-1 text-2xl font-extrabold text-travel-primary">{{ $startingPrice->formatted_price }}</p>
                        <p class="mt-1 text-xs leading-5 text-ota-muted">{{ __('frontend.tour.show.card.price_note') }}</p>
                    @else
                        <p class="text-sm font-bold leading-6 text-ota-ink">{{ __('frontend.tour.show.card.contact_price') }}</p>
                    @endif
                </div>

                <a
                    href="{{ $packageUrl }}"
                    class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                >
                    <span>{{ __('frontend.tour.show.card.view_details') }}</span>
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                </a>
            </div>
        </div>
    </div>
</article>
