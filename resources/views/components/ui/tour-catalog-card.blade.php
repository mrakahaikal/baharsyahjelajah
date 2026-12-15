@props([
    'tour',
    'locale' => app()->getLocale(),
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
    $description = trim(strip_tags((string) ($tour->short_description ?: $tour->description)));
    $packageCount = $tour->packages_count ?? $tour->packages->count();
    $visiblePackages = $tour->packages->take(2);
    $remainingPackagesCount = max(0, $packageCount - $visiblePackages->count());
    $tourSlug = $tour->localizedSlug($locale);
    $detailUrl = route('tour.show', ['locale' => $locale, 'tour' => $tourSlug]);
@endphp

<article {{ $attributes->class('group grid overflow-hidden rounded-xl border border-ota-border bg-ota-surface transition-shadow duration-200 hover:shadow-md sm:grid-cols-[15rem_minmax(0,1fr)] xl:grid-cols-[16.5rem_minmax(0,1fr)_13rem]') }}>
    <a href="{{ $detailUrl }}" class="relative aspect-[16/9] overflow-hidden bg-ota-subtle sm:row-span-2 sm:aspect-auto sm:min-h-60 xl:row-span-1 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary">
        @if($previewPackage?->cover_url)
            <img src="{{ $previewPackage->cover_url }}" alt="{{ $tour->name }}" width="640" height="720" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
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

    <div class="flex min-w-0 flex-col p-5">
        <div class="flex flex-wrap items-center gap-1.5">
            @if($tour->category)
                <span class="rounded-md bg-travel-tint px-2 py-0.5 text-[11px] font-semibold text-travel-primary">{{ $tour->category->name }}</span>
            @endif
            <span class="rounded-md bg-ota-canvas px-2 py-0.5 text-[11px] font-semibold text-ota-body">{{ __('frontend.tour.catalog_card.types.'.$tour->tour_type->value) }}</span>
        </div>

        <h3 class="mt-2.5 text-lg font-extrabold leading-snug text-ota-ink transition-colors group-hover:text-travel-primary sm:text-xl">
            <a href="{{ $detailUrl }}" class="rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                {{ $tour->name }}
            </a>
        </h3>

        @if($description)
            <p class="mt-2 line-clamp-2 text-sm leading-6 text-ota-body">
                {{ \Illuminate\Support\Str::limit($description, 170) }}
            </p>
        @endif

        <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-ota-canvas p-3">
            <div>
                <dt class="flex items-center gap-1.5 text-[11px] font-semibold text-ota-muted">
                    <x-tabler-stack-2 class="size-3.5 text-travel-primary" aria-hidden="true" />
                    <span>{{ __('frontend.tour.catalog_card.package_options') }}</span>
                </dt>
                <dd class="mt-0.5 text-xs font-bold text-ota-ink sm:text-sm">
                    {{ trans_choice('frontend.tour.catalog_card.package_count', $packageCount, ['count' => $packageCount]) }}
                </dd>
            </div>

            <div>
                <dt class="flex items-center gap-1.5 text-[11px] font-semibold text-ota-muted">
                    <x-tabler-clock class="size-3.5 text-travel-primary" aria-hidden="true" />
                    <span>{{ __('frontend.tour.catalog_card.duration_options') }}</span>
                </dt>
                <dd class="mt-0.5 text-xs font-bold text-ota-ink sm:text-sm">
                    {{ $durations->isNotEmpty() ? $durations->take(2)->implode(' / ') : __('frontend.tour.catalog_card.on_request') }}
                </dd>
            </div>
        </dl>

        @if($visiblePackages->isNotEmpty())
            <div class="mt-3.5 hidden flex-wrap items-center gap-1.5 sm:flex" aria-label="{{ __('frontend.tour.catalog_card.available_packages') }}">
                @foreach($visiblePackages as $package)
                    <span class="rounded-md border border-ota-border bg-ota-surface px-2.5 py-0.5 text-xs font-medium text-ota-body">{{ $package->name }}</span>
                @endforeach
                @if($remainingPackagesCount > 0)
                    <span class="text-xs font-bold text-travel-primary">{{ __('frontend.tour.catalog_card.more_packages', ['count' => $remainingPackagesCount]) }}</span>
                @endif
            </div>
        @endif
    </div>

    <div class="flex flex-col justify-between gap-4 border-t border-ota-border bg-ota-canvas/60 p-5 sm:col-start-2 xl:col-start-auto xl:border-l xl:border-t-0 xl:text-right">
        <div>
            <p class="text-[11px] font-medium text-ota-muted">
                {{ __('frontend.tour.catalog_card.starting_price') }}
            </p>
            @if($startingPrice)
                <p class="tabular-nums mt-1 text-xl font-extrabold text-travel-primary">{{ $startingPrice->formatted_price }}</p>
                <p class="mt-1 text-xs leading-5 text-ota-muted">{{ __('frontend.tour.catalog_card.price_note') }}</p>
            @else
                <p class="mt-1 text-sm font-bold text-ota-ink">{{ __('frontend.tour.catalog_card.contact_for_price') }}</p>
            @endif
        </div>

        <a
            href="{{ $detailUrl }}"
            class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
        >
            <span>{{ __('frontend.tour.catalog_card.view_tour') }}</span>
            <x-tabler-arrow-right class="size-4" aria-hidden="true" />
        </a>
    </div>
</article>
