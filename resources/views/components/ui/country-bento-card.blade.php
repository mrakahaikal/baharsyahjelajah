@props(['country', 'locale' => app()->getLocale(), 'isLarge' => false])

@php
    $url = route('country.show', ['locale' => $locale, 'country' => $country]);
    $toursCount = $country->tour_packages_count ?? $country->tourPackages()->count();
    $umrahCount = $country->umrah_packages_count ?? $country->umrahPackages()->count();
    $visaCount = $country->visa_services_count ?? $country->visaServices()->count();
    $vehiclesCount = $country->vehicles_count ?? $country->vehicles()->count();
    $destinationsCount = $country->destinations_count ?? $country->destinations()->count();
    $totalCount = $toursCount + $umrahCount + $visaCount + $vehiclesCount + $destinationsCount;

    $summaryParts = collect([
        $toursCount > 0 ? __('country.home.tours_count', ['count' => $toursCount]) : null,
        $umrahCount > 0 ? __('country.home.umrah_count', ['count' => $umrahCount]) : null,
        $visaCount > 0 ? __('country.home.visa_count', ['count' => $visaCount]) : null,
        $vehiclesCount > 0 ? __('country.home.vehicles_count', ['count' => $vehiclesCount]) : null,
        $destinationsCount > 0 ? __('country.home.destinations_count', ['count' => $destinationsCount]) : null,
    ])->filter()->take(2)->implode(' · ');
@endphp

<article {{ $attributes->class([
    'group relative flex flex-col overflow-hidden rounded-xl border border-ota-border bg-ota-ink text-white transition-shadow duration-200 hover:shadow-lg',
    'min-h-[340px] lg:col-span-2 lg:row-span-2 lg:min-h-[420px]' => $isLarge,
    'min-h-[200px]' => ! $isLarge,
]) }}>
    <a href="{{ $url }}" class="absolute inset-0 z-0 overflow-hidden" aria-label="{{ $country->name }}">
        <img src="{{ $country->cover_url }}" alt="{{ $country->name }}" width="1000" height="700" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        <div class="absolute inset-0 bg-linear-to-t from-ota-ink/90 via-ota-ink/40 to-transparent"></div>
    </a>

    <div class="relative z-10 flex h-full flex-col justify-between p-5 sm:p-6">
        <div class="flex items-center justify-between gap-2">
            @if($country->flag_url)
                <span class="inline-flex items-center gap-1.5 rounded-md bg-black/45 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur-xs">
                    <img src="{{ $country->flag_url }}" alt="" class="h-3.5 w-5 rounded-xs object-cover">
                    <span>{{ $country->iso_alpha_2 }}</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-md bg-black/45 px-2.5 py-1 text-xs font-bold text-white backdrop-blur-xs">
                    <x-tabler-world class="size-3.5" aria-hidden="true" />
                    <span>{{ $country->iso_alpha_2 }}</span>
                </span>
            @endif
        </div>

        <div class="mt-auto pt-6">
            <h3 class="text-balance font-extrabold text-white {{ $isLarge ? 'text-2xl sm:text-3xl' : 'text-xl' }}">
                <a href="{{ $url }}" class="hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    {{ $country->name }}
                    <span class="absolute inset-0 z-10"></span>
                </a>
            </h3>

            <div class="mt-2 flex items-center justify-between gap-3">
                <p class="truncate text-xs font-medium text-white/85">
                    {{ $summaryParts ?: __('country.home.offerings_count', ['count' => $totalCount]) }}
                </p>
                <span class="inline-flex shrink-0 items-center gap-1 text-xs font-bold text-white transition-transform group-hover:translate-x-0.5">
                    <span>{{ __('frontend.country_card.explore') }}</span>
                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                </span>
            </div>
        </div>
    </div>
</article>
