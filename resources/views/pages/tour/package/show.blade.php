@php
    $locale = app()->getLocale();
    $cover = $package->getFirstMedia(\App\Models\TourPackage::MEDIA_COLLECTION_COVER);
    $galleryImages = collect();

    if ($cover) {
        $galleryImages->push(['src' => $cover->getUrl(), 'alt' => $package->name, 'caption' => $package->name]);
    }

    foreach ($package->getMedia(\App\Models\TourPackage::MEDIA_COLLECTION_GALLERY) as $media) {
        $caption = $package->localizedMediaCaption($media);
        $galleryImages->push(['src' => $media->getUrl(), 'alt' => $caption ?: $package->name, 'caption' => $caption]);
    }

    $includedItems = $package->includes->where('type', 'include');
    $excludedItems = $package->includes->where('type', 'exclude');
    $notes = $package->includes->where('type', 'note');
    $startingPrice = $package->startingPriceTier();
    $allPrices = $package->tiers->flatMap(fn ($tier) => $tier->priceTiers);
    $priceCurrencies = $allPrices->pluck('currency')->unique();
    $tourUrl = route('tour.show', [
        'locale' => $locale,
        'tour' => $tour->localizedSlug($locale),
    ]);
    $packageUrl = route('tour.package.show', [
        'locale' => $locale,
        'tour' => $tour->localizedSlug($locale),
        'package' => $package->localizedSlug($locale),
    ]);
    $seoDescription = \Illuminate\Support\Str::limit(strip_tags((string) ($tour->short_description ?: $tour->description)), 155);
    $productSchema = [
        '@type' => 'Product',
        'name' => $package->name,
        'description' => $seoDescription,
        'url' => $packageUrl,
        'brand' => ['@type' => 'Brand', 'name' => config('app.name')],
    ];

    if ($galleryImages->isNotEmpty()) {
        $productSchema['image'] = $galleryImages->pluck('src')->all();
    }

    if ($allPrices->isNotEmpty() && $priceCurrencies->count() === 1) {
        $productSchema['offers'] = [
            '@type' => 'AggregateOffer',
            'lowPrice' => (float) $allPrices->min('price'),
            'highPrice' => (float) $allPrices->max('price'),
            'priceCurrency' => $priceCurrencies->first(),
            'offerCount' => $allPrices->count(),
            'availability' => 'https://schema.org/InStock',
        ];
    }

    $schemaJson = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [$productSchema],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts::app :title="$package->name.' | '.$tour->name" :meta-description="$seoDescription" :og-image="$package->cover_url" :schema-json="$schemaJson" :show-floating-whatsapp="false" :$canonicalUrl :$alternateUrls breadcrumb-name="tour.package.show" :breadcrumb-parameters="[$locale, $tour, $package]">
    <article class="bg-ota-canvas">
        <header class="border-b border-ota-border bg-ota-surface">
            <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
                <x-ui.breadcrumbs name="tour.package.show" :parameters="[$locale, $tour, $package]" />
            </div>
        </header>

        <div class="bg-ota-surface">
            @if($galleryImages->isNotEmpty())
                <section class="mx-auto max-w-7xl px-4 py-4 sm:px-6 sm:py-5 lg:px-8" aria-label="{{ __('frontend.tour.gallery') }}">
                    <x-ui.lightbox-gallery :images="$galleryImages" :alt="$package->name" :label="__('frontend.tour.gallery')" />
                </section>
            @else
                <section class="mx-auto max-w-7xl px-4 py-4 sm:px-6 sm:py-5 lg:px-8" aria-label="{{ __('frontend.tour.gallery') }}">
                    <img src="{{ $package->cover_url }}" alt="{{ $package->name }}" width="1200" height="675" class="aspect-[16/10] w-full rounded-xl object-cover md:aspect-video">
                </section>
            @endif
        </div>

        <div class="sticky top-16 z-20 border-y border-ota-border bg-ota-surface/95 backdrop-blur-xs sm:top-[72px]">
            <nav class="mx-auto flex max-w-7xl gap-1.5 overflow-x-auto px-4 py-2.5 text-xs font-bold text-ota-body [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:px-6 sm:text-sm lg:px-8" aria-label="Package sections">
                <a href="#overview" class="min-w-max rounded-lg px-3 py-1.5 transition-colors hover:bg-ota-canvas hover:text-travel-primary">{{ __('frontend.tour.overview') }}</a>
                <a href="#itinerary" class="min-w-max rounded-lg px-3 py-1.5 transition-colors hover:bg-ota-canvas hover:text-travel-primary">{{ __('frontend.tour.itinerary') }}</a>
                @if($package->vehicles->isNotEmpty())
                    <a href="#vehicles" class="min-w-max rounded-lg px-3 py-1.5 transition-colors hover:bg-ota-canvas hover:text-travel-primary">{{ __('frontend.tour.package.vehicles_nav') }}</a>
                @endif
                <a href="#includes" class="min-w-max rounded-lg px-3 py-1.5 transition-colors hover:bg-ota-canvas hover:text-travel-primary">{{ __('frontend.tour.whats_included') }}</a>
                <a href="#pricing" class="min-w-max rounded-lg px-3 py-1.5 transition-colors hover:bg-ota-canvas hover:text-travel-primary">{{ __('frontend.tour.package.pricing_nav') }}</a>
            </nav>
        </div>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 pb-24 pt-8 sm:px-6 sm:pt-10 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-10 lg:px-8 lg:pb-12">
            <div class="min-w-0 space-y-10">
                <section id="overview" class="scroll-mt-36 rounded-xl border border-ota-border bg-ota-surface p-6 sm:p-7">
                    <a href="{{ $tourUrl }}" class="inline-flex items-center gap-1.5 rounded-md bg-travel-tint px-2.5 py-1 text-xs font-bold text-travel-primary transition-colors hover:bg-travel-primary hover:text-white">
                        <span>{{ $tour->name }}</span>
                    </a>
                    <h1 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ota-ink sm:text-4xl lg:leading-[1.12]">{{ $package->name }}</h1>
                    @if($tour->short_description)
                        <p class="mt-3 max-w-3xl text-sm leading-7 text-ota-body sm:text-base">{{ $tour->short_description }}</p>
                    @endif

                    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        <div class="rounded-xl border border-ota-border bg-ota-canvas p-4">
                            <x-tabler-clock class="size-5 text-travel-primary" aria-hidden="true" />
                            <p class="mt-2.5 text-xs font-medium text-ota-muted">{{ __('frontend.tour.duration') }}</p>
                            <p class="mt-0.5 text-sm font-extrabold text-ota-ink">{{ $package->duration_label }}</p>
                        </div>
                        <div class="rounded-xl border border-ota-border bg-ota-canvas p-4">
                            <x-tabler-stack-2 class="size-5 text-travel-primary" aria-hidden="true" />
                            <p class="mt-2.5 text-xs font-medium text-ota-muted">{{ __('frontend.tour.package.tier') }}</p>
                            <p class="mt-0.5 text-sm font-extrabold text-ota-ink">{{ trans_choice('frontend.tour.package.tier_count', $package->tiers->count(), ['count' => $package->tiers->count()]) }}</p>
                        </div>
                        <div class="col-span-2 rounded-xl border border-ota-border bg-ota-canvas p-4 sm:col-span-1">
                            <x-tabler-map class="size-5 text-travel-primary" aria-hidden="true" />
                            <p class="mt-2.5 text-xs font-medium text-ota-muted">{{ __('frontend.tour.package.itinerary_days') }}</p>
                            <p class="mt-0.5 text-sm font-extrabold text-ota-ink">{{ trans_choice('frontend.tour.package.day_count', $package->itineraries->count(), ['count' => $package->itineraries->count()]) }}</p>
                        </div>
                    </div>
                </section>

                <section id="itinerary" class="scroll-mt-36" x-data="{ activeDay: {{ $package->itineraries->first()?->day_number ?? 'null' }} }">
                    <h2 class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('frontend.tour.itinerary') }}</h2>
                    @if($package->itineraries->isNotEmpty())
                        <div class="mt-4 divide-y divide-ota-border overflow-hidden rounded-xl border border-ota-border bg-ota-surface">
                            @foreach($package->itineraries as $itinerary)
                                <div class="px-5 py-4 sm:px-6">
                                    <button
                                        type="button"
                                        class="flex w-full items-start justify-between gap-4 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                                        @click="activeDay = activeDay === {{ $itinerary->day_number }} ? null : {{ $itinerary->day_number }}"
                                        :aria-expanded="activeDay === {{ $itinerary->day_number }}"
                                    >
                                        <div>
                                            <span class="inline-block rounded-md bg-travel-tint px-2 py-0.5 text-xs font-bold text-travel-primary">{{ __('frontend.tour.day') }} {{ $itinerary->day_number }}</span>
                                            <span class="mt-1.5 block text-base font-extrabold text-ota-ink sm:text-lg">{{ $itinerary->title }}</span>
                                        </div>
                                        <x-tabler-chevron-down class="mt-1 size-5 shrink-0 text-ota-muted transition-transform duration-200" x-bind:class="{ 'rotate-180': activeDay === {{ $itinerary->day_number }} }" aria-hidden="true" />
                                    </button>
                                    <div x-show="activeDay === {{ $itinerary->day_number }}" x-collapse class="pt-3.5">
                                        @if(filled($itinerary->description))
                                            <div class="text-sm leading-7 text-ota-body">{!! $itinerary->description !!}</div>
                                        @endif

                                        @if($itinerary->destinations->isNotEmpty())
                                            <div class="mt-4 grid max-w-3xl grid-cols-2 gap-3 sm:grid-cols-4">
                                                @foreach($itinerary->destinations as $destination)
                                                    <x-ui.destination-highlight-card :$destination data-destination-card />
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-3 text-sm text-ota-muted">{{ __('frontend.tour.package.itinerary_empty') }}</p>
                    @endif
                </section>

                @if($package->vehicles->isNotEmpty())
                    <section id="vehicles" class="scroll-mt-36">
                        <h2 class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('frontend.tour.package.vehicles_title') }}</h2>
                        <p class="mt-1.5 text-sm text-ota-body">{{ __('frontend.tour.package.vehicles_description') }}</p>
                        <div class="mt-4 grid gap-4 {{ $package->vehicles->count() === 1 ? 'max-w-xl grid-cols-1' : 'sm:grid-cols-2' }}">
                            @foreach($package->vehicles as $vehicle)
                                <a href="{{ route('transport.show', ['locale' => $locale, 'vehicle' => $vehicle->slug]) }}"
                                   class="group flex items-center gap-4 rounded-xl border border-ota-border bg-ota-surface p-3.5 transition-all hover:border-travel-primary/40 hover:shadow-sm">
                                    <img src="{{ $vehicle->thumbnail_url }}" alt="{{ $vehicle->name }}" class="h-16 w-20 shrink-0 rounded-lg object-cover">
                                    <div class="min-w-0 flex-1">
                                        <h3 class="truncate text-sm font-extrabold text-ota-ink transition-colors group-hover:text-travel-primary">{{ $vehicle->name }}</h3>
                                        <p class="mt-0.5 text-xs text-ota-muted">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
                                        <div class="mt-1.5 flex items-center gap-3 text-[11px] font-semibold text-ota-body">
                                            <span class="flex items-center gap-1">
                                                <x-tabler-users class="size-3.5 text-travel-primary" aria-hidden="true" />
                                                <span>{{ $vehicle->capacity_pax }} Pax</span>
                                            </span>
                                            @if($vehicle->transmission)
                                                <span>· {{ ucfirst($vehicle->transmission) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section id="includes" class="scroll-mt-36">
                    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,0.85fr)]">
                        <div>
                            <h2 class="text-lg font-extrabold tracking-tight text-ota-ink sm:text-xl">{{ __('frontend.tour.whats_included') }}</h2>
                            <ul class="mt-3.5 grid gap-2.5 rounded-xl border border-ota-border bg-ota-surface p-5 {{ $includedItems->count() >= 5 ? 'sm:grid-cols-2 sm:gap-x-5' : '' }}">
                                @forelse($includedItems as $item)
                                    <li class="flex items-start gap-2.5 text-sm text-ota-body">
                                        <x-tabler-check class="mt-0.5 size-4.5 shrink-0 text-travel-secondary" aria-hidden="true" />
                                        <span>{{ $item->item }}</span>
                                    </li>
                                @empty
                                    <li class="text-sm text-ota-muted">{{ __('frontend.tour.no_items') }}</li>
                                @endforelse
                            </ul>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold tracking-tight text-ota-ink sm:text-xl">{{ __('frontend.tour.whats_excluded') }}</h2>
                            <ul class="mt-3.5 space-y-2.5 rounded-xl border border-ota-border bg-ota-surface p-5">
                                @forelse($excludedItems as $item)
                                    <li class="flex items-start gap-2.5 text-sm text-ota-body">
                                        <x-tabler-x class="mt-0.5 size-4.5 shrink-0 text-red-500" aria-hidden="true" />
                                        <span>{{ $item->item }}</span>
                                    </li>
                                @empty
                                    <li class="text-sm text-ota-muted">{{ __('frontend.tour.no_items') }}</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    @if($notes->isNotEmpty())
                        <div class="mt-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
                            <x-tabler-info-circle class="mt-0.5 size-4.5 shrink-0 text-amber-700" aria-hidden="true" />
                            <div class="space-y-1">
                                @foreach($notes as $note)<p>{{ $note->item }}</p>@endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <section id="pricing" class="scroll-mt-36" x-data="{ activeTier: {{ $package->tiers->first()?->id ?? 'null' }} }">
                    <h2 class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('frontend.tour.package.pricing_title') }}</h2>
                    <p class="mt-1.5 max-w-2xl text-sm leading-6 text-ota-body">{{ __('frontend.tour.package.pricing_description') }}</p>

                    @if($package->tiers->isNotEmpty())
                        @if($package->tiers->count() > 1)
                            <div class="mt-5 flex flex-wrap gap-2" role="tablist" aria-label="{{ __('frontend.tour.package.tier') }}">
                                @foreach($package->tiers as $tier)
                                    <button
                                        type="button"
                                        role="tab"
                                        @click="activeTier = {{ $tier->id }}"
                                        :aria-selected="(activeTier === {{ $tier->id }}).toString()"
                                        :class="activeTier === {{ $tier->id }}
                                            ? 'border-travel-primary bg-travel-primary text-white shadow-2xs'
                                            : 'border-ota-border bg-ota-surface text-ota-body hover:border-travel-primary/40 hover:text-ota-ink'"
                                        class="inline-flex items-center gap-2 rounded-lg border px-3.5 py-2 text-xs font-bold transition-colors sm:text-sm"
                                    >
                                        <span>{{ $tier->name }}</span>
                                        @if($tier->hotel_stars)
                                            <span class="opacity-80">· ★{{ $tier->hotel_stars }}</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-4">
                            @foreach($package->tiers as $tier)
                                <div
                                    x-show="activeTier === {{ $tier->id }}"
                                    @if(!$loop->first) x-cloak @endif
                                    class="overflow-hidden rounded-xl border border-ota-border bg-ota-surface p-5 sm:p-6"
                                >
                                    <div class="flex items-center justify-between gap-3 border-b border-ota-border pb-3.5">
                                        <h3 class="text-base font-extrabold text-ota-ink sm:text-lg">{{ $tier->name }}</h3>
                                        @if($tier->hotel_stars)
                                            <span class="rounded-md bg-ota-canvas px-2.5 py-1 text-xs font-semibold text-ota-body">{{ trans_choice('frontend.tour.package.hotel_stars', $tier->hotel_stars, ['count' => $tier->hotel_stars]) }}</span>
                                        @endif
                                    </div>
                                    <ul class="mt-3.5 divide-y divide-ota-border text-sm text-ota-body">
                                        @foreach($tier->priceTiers as $priceTier)
                                            <li class="flex items-center justify-between gap-4 py-2.5 first:pt-0 last:pb-0">
                                                <span>{{ $priceTier->max_pax
                                                    ? __('frontend.tour.package.pax_range', ['min' => $priceTier->min_pax, 'max' => $priceTier->max_pax])
                                                    : __('frontend.tour.package.pax_from', ['min' => $priceTier->min_pax]) }}</span>
                                                <strong class="tabular-nums font-extrabold text-travel-primary">{{ $priceTier->formatted_price }}</strong>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-sm text-ota-muted">{{ __('frontend.tour.package.pricing_empty') }}</p>
                    @endif
                </section>
            </div>

            <aside id="calculator" class="scroll-mt-32">
                <livewire:tour-package-calculator :$package />
            </aside>
        </div>

        <div class="fixed inset-x-0 bottom-0 z-30 border-t border-ota-border bg-ota-surface/95 px-4 py-3 shadow-lg backdrop-blur-xs lg:hidden">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-3">
                <div class="min-w-0">
                    @if($startingPrice)
                        <p class="text-[11px] font-medium text-ota-muted">{{ __('frontend.tour.show.card.starting_price') }}</p>
                        <p class="tabular-nums truncate text-base font-extrabold text-travel-primary">{{ $startingPrice->formatted_price }}</p>
                    @else
                        <p class="truncate text-xs font-bold text-ota-ink">{{ $package->duration_label }}</p>
                    @endif
                </div>
                <a
                    href="#calculator"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-travel-primary px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-travel-primary-hover"
                >
                    <span>{{ __('frontend.tour.package.mobile_cta') }}</span>
                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                </a>
            </div>
        </div>
    </article>
</x-layouts::app>
