@php
    $activeCategory = $categories->first(fn ($item) => $item->localizedSlug($locale) === $category || $item->localizedSlug('id') === $category);
    $activeType = collect($tourTypes)->first(fn ($item) => $item->value === $type);
    $activeDestination = $destinations->firstWhere('slug', $destinationSlug);
    $loadingTargets = 'destination,destinationSlug,category,type,country,resetFilters,clearFilter,gotoPage,previousPage,nextPage';
@endphp

<div x-data="{ filtersOpen: false }" x-on:keydown.escape.window="filtersOpen = false">
    <section class="relative isolate min-h-[300px] overflow-hidden bg-ota-ink text-white sm:min-h-[340px]" aria-labelledby="tour-index-heading">
        <img src="{{ $heroImageUrl }}" alt="{{ $heroImageAlt }}" width="1800" height="900" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="pointer-events-none absolute inset-0 bg-linear-to-r from-ota-ink/90 via-ota-ink/70 to-ota-ink/30" aria-hidden="true"></div>

        <div class="relative mx-auto flex min-h-[300px] max-w-7xl flex-col justify-center px-4 py-12 sm:min-h-[340px] sm:px-6 lg:px-8">
            <span class="w-fit rounded-md bg-white/15 px-2.5 py-1 text-xs font-semibold backdrop-blur-xs">
                {{ __('frontend.tour.index.hero.eyebrow') }}
            </span>
            <h1 id="tour-index-heading" class="mt-3 max-w-3xl text-balance text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-[2.75rem]">
                {{ __('frontend.tour.index.hero.title') }}
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/85 sm:text-base">
                {{ __('frontend.tour.index.hero.description') }}
            </p>

            <form wire:submit="search" class="mt-6 flex w-full max-w-2xl items-center gap-2 rounded-xl bg-ota-surface p-1.5 shadow-lg" role="search">
                <x-tabler-search class="ml-2.5 size-5 shrink-0 text-ota-muted" aria-hidden="true" />
                <label for="tour-search" class="sr-only">{{ __('frontend.tour.index.search.label') }}</label>
                <input
                    id="tour-search"
                    type="search"
                    wire:model.live.debounce.400ms="destination"
                    autocomplete="off"
                    placeholder="{{ __('frontend.tour.index.search.placeholder') }}"
                    class="min-h-10 min-w-0 flex-1 bg-transparent px-1 text-sm font-semibold text-ota-ink outline-none placeholder:font-normal placeholder:text-ota-muted"
                >
                @if(filled($destination))
                    <button
                        type="button"
                        wire:click="clearFilter('destination')"
                        aria-label="{{ __('frontend.tour.index.search.clear') }}"
                        title="{{ __('frontend.tour.index.search.clear') }}"
                        class="grid size-9 shrink-0 place-items-center rounded-lg text-ota-muted transition-colors hover:bg-ota-canvas hover:text-ota-ink focus-visible:outline-2 focus-visible:outline-travel-primary"
                    >
                        <x-tabler-x class="size-4" aria-hidden="true" />
                        <span class="sr-only">{{ __('frontend.tour.index.search.clear') }}</span>
                    </button>
                @endif
                <button
                    type="submit"
                    aria-label="{{ __('frontend.tour.index.search.submit') }}"
                    title="{{ __('frontend.tour.index.search.submit') }}"
                    class="grid size-10 shrink-0 place-items-center rounded-lg bg-travel-primary text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                >
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                    <span class="sr-only">{{ __('frontend.tour.index.search.submit') }}</span>
                </button>
            </form>
        </div>
    </section>

    <section id="tour-results" class="scroll-mt-24 bg-ota-canvas py-8 sm:py-10" aria-labelledby="tour-results-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div wire:offline class="mb-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900" role="status">
                {{ __('frontend.tour.index.offline') }}
            </div>

            <div class="flex items-center justify-between gap-4 lg:hidden">
                <p class="text-sm font-bold text-ota-ink" aria-live="polite">
                    {{ trans_choice('frontend.tour.index.results.count', $tours->total(), ['count' => $tours->total()]) }}
                </p>
                <button
                    type="button"
                    x-on:click="filtersOpen = true; $nextTick(() => $refs.filterClose.focus())"
                    class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-ota-border bg-ota-surface px-3.5 py-2 text-xs font-bold text-ota-ink shadow-2xs transition-colors hover:border-travel-primary hover:text-travel-primary"
                >
                    <x-tabler-adjustments-horizontal class="size-4" aria-hidden="true" />
                    <span>{{ __('frontend.tour.index.filters.button') }}</span>
                    @if($this->activeFilterCount > 0)
                        <span class="grid h-5 min-w-5 place-items-center rounded-full bg-travel-primary px-1 text-[10px] font-bold text-white">{{ $this->activeFilterCount }}</span>
                    @endif
                </button>
            </div>

            <div class="mt-6 lg:mt-0 lg:grid lg:grid-cols-[15.5rem_minmax(0,1fr)] lg:items-start lg:gap-8">
                <aside class="sticky top-24 hidden rounded-xl border border-ota-border bg-ota-surface p-5 shadow-2xs lg:block lg:max-h-[calc(100dvh-7rem)] lg:overflow-y-auto" aria-labelledby="desktop-filter-heading">
                    <div class="flex items-center justify-between gap-3 border-b border-ota-border pb-3.5">
                        <h2 id="desktop-filter-heading" class="text-sm font-extrabold text-ota-ink">{{ __('frontend.tour.index.filters.title') }}</h2>
                        @if($this->activeFilterCount > 0)
                            <button
                                type="button"
                                wire:click="resetFilters"
                                aria-label="{{ __('frontend.tour.index.filters.reset') }}"
                                title="{{ __('frontend.tour.index.filters.reset') }}"
                                class="grid size-8 place-items-center rounded-lg text-ota-muted transition-colors hover:bg-ota-canvas hover:text-ota-ink focus-visible:outline-2 focus-visible:outline-travel-primary"
                            >
                                <x-tabler-rotate class="size-4" aria-hidden="true" />
                                <span class="sr-only">{{ __('frontend.tour.index.filters.reset') }}</span>
                            </button>
                        @endif
                    </div>

                    <div class="divide-y divide-ota-border">
                        <details open class="group py-3.5">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted hover:text-ota-ink">
                                <span>{{ __('frontend.tour.index.filters.type') }}</span>
                                <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                            </summary>
                            <div class="mt-2.5 flex flex-col gap-1">
                                <button type="button" wire:click="$set('type', '')" aria-pressed="{{ $type === '' ? 'true' : 'false' }}" class="flex min-h-9 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $type === '' ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}">
                                    <span>{{ __('frontend.tour.index.filters.all_types') }}</span>
                                    @if($type === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                </button>
                                @foreach($tourTypes as $tourType)
                                    <button type="button" wire:key="desktop-type-{{ $tourType->value }}" wire:click="$set('type', '{{ $tourType->value }}')" aria-pressed="{{ $type === $tourType->value ? 'true' : 'false' }}" class="flex min-h-9 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $type === $tourType->value ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}">
                                        <span>{{ __('frontend.tour.index.filters.types.'.$tourType->value) }}</span>
                                        @if($type === $tourType->value)<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                    </button>
                                @endforeach
                            </div>
                        </details>

                        @if($countries->isNotEmpty())
                            <details open class="group py-3.5">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted hover:text-ota-ink">
                                    <span>{{ __('frontend.catalog.destination_country') }}</span>
                                    <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                                </summary>
                                <div class="mt-2.5" x-data="{ q: '' }">
                                    @if($countries->count() > 6)
                                        <input
                                            type="search"
                                            x-model="q"
                                            placeholder="{{ __('frontend.tour.index.search.placeholder') }}"
                                            aria-label="{{ __('frontend.catalog.destination_country') }}"
                                            class="mb-2 w-full rounded-lg border border-ota-border bg-ota-canvas px-2.5 py-1.5 text-xs font-medium text-ota-ink placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none"
                                        >
                                    @endif
                                    <div class="flex max-h-52 flex-col gap-1 overflow-y-auto pr-1">
                                        <button type="button" wire:click="$set('country', '')" aria-pressed="{{ $country === '' ? 'true' : 'false' }}" class="flex min-h-9 shrink-0 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $country === '' ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}">
                                            <span>{{ __('frontend.catalog.all_countries') }}</span>
                                            @if($country === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                        </button>
                                        @foreach($countries as $item)
                                            <button
                                                type="button"
                                                wire:key="desktop-country-{{ $item->id }}"
                                                wire:click="$set('country', '{{ $item->slug }}')"
                                                x-show="q === '' || @js(mb_strtolower($item->name)).includes(q.toLowerCase())"
                                                aria-pressed="{{ $item->slug === $country ? 'true' : 'false' }}"
                                                class="flex min-h-9 shrink-0 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $item->slug === $country ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}"
                                            >
                                                <span class="inline-flex min-w-0 items-center gap-2 truncate">
                                                    @if($item->flag_url)
                                                        <img src="{{ $item->flag_url }}" alt="" class="h-3.5 w-5 shrink-0 rounded-xs object-cover">
                                                    @endif
                                                    <span class="truncate" title="{{ $item->name }}">{{ $item->name }}</span>
                                                </span>
                                                @if($item->slug === $country)<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </details>
                        @endif

                        <details open class="group py-3.5">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted hover:text-ota-ink">
                                <span>{{ __('frontend.tour.index.filters.category') }}</span>
                                <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                            </summary>
                            <div class="mt-2.5 flex max-h-52 flex-col gap-1 overflow-y-auto pr-1">
                                <button type="button" wire:click="$set('category', '')" aria-pressed="{{ $category === '' ? 'true' : 'false' }}" class="flex min-h-9 shrink-0 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $category === '' ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}">
                                    <span>{{ __('frontend.tour.index.filters.all') }}</span>
                                    @if($category === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                </button>
                                @foreach($categories as $item)
                                    @php($categorySlug = $item->localizedSlug($locale))
                                    @php($isCategoryActive = $category === $categorySlug || $category === $item->localizedSlug('id'))
                                    <button type="button" wire:key="desktop-category-{{ $item->id }}" wire:click="$set('category', '{{ $categorySlug }}')" aria-pressed="{{ $isCategoryActive ? 'true' : 'false' }}" class="flex min-h-9 shrink-0 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $isCategoryActive ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}">
                                        <span class="min-w-0 truncate" title="{{ $item->name }}">{{ $item->name }}</span>
                                        <span class="shrink-0 text-[11px] opacity-70">{{ $item->active_tours_count }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </details>

                        <details open class="group pt-3.5">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted hover:text-ota-ink">
                                <span>{{ __('frontend.tour.index.filters.destination') }}</span>
                                <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                            </summary>
                            <div class="mt-2.5" x-data="{ q: '' }">
                                @if($destinations->count() > 6)
                                    <input
                                        type="search"
                                        x-model="q"
                                        placeholder="{{ __('frontend.tour.index.search.placeholder') }}"
                                        aria-label="{{ __('frontend.tour.index.filters.destination') }}"
                                        class="mb-2 w-full rounded-lg border border-ota-border bg-ota-canvas px-2.5 py-1.5 text-xs font-medium text-ota-ink placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none"
                                    >
                                @endif
                                <div class="flex max-h-52 flex-col gap-1 overflow-y-auto pr-1">
                                    <button type="button" wire:click="$set('destinationSlug', '')" aria-pressed="{{ $destinationSlug === '' ? 'true' : 'false' }}" class="flex min-h-9 shrink-0 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $destinationSlug === '' ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}">
                                        <span>{{ __('frontend.tour.index.filters.all_destinations') }}</span>
                                        @if($destinationSlug === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                    </button>
                                    @foreach($destinations as $item)
                                        <button
                                            type="button"
                                            wire:key="desktop-destination-{{ $item->id }}"
                                            wire:click="$set('destinationSlug', '{{ $item->slug }}')"
                                            x-show="q === '' || @js(mb_strtolower($item->name)).includes(q.toLowerCase())"
                                            aria-pressed="{{ $item->slug === $destinationSlug ? 'true' : 'false' }}"
                                            class="flex min-h-9 shrink-0 items-center justify-between gap-2 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors {{ $item->slug === $destinationSlug ? 'bg-travel-tint font-bold text-travel-primary' : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}"
                                        >
                                            <span class="min-w-0 truncate" title="{{ $item->name }}">{{ $item->name }}</span>
                                            @if($item->slug === $destinationSlug)<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </details>
                    </div>
                </aside>

                <div class="min-w-0">
                    @if($this->activeFilterCount > 0)
                        <div class="mb-4 flex flex-wrap items-center gap-2" aria-label="{{ __('frontend.tour.index.filters.active') }}">
                            @if(filled($destination))
                                <button type="button" wire:click="clearFilter('destination')" class="inline-flex max-w-full items-center gap-1.5 rounded-md bg-travel-tint px-2.5 py-1 text-xs font-semibold text-travel-primary transition-colors hover:bg-travel-primary hover:text-white">
                                    <span class="truncate">&ldquo;{{ $destination }}&rdquo;</span>
                                    <x-tabler-x class="size-3.5 shrink-0" aria-hidden="true" />
                                </button>
                            @endif
                            @if($activeDestination)
                                <button type="button" wire:click="clearFilter('destinationSlug')" class="inline-flex max-w-full items-center gap-1.5 rounded-md bg-travel-tint px-2.5 py-1 text-xs font-semibold text-travel-primary transition-colors hover:bg-travel-primary hover:text-white">
                                    <x-tabler-map-pin class="size-3.5 shrink-0" aria-hidden="true" />
                                    <span class="truncate">{{ $activeDestination->name }}</span>
                                    <x-tabler-x class="size-3.5 shrink-0" aria-hidden="true" />
                                </button>
                            @endif
                            @if($activeCategory)
                                <button type="button" wire:click="clearFilter('category')" class="inline-flex items-center gap-1.5 rounded-md bg-travel-tint px-2.5 py-1 text-xs font-semibold text-travel-primary transition-colors hover:bg-travel-primary hover:text-white">
                                    <span>{{ $activeCategory->name }}</span>
                                    <x-tabler-x class="size-3.5 shrink-0" aria-hidden="true" />
                                </button>
                            @endif
                            @if($activeType)
                                <button type="button" wire:click="clearFilter('type')" class="inline-flex items-center gap-1.5 rounded-md bg-travel-tint px-2.5 py-1 text-xs font-semibold text-travel-primary transition-colors hover:bg-travel-primary hover:text-white">
                                    <span>{{ __('frontend.tour.index.filters.types.'.$activeType->value) }}</span>
                                    <x-tabler-x class="size-3.5 shrink-0" aria-hidden="true" />
                                </button>
                            @endif
                        </div>
                    @endif

                    <div class="flex items-end justify-between gap-4">
                        <h2 id="tour-results-heading" class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('frontend.tour.index.results.title') }}</h2>
                        <p class="hidden text-sm font-semibold text-ota-muted sm:block" aria-live="polite">
                            {{ trans_choice('frontend.tour.index.results.count', $tours->total(), ['count' => $tours->total()]) }}
                        </p>
                    </div>

                    <div class="relative mt-5">
                        <div wire:loading.flex wire:target="{{ $loadingTargets }}" class="absolute inset-x-0 top-0 z-10 flex flex-col gap-4 bg-ota-canvas" aria-live="polite" aria-busy="true">
                            <span class="sr-only">{{ __('frontend.tour.index.loading') }}</span>
                            @foreach(range(1, 3) as $placeholder)
                                <div class="grid animate-pulse overflow-hidden rounded-xl border border-ota-border bg-ota-surface sm:grid-cols-[15rem_minmax(0,1fr)]">
                                    <div class="aspect-video bg-ota-subtle sm:aspect-auto sm:min-h-56"></div>
                                    <div class="space-y-3 p-5">
                                        <div class="h-3 w-28 rounded bg-ota-subtle"></div>
                                        <div class="h-5 w-3/4 rounded bg-ota-subtle"></div>
                                        <div class="h-4 w-full rounded bg-ota-canvas"></div>
                                        <div class="h-4 w-2/3 rounded bg-ota-canvas"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div wire:loading.class="pointer-events-none opacity-30" wire:target="{{ $loadingTargets }}" class="transition-opacity">
                            @if($tours->isNotEmpty())
                                <div class="flex flex-col gap-4">
                                    @foreach($tours as $tour)
                                        <x-ui.tour-catalog-card wire:key="tour-{{ $tour->id }}" :$tour :$locale />
                                    @endforeach
                                </div>

                                @if($tours->hasPages())
                                    <div class="mt-8">
                                        {{ $tours->links(data: ['scrollTo' => '#tour-results']) }}
                                    </div>
                                @endif
                            @else
                                <div class="rounded-xl border border-ota-border bg-ota-surface px-5 py-12 text-center sm:px-10">
                                    <x-tabler-search class="mx-auto size-9 text-ota-muted" aria-hidden="true" />
                                    <h3 class="mt-3 text-base font-extrabold text-ota-ink">{{ __('frontend.tour.index.empty.title') }}</h3>
                                    <p class="mx-auto mt-1.5 max-w-md text-sm leading-6 text-ota-body">{{ __('frontend.tour.index.empty.description') }}</p>
                                    <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                                        <button type="button" wire:click="resetFilters" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-ota-border bg-ota-surface px-4 py-2 text-sm font-bold text-ota-ink transition-colors hover:border-travel-primary hover:text-travel-primary">
                                            <x-tabler-rotate class="size-4" aria-hidden="true" />
                                            <span>{{ __('frontend.tour.index.filters.reset') }}</span>
                                        </button>
                                        <a href="{{ route('contact.index', ['locale' => $locale]) }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-travel-primary px-4 py-2 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover">
                                            <span>{{ __('frontend.tour.custom_trip_cta') }}</span>
                                            <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div x-cloak x-show="filtersOpen" class="fixed inset-0 z-60 lg:hidden" role="presentation">
        <button type="button" x-on:click="filtersOpen = false" x-transition.opacity class="absolute inset-0 bg-ota-ink/50" aria-label="{{ __('frontend.tour.index.filters.close') }}"></button>
        <section x-show="filtersOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" x-trap.noscroll="filtersOpen" role="dialog" aria-modal="true" aria-labelledby="mobile-filter-heading" class="absolute inset-x-0 bottom-0 max-h-[85dvh] overflow-y-auto rounded-t-2xl bg-ota-surface shadow-2xl">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-ota-border bg-ota-surface px-4 py-3.5">
                <h2 id="mobile-filter-heading" class="text-base font-extrabold text-ota-ink">{{ __('frontend.tour.index.filters.title') }}</h2>
                <button
                    x-ref="filterClose"
                    type="button"
                    x-on:click="filtersOpen = false"
                    aria-label="{{ __('frontend.tour.index.filters.close') }}"
                    title="{{ __('frontend.tour.index.filters.close') }}"
                    class="grid size-9 place-items-center rounded-lg text-ota-muted hover:bg-ota-canvas hover:text-ota-ink"
                >
                    <x-tabler-x class="size-5" aria-hidden="true" />
                    <span class="sr-only">{{ __('frontend.tour.index.filters.close') }}</span>
                </button>
            </div>

            <div class="divide-y divide-ota-border px-4 py-2">
                <details open class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted">
                        <span>{{ __('frontend.tour.index.filters.type') }}</span>
                        <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                    </summary>
                    <div class="mt-2.5 grid grid-cols-3 gap-2">
                        <button type="button" wire:click="$set('type', '')" aria-pressed="{{ $type === '' ? 'true' : 'false' }}" class="flex min-h-10 items-center justify-center rounded-lg border px-2 text-center text-xs font-bold {{ $type === '' ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}">
                            <span>{{ __('frontend.tour.index.filters.all_types') }}</span>
                        </button>
                        @foreach($tourTypes as $tourType)
                            <button type="button" wire:key="mobile-type-{{ $tourType->value }}" wire:click="$set('type', '{{ $tourType->value }}')" aria-pressed="{{ $type === $tourType->value ? 'true' : 'false' }}" class="flex min-h-10 items-center justify-center rounded-lg border px-2 text-center text-xs font-bold {{ $type === $tourType->value ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}">
                                <span>{{ __('frontend.tour.index.filters.types.'.$tourType->value) }}</span>
                            </button>
                        @endforeach
                    </div>
                </details>

                @if($countries->isNotEmpty())
                    <details open class="group py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted">
                            <span>{{ __('frontend.catalog.destination_country') }}</span>
                            <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <div class="mt-2.5" x-data="{ q: '' }">
                            @if($countries->count() > 6)
                                <input
                                    type="search"
                                    x-model="q"
                                    placeholder="{{ __('frontend.tour.index.search.placeholder') }}"
                                    aria-label="{{ __('frontend.catalog.destination_country') }}"
                                    class="mb-2 w-full rounded-lg border border-ota-border bg-ota-canvas px-3 py-2 text-xs font-medium text-ota-ink placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none"
                                >
                            @endif
                            <div class="grid max-h-52 grid-cols-1 gap-1.5 overflow-y-auto pr-1">
                                <button type="button" wire:click="$set('country', '')" aria-pressed="{{ $country === '' ? 'true' : 'false' }}" class="flex min-h-10 shrink-0 items-center justify-between rounded-lg border px-3 text-left text-xs font-bold {{ $country === '' ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}">
                                    <span>{{ __('frontend.catalog.all_countries') }}</span>
                                    @if($country === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                </button>
                                @foreach($countries as $item)
                                    <button
                                        type="button"
                                        wire:key="mobile-country-{{ $item->id }}"
                                        wire:click="$set('country', '{{ $item->slug }}')"
                                        x-show="q === '' || @js(mb_strtolower($item->name)).includes(q.toLowerCase())"
                                        aria-pressed="{{ $item->slug === $country ? 'true' : 'false' }}"
                                        class="flex min-h-10 shrink-0 items-center justify-between gap-3 rounded-lg border px-3 text-left text-xs font-bold {{ $item->slug === $country ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}"
                                    >
                                        <span class="inline-flex min-w-0 items-center gap-2 truncate">
                                            @if($item->flag_url)
                                                <img src="{{ $item->flag_url }}" alt="" class="h-3.5 w-5 shrink-0 rounded-xs object-cover">
                                            @endif
                                            <span class="truncate">{{ $item->name }}</span>
                                        </span>
                                        @if($item->slug === $country)<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endif

                <details open class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted">
                        <span>{{ __('frontend.tour.index.filters.category') }}</span>
                        <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                    </summary>
                    <div class="mt-2.5 grid max-h-52 grid-cols-1 gap-1.5 overflow-y-auto pr-1">
                        <button type="button" wire:click="$set('category', '')" aria-pressed="{{ $category === '' ? 'true' : 'false' }}" class="flex min-h-10 shrink-0 items-center justify-between rounded-lg border px-3 text-left text-xs font-bold {{ $category === '' ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}">
                            <span>{{ __('frontend.tour.index.filters.all') }}</span>
                            @if($category === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                        </button>
                        @foreach($categories as $item)
                            @php($categorySlug = $item->localizedSlug($locale))
                            @php($isCategoryActive = $category === $categorySlug || $category === $item->localizedSlug('id'))
                            <button type="button" wire:key="mobile-category-{{ $item->id }}" wire:click="$set('category', '{{ $categorySlug }}')" aria-pressed="{{ $isCategoryActive ? 'true' : 'false' }}" class="flex min-h-10 shrink-0 items-center justify-between rounded-lg border px-3 text-left text-xs font-bold {{ $isCategoryActive ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}">
                                <span class="truncate">{{ $item->name }} <span class="ml-1 text-[11px] font-semibold opacity-60">{{ $item->active_tours_count }}</span></span>
                                @if($isCategoryActive)<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                            </button>
                        @endforeach
                    </div>
                </details>

                <details open class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-2 text-xs font-bold text-ota-muted">
                        <span>{{ __('frontend.tour.index.filters.destination') }}</span>
                        <x-tabler-chevron-down class="size-4 shrink-0 transition-transform duration-200 group-open:rotate-180" aria-hidden="true" />
                    </summary>
                    <div class="mt-2.5" x-data="{ q: '' }">
                        @if($destinations->count() > 6)
                            <input
                                type="search"
                                x-model="q"
                                placeholder="{{ __('frontend.tour.index.search.placeholder') }}"
                                aria-label="{{ __('frontend.tour.index.filters.destination') }}"
                                class="mb-2 w-full rounded-lg border border-ota-border bg-ota-canvas px-3 py-2 text-xs font-medium text-ota-ink placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none"
                            >
                        @endif
                        <div class="grid max-h-56 grid-cols-1 gap-1.5 overflow-y-auto pr-1">
                            <button type="button" wire:click="$set('destinationSlug', '')" aria-pressed="{{ $destinationSlug === '' ? 'true' : 'false' }}" class="flex min-h-10 shrink-0 items-center justify-between rounded-lg border px-3 text-left text-xs font-bold {{ $destinationSlug === '' ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}">
                                <span>{{ __('frontend.tour.index.filters.all_destinations') }}</span>
                                @if($destinationSlug === '')<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                            </button>
                            @foreach($destinations as $item)
                                <button
                                    type="button"
                                    wire:key="mobile-destination-{{ $item->id }}"
                                    wire:click="$set('destinationSlug', '{{ $item->slug }}')"
                                    x-show="q === '' || @js(mb_strtolower($item->name)).includes(q.toLowerCase())"
                                    aria-pressed="{{ $item->slug === $destinationSlug ? 'true' : 'false' }}"
                                    class="flex min-h-10 shrink-0 items-center justify-between gap-3 rounded-lg border px-3 text-left text-xs font-bold {{ $item->slug === $destinationSlug ? 'border-travel-primary bg-travel-tint text-travel-primary' : 'border-ota-border text-ota-ink' }}"
                                >
                                    <span class="min-w-0 truncate" title="{{ $item->name }}">{{ $item->name }}</span>
                                    @if($item->slug === $destinationSlug)<x-tabler-check class="size-4 shrink-0" aria-hidden="true" />@endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                </details>
            </div>

            <div class="sticky bottom-0 grid grid-cols-[auto_minmax(0,1fr)] gap-3 border-t border-ota-border bg-ota-surface p-4">
                <button type="button" wire:click="resetFilters" class="rounded-lg px-4 py-2.5 text-sm font-bold text-ota-body hover:bg-ota-canvas hover:text-ota-ink">{{ __('frontend.tour.index.filters.reset') }}</button>
                <button type="button" x-on:click="filtersOpen = false" class="rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white hover:bg-travel-primary-hover">
                    {{ trans_choice('frontend.tour.index.filters.show_results', $tours->total(), ['count' => $tours->total()]) }}
                </button>
            </div>
        </section>
    </div>
</div>
