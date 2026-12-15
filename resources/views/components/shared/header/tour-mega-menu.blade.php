@props(['locale', 'menuCategories', 'menuFeaturedTours'])

<div
    id="tour-mega-menu"
    x-show="tourMenuOpen"
    x-cloak
    @focusin="tourMenuOpen = true"
    @mouseenter="tourMenuOpen = true"
    @mouseleave="tourMenuOpen = false"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    class="absolute left-0 right-0 top-full z-40 mx-auto max-w-4xl pt-2"
    role="menu"
    aria-label="Tour menu"
>
    <div class="rounded-xl border border-ota-border bg-ota-surface px-7 py-6 shadow-xl">
        <div class="grid grid-cols-12 gap-7">
            <div class="col-span-4 border-r border-ota-border pr-7">
                <h3 class="mb-3 text-xs font-bold text-ota-muted">{{ __('frontend.header.tour-mega-menu.category-label') }}</h3>
                <div class="space-y-1">
                    @foreach($menuCategories as $cat)
                        <a
                            href="{{ route('tour.index', ['locale' => $locale, 'category' => $cat->localizedSlug($locale)]) }}"
                            class="group flex items-center justify-between rounded-lg p-2.5 transition-colors hover:bg-ota-canvas focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                            role="menuitem"
                        >
                            <div>
                                <h4 class="text-sm font-bold text-ota-ink transition-colors group-hover:text-travel-primary">{{ $cat->name }}</h4>
                                <p class="mt-0.5 text-xs text-ota-muted">{{ $cat->active_tours_count }} {{ $locale === 'en' ? 'active tours' : ($locale === 'ms' ? 'lawatan aktif' : 'tour aktif') }}</p>
                            </div>
                            <x-tabler-chevron-right class="size-4 text-ota-muted transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-travel-primary" aria-hidden="true" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="col-span-8">
                <div class="mb-3.5 flex items-center justify-between">
                    <h3 class="text-xs font-bold text-ota-muted">{{ __('frontend.header.tour-mega-menu.recommendation-label') }}</h3>
                    <a href="{{ route('tour.index', ['locale' => $locale]) }}" class="inline-flex items-center gap-1 rounded-md text-xs font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary" role="menuitem">
                        <span>{{ __('frontend.header.tour-mega-menu.trailing-link') }}</span>
                        <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-5">
                    @foreach($menuFeaturedTours as $menuTour)
                        <x-ui.tour-image-card :tour="$menuTour" :locale="$locale" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
