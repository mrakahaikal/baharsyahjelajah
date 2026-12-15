@props(['locale', 'menuCountries', 'menuDestinations'])

<div
    id="country-mega-menu"
    x-show="countryMenuOpen"
    x-cloak
    @focusin="countryMenuOpen = true"
    @mouseenter="countryMenuOpen = true"
    @mouseleave="countryMenuOpen = false"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    class="absolute left-0 right-0 top-full z-40 mx-auto max-w-5xl pt-2"
    role="menu"
    aria-label="Country menu"
>
    <div class="rounded-xl border border-ota-border bg-ota-surface px-7 py-6 shadow-xl">
        <div class="grid grid-cols-12 gap-7">
            <div class="col-span-8 border-r border-ota-border pr-7">
                <div class="mb-3.5 flex items-center justify-between">
                    <h3 class="text-xs font-bold text-ota-muted">{{ __('frontend.header.country-mega-menu.featured-label') }}</h3>
                    <a href="{{ route('country.index', ['locale' => $locale]) }}" class="inline-flex items-center gap-1 rounded-md text-xs font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary" role="menuitem">
                        <span>{{ __('frontend.header.country-mega-menu.trailing-link') }}</span>
                        <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-3.5">
                    @foreach($menuCountries as $country)
                        <a
                            href="{{ route('country.show', ['locale' => $locale, 'country' => $country]) }}"
                            class="group relative overflow-hidden rounded-xl border border-ota-border bg-ota-ink p-4 transition-all duration-300 hover:border-travel-primary/50 hover:shadow-md"
                            role="menuitem"
                        >
                            <img src="{{ $country->cover_url }}" alt="{{ $country->name }}" width="400" height="200" class="absolute inset-0 h-full w-full object-cover opacity-45 transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-linear-to-t from-ota-ink/90 via-ota-ink/45 to-ota-ink/20"></div>

                            <div class="relative flex h-22 flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    @if($country->flag_url)
                                        <img src="{{ $country->flag_url }}" alt="" class="h-4 w-6 rounded-xs border border-white/20 object-cover shadow-xs">
                                    @else
                                        <span class="text-xs font-black uppercase tracking-wider text-white/85">{{ $country->iso_alpha_2 }}</span>
                                    @endif

                                    @if($country->is_featured)
                                        <span class="rounded-md bg-umrah-gold-bright px-2 py-0.5 text-[10px] font-bold text-umrah-primary">Pilihan</span>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-base font-extrabold text-white transition-colors group-hover:text-travel-tint">{{ $country->name }}</h4>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-2 text-[11px] font-medium text-white/80">
                                        @if(($country->tour_packages_count ?? 0) > 0)
                                            <span>{{ $country->tour_packages_count }} Tour</span>
                                        @endif
                                        @if(($country->umrah_packages_count ?? 0) > 0)
                                            <span>· {{ $country->umrah_packages_count }} Umrah</span>
                                        @endif
                                        @if(($country->visa_services_count ?? 0) > 0)
                                            <span>· {{ $country->visa_services_count }} Visa</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="col-span-4 flex flex-col justify-between">
                <div>
                    <h3 class="mb-3.5 text-xs font-bold text-ota-muted">{{ __('frontend.mega_menu.popular_destinations') }}</h3>

                    <div class="space-y-2.5">
                        @foreach($menuDestinations as $destination)
                            <a
                                href="{{ route('destination.show', ['locale' => $locale, 'destination' => $destination]) }}"
                                class="group flex items-center gap-3 rounded-lg border border-ota-border p-2.5 transition-colors hover:border-travel-primary/30 hover:bg-ota-canvas"
                                role="menuitem"
                            >
                                @if($destination->cover_url)
                                    <img src="{{ $destination->cover_url }}" alt="{{ $destination->name }}" class="h-11 w-13 shrink-0 rounded-md object-cover">
                                @else
                                    <div class="grid h-11 w-13 shrink-0 place-items-center rounded-md bg-ota-subtle text-ota-muted">
                                        <x-tabler-compass class="size-5" aria-hidden="true" />
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <h4 class="truncate text-xs font-bold text-ota-ink transition-colors group-hover:text-travel-primary">{{ $destination->name }}</h4>
                                    @if(filled($destination->location))
                                        <p class="mt-0.5 flex items-center gap-1 truncate text-[11px] text-ota-muted">
                                            <x-tabler-map-pin class="size-3 shrink-0 text-ota-muted" aria-hidden="true" />
                                            <span>{{ $destination->location }}</span>
                                        </p>
                                    @endif
                                </div>
                                <x-tabler-chevron-right class="size-4 shrink-0 text-ota-muted transition-transform group-hover:translate-x-0.5 group-hover:text-travel-primary" aria-hidden="true" />
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('destination.index', ['locale' => $locale]) }}" class="mt-4 inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-ota-border bg-ota-canvas py-2.5 text-xs font-bold text-ota-ink transition-colors hover:border-travel-primary/30 hover:bg-travel-tint hover:text-travel-primary">
                    <span>{{ __('frontend.mega_menu.explore_all_destinations') }}</span>
                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                </a>
            </div>
        </div>
    </div>
</div>
