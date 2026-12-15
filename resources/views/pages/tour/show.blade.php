@php
    $locale = app()->getLocale();
    $packageCount = $tour->packages->count();
    $previewPackage = $tour->packages->first();
    $coverUrl = $previewPackage?->cover_url;
    $startingPrice = $tour->packages
        ->map(fn ($package) => $package->startingPriceTier())
        ->filter()
        ->sortBy(fn ($priceTier) => (float) $priceTier->price)
        ->first();
    $minimumDuration = $tour->packages->min('duration_days');
    $maximumDuration = $tour->packages->max('duration_days');
    $durationSummary = $packageCount === 1
        ? $previewPackage?->duration_label
        : ($packageCount > 1
            ? __('frontend.tour.show.facts.duration_range', ['min' => $minimumDuration, 'max' => $maximumDuration])
            : null);
    $tourTypeLabel = __('frontend.tour.catalog_card.types.'.$tour->tour_type->value);
    $descriptionText = trim(strip_tags((string) $tour->description));
    $seoTitle = $tour->name.' | '.config('app.name');
    $seoDescription = \Illuminate\Support\Str::limit($tour->short_description ?: $descriptionText, 155);
    $tourSlug = $tour->localizedSlug($locale);
    $contactUrl = route('contact.index', ['locale' => $locale, 'tour' => $tourSlug]);
    $tourUrl = route('tour.show', ['locale' => $locale, 'tour' => $tourSlug]);
    $schemaJson = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'TouristTrip',
                '@id' => $tourUrl.'#trip',
                'name' => $tour->name,
                'description' => $seoDescription,
                'url' => $tourUrl,
                'image' => $coverUrl,
                'provider' => [
                    '@type' => 'TravelAgency',
                    'name' => config('app.name'),
                ],
                'itinerary' => $destinationHighlights->map(fn ($dest): array => [
                    '@type' => 'TouristDestination',
                    'name' => $dest->name,
                ])->all(),
            ],
            [
                '@type' => 'CollectionPage',
                '@id' => $tourUrl.'#webpage',
                'name' => $tour->name,
                'description' => $seoDescription,
                'url' => $tourUrl,
                'image' => $coverUrl,
                'numberOfItems' => $packageCount,
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts::app :title="$seoTitle" :meta-description="$seoDescription" :og-image="$coverUrl" :schema-json="$schemaJson" :$canonicalUrl :$alternateUrls :show-floating-whatsapp="false" breadcrumb-name="tour.show" :breadcrumb-parameters="[$locale, $tour]">
    <article class="bg-ota-surface">
        <header class="relative isolate min-h-[380px] overflow-hidden bg-ota-ink text-white sm:min-h-[420px]">
            @if($coverUrl)
                <img src="{{ $coverUrl }}" alt="{{ $tour->name }}" class="absolute inset-0 -z-20 h-full w-full object-cover" width="1800" height="1000">
            @endif
            <div class="absolute inset-0 -z-10 bg-linear-to-r from-ota-ink/90 via-ota-ink/65 to-ota-ink/25"></div>

            <div class="mx-auto flex min-h-[380px] max-w-7xl flex-col px-4 pb-10 pt-5 sm:min-h-[420px] sm:px-6 sm:pb-12 lg:px-8">
                <x-ui.breadcrumbs name="tour.show" :parameters="[$locale, $tour]" variant="dark" />

                <div class="mt-auto max-w-4xl pt-12">
                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                        @if($tour->category)
                            <span class="rounded-md bg-white/15 px-2.5 py-1 backdrop-blur-xs">{{ $tour->category->name }}</span>
                        @endif
                        <span class="rounded-md bg-white/15 px-2.5 py-1 backdrop-blur-xs">{{ $tourTypeLabel }}</span>
                        @foreach($tour->countries as $country)
                            <a href="{{ route('country.show', ['locale' => $locale, 'country' => $country]) }}"
                               class="inline-flex items-center gap-1.5 rounded-md bg-travel-primary/85 px-2.5 py-1 text-white transition-colors hover:bg-travel-primary">
                                @if($country->flag_url)
                                    <img src="{{ $country->flag_url }}" alt="" class="h-3.5 w-5 rounded-xs object-cover">
                                @endif
                                <span>{{ $country->name }}</span>
                            </a>
                        @endforeach
                    </div>

                    <h1 class="mt-4 max-w-3xl text-balance text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl lg:leading-[1.12]">
                        {{ $tour->name }}
                    </h1>

                    @if($tour->short_description)
                        <p class="mt-3.5 max-w-2xl text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                            {{ $tour->short_description }}
                        </p>
                    @endif

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                        @if($packageCount > 0)
                            <a
                                href="#packages"
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-travel-primary px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                            >
                                <span>{{ __('frontend.tour.show.explore_packages') }}</span>
                                <x-tabler-arrow-down class="size-4" aria-hidden="true" />
                            </a>
                        @endif
                        <a
                            href="{{ $contactUrl }}"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-bold text-white backdrop-blur-xs transition-colors hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        >
                            <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                            <span>{{ __('frontend.tour.show.custom_trip') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <section class="border-b border-ota-border bg-ota-surface" aria-label="{{ __('frontend.tour.quick_facts') }}">
            <dl class="mx-auto grid max-w-7xl grid-cols-2 px-4 sm:px-6 lg:grid-cols-5 lg:px-8">
                @if($tour->category)
                    <div class="border-b border-r border-ota-border py-4 pr-4 lg:border-b-0">
                        <dt class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.show.facts.category') }}</dt>
                        <dd class="mt-1 text-sm font-bold text-ota-ink">{{ $tour->category->name }}</dd>
                    </div>
                @endif
                <div class="border-b border-ota-border py-4 pl-4 lg:border-b-0 lg:border-r lg:pr-4">
                    <dt class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.show.facts.type') }}</dt>
                    <dd class="mt-1 text-sm font-bold text-ota-ink">{{ $tourTypeLabel }}</dd>
                </div>
                <div class="border-r border-ota-border py-4 pr-4 lg:pl-4">
                    <dt class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.show.facts.packages') }}</dt>
                    <dd class="mt-1 text-sm font-bold text-ota-ink">{{ trans_choice('frontend.tour.show.facts.package_count', $packageCount, ['count' => $packageCount]) }}</dd>
                </div>
                @if($durationSummary)
                    <div class="py-4 pl-4 lg:border-r lg:border-ota-border lg:pr-4">
                        <dt class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.show.facts.duration') }}</dt>
                        <dd class="mt-1 text-sm font-bold text-ota-ink">{{ $durationSummary }}</dd>
                    </div>
                @endif
                @if($startingPrice)
                    <div class="col-span-2 border-t border-ota-border py-4 lg:col-span-1 lg:border-t-0 lg:pl-4">
                        <dt class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.show.facts.starting_price') }}</dt>
                        <dd class="tabular-nums mt-1 text-base font-extrabold text-travel-primary">{{ $startingPrice->formatted_price }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        @if($destinationHighlights->isNotEmpty())
            @php
                $destinationTotal = $destinationHighlights->count();
                $showAllLabel = match ($locale) {
                    'id', 'ms' => "Lihat semua ({$destinationTotal})",
                    default => "Show all ({$destinationTotal})",
                };
                $showLessLabel = match ($locale) {
                    'id' => 'Tampilkan lebih sedikit',
                    'ms' => 'Tunjukkan sedikit',
                    default => 'Show less',
                };
            @endphp
            <section
                x-data="{ showAllDestinations: false }"
                class="border-b border-ota-border bg-ota-canvas py-10 sm:py-12"
                aria-labelledby="destination-highlights-heading"
            >
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <h2 id="destination-highlights-heading" class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">
                            {{ __('frontend.tour.show.destinations.title') }}
                        </h2>
                        <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('frontend.tour.show.destinations.description') }}</p>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach($destinationHighlights as $destination)
                            <x-ui.destination-highlight-card
                                :$destination
                                data-tour-destination-id="{{ $destination->id }}"
                                :x-show="$loop->index >= 8 ? 'showAllDestinations' : null"
                                :x-cloak="$loop->index >= 8"
                            />
                        @endforeach
                    </div>

                    @if($destinationTotal > 8)
                        <div class="mt-6 flex justify-center sm:justify-start">
                            <button
                                type="button"
                                @click="showAllDestinations = !showAllDestinations"
                                :aria-expanded="showAllDestinations"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-ota-border bg-ota-surface px-4 py-2 text-sm font-semibold text-ota-ink transition hover:border-travel-primary/40 hover:bg-ota-subtle hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                            >
                                <span x-text="showAllDestinations ? @js($showLessLabel) : @js($showAllLabel)">{{ $showAllLabel }}</span>
                                <x-tabler-chevron-down
                                    class="size-4 transition-transform duration-200"
                                    x-bind:class="{ 'rotate-180': showAllDestinations }"
                                    aria-hidden="true"
                                />
                            </button>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <section id="packages" class="scroll-mt-24 bg-ota-surface py-12 sm:py-16" aria-labelledby="package-options-heading">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <h2 id="package-options-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">
                        {{ $packageCount === 1
                            ? __('frontend.tour.show.packages.single_title')
                            : __('frontend.tour.show.packages.multiple_title', ['count' => $packageCount]) }}
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-ota-body sm:text-base">
                        {{ $packageCount === 1
                            ? __('frontend.tour.show.packages.single_description')
                            : __('frontend.tour.show.packages.multiple_description') }}
                    </p>
                </div>

                @if($tour->packages->isNotEmpty())
                    <div class="mt-7 grid gap-5">
                        @foreach($tour->packages as $package)
                            <x-ui.tour-package-card :$package :$tour :$locale />
                        @endforeach
                    </div>
                @else
                    <div class="mt-7 rounded-xl border border-ota-border bg-ota-canvas p-6 sm:p-8">
                        <x-tabler-route class="size-7 text-travel-primary" aria-hidden="true" />
                        <h3 class="mt-3 text-lg font-extrabold text-ota-ink">{{ __('frontend.tour.show.packages.empty_title') }}</h3>
                        <p class="mt-1.5 max-w-2xl text-sm leading-6 text-ota-body">{{ __('frontend.tour.show.packages.empty_description') }}</p>
                        <a
                            href="{{ $contactUrl }}"
                            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-travel-primary px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                        >
                            <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                            <span>{{ __('frontend.tour.show.custom_trip') }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <section class="border-y border-ota-border bg-ota-canvas py-12 sm:py-16" aria-labelledby="tour-overview-heading">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_21rem] lg:items-start lg:gap-12 lg:px-8">
                <div>
                    <h2 id="tour-overview-heading" class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('frontend.tour.show.overview.title') }}</h2>
                    @if($tour->description)
                        <div class="mt-5 max-w-3xl text-ota-body [&_a]:font-semibold [&_a]:text-travel-primary [&_li]:mt-2 [&_ol]:list-decimal [&_ol]:pl-5 [&_p]:leading-7 [&_ul]:list-disc [&_ul]:pl-5">{!! $tour->description !!}</div>
                    @endif
                </div>

                <aside class="rounded-xl border border-ota-border border-t-2 border-t-travel-primary bg-ota-surface p-6 shadow-2xs">
                    <h2 class="text-base font-extrabold text-ota-ink">{{ __('frontend.tour.show.consultation.title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-ota-body">{{ __('frontend.tour.consultation_panel_text') }}</p>
                    <a
                        href="{{ $contactUrl }}"
                        class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                    >
                        <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                        <span>{{ __('frontend.tour.custom_trip_cta') }}</span>
                    </a>
                </aside>
            </div>
        </section>

        @if($relatedTours->isNotEmpty())
            <section class="bg-ota-surface py-12 sm:py-16" aria-labelledby="related-tours-heading">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <h2 id="related-tours-heading" class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('frontend.tour.show.related_title') }}</h2>
                    <div class="mt-7 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($relatedTours as $relatedTour)
                            <x-ui.tour-card :tour="$relatedTour" :$locale />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>
</x-layouts::app>
