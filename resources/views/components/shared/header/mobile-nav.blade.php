@props(['locale', 'localeUrls' => [], 'navLinks', 'menuCategories', 'contactUrl', 'languages', 'currencies', 'currentCurrency'])

@php
    $isUmrah = request()->routeIs('umroh.*');
    $activeLinkClass = $isUmrah ? 'bg-umrah-gold-tint text-umrah-primary' : 'bg-travel-tint text-travel-primary';
    $activeIconClass = $isUmrah ? 'text-umrah-gold-text' : 'text-travel-primary';
    $activeChipClass = $isUmrah ? 'bg-umrah-gold-tint border-umrah-gold-bright/50 text-umrah-primary font-bold' : 'bg-travel-tint border-travel-primary/30 text-travel-primary font-bold';
@endphp

<div id="mobile-navigation" x-show="mobileMenuOpen" x-collapse x-cloak class="max-h-[calc(100dvh-4.5rem)] overflow-y-auto rounded-b-xl border-t border-ota-border bg-ota-surface shadow-lg md:hidden">
    <div class="space-y-4 px-4 pb-6 pt-3">
        <nav class="grid grid-cols-2 gap-2" aria-label="Mobile Navigation">
            @foreach($navLinks as $link)
                @php $isActive = request()->routeIs($link['match']); @endphp
                <a
                    href="{{ route($link['route'], ['locale' => $locale]) }}"
                    class="flex items-center gap-2 rounded-lg px-3.5 py-3 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary {{ $isActive ? $activeLinkClass : 'bg-ota-canvas text-ota-ink hover:bg-ota-subtle' }}"
                    @if($isActive) aria-current="page" @endif
                >
                    @if($link['icon'] === 'car')
                        <x-tabler-car class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-travel-primary' }}" aria-hidden="true" />
                    @elseif($link['icon'] === 'map')
                        <x-tabler-map class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-travel-primary' }}" aria-hidden="true" />
                    @elseif($link['icon'] === 'globe')
                        <x-tabler-world class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-travel-primary' }}" aria-hidden="true" />
                    @elseif($link['icon'] === 'moon')
                        <x-tabler-building-mosque class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-umrah-gold-text' }}" aria-hidden="true" />
                    @elseif($link['icon'] === 'badge')
                        <x-tabler-e-passport class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-travel-secondary' }}" aria-hidden="true" />
                    @elseif($link['icon'] === 'bag')
                        <x-tabler-shopping-bag class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-travel-primary' }}" aria-hidden="true" />
                    @else
                        <x-tabler-file-text class="size-4 shrink-0 {{ $isActive ? $activeIconClass : 'text-travel-primary' }}" aria-hidden="true" />
                    @endif
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="space-y-4 border-t border-ota-border pt-4">
            @if($menuCategories->isNotEmpty())
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-bold text-ota-muted">{{ __('frontend.mobile_nav.tour_categories') }}</span>
                    <div class="grid grid-cols-1 gap-1.5">
                        @foreach($menuCategories as $cat)
                            <a
                                href="{{ route('tour.index', ['locale' => $locale, 'category' => $cat->localizedSlug($locale)]) }}"
                                class="flex items-center justify-between rounded-lg bg-ota-canvas px-3.5 py-2.5 text-sm font-semibold text-ota-ink transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                            >
                                <span>{{ $cat->name }}</span>
                                <span class="text-xs font-medium text-ota-muted">{{ $cat->active_tours_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex flex-col gap-2">
                <span class="text-xs font-bold text-ota-muted">{{ __('frontend.header.switchers.language') }}</span>
                <div class="flex flex-wrap gap-2">
                    @foreach($languages as $code => $language)
                        @php $isCurrent = $locale === $code; @endphp
                        <a
                            href="{{ $localeUrls[$code] ?? route(Route::currentRouteName() ?? 'home', array_merge(Route::current()?->parameters() ?? [], ['locale' => $code])) }}"
                            class="inline-flex min-h-10 items-center gap-2 rounded-lg border px-3 text-xs font-semibold transition-colors {{ $isCurrent ? $activeChipClass : 'border-ota-border bg-ota-canvas text-ota-body hover:bg-ota-subtle' }}"
                            @if($isCurrent) aria-current="page" @endif
                        >
                            <img src="{{ $language['flag'] }}" alt="" width="28" height="20" class="h-4.5 w-6.5 rounded-xs border border-ota-border object-cover" aria-hidden="true">
                            <span>{{ $language['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-xs font-bold text-ota-muted">{{ __('frontend.header.switchers.currency') }}</span>
                <div class="flex flex-wrap gap-2">
                    @foreach($currencies as $code => $label)
                        @php $isCurrent = $currentCurrency === $code; @endphp
                        <a
                            href="{{ route('set.currency', ['currency' => $code]) }}"
                            class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border px-3 text-xs font-semibold transition-colors {{ $isCurrent ? $activeChipClass : 'border-ota-border bg-ota-canvas text-ota-body hover:bg-ota-subtle' }}"
                            @if($isCurrent) aria-current="true" @endif
                        >
                            <span>{{ $label }}</span>
                            <span class="text-[10px] opacity-70">{{ $code }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pt-1">
            <a
                href="{{ $contactUrl }}"
                class="flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-bold transition-colors {{ $isUmrah ? 'bg-umrah-gold-bright text-umrah-primary hover:opacity-90' : 'bg-travel-primary text-white hover:bg-travel-primary-hover' }}"
            >
                {{ __('frontend.footer.contact') }}
            </a>
        </div>
    </div>
</div>
