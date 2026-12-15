@php
    $locale = app()->getLocale();
    $isUmrah = request()->routeIs('umroh.*');
    $contactUrl = route('contact.index', ['locale' => $locale]);
    $navLinks = [
        ['route' => 'transport.index', 'match' => 'transport.*', 'label' => __('frontend.nav.transport'), 'icon' => 'car'],
        ['route' => 'tour.index', 'match' => 'tour.*', 'label' => __('frontend.nav.tour'), 'icon' => 'map'],
        ['route' => 'country.index', 'match' => 'country.*', 'label' => __('frontend.nav.country'), 'icon' => 'globe'],
        ['route' => 'umroh.index', 'match' => 'umroh.*', 'label' => __('frontend.nav.umroh'), 'icon' => 'moon'],
        ['route' => 'visa.index', 'match' => 'visa.*', 'label' => __('frontend.nav.visa'), 'icon' => 'badge'],
        ['route' => 'blog.index', 'match' => 'blog.*', 'label' => __('frontend.nav.blog'), 'icon' => 'file'],
    ];
    $languages = [
        'id' => [
            'label' => __('frontend.header.switchers.languages.id'),
            'flag' => asset('images/flags/indonesia-flag.webp'),
        ],
        'ms' => [
            'label' => __('frontend.header.switchers.languages.ms'),
            'flag' => asset('images/flags/malaysia-flag.webp'),
        ],
        'en' => [
            'label' => __('frontend.header.switchers.languages.en'),
            'flag' => asset('images/flags/uk-flag.webp'),
        ],
    ];
    $currencies = collect(config('currencies.supported'))
        ->mapWithKeys(fn (array $metadata, string $code) => [
            $code => __("frontend.header.switchers.currencies.{$code}"),
        ])
        ->all();
    $currentCurrency = \App\Helpers\LocaleHelper::currency();

    $activeNavClass = $isUmrah
        ? 'bg-umrah-gold-tint text-umrah-primary font-bold'
        : 'bg-travel-tint text-travel-primary font-bold';
    $inactiveNavClass = $isUmrah
        ? 'text-ota-body hover:bg-ota-canvas hover:text-umrah-gold-text'
        : 'text-ota-body hover:bg-ota-canvas hover:text-travel-primary';
    $activeDropdownClass = $isUmrah
        ? 'bg-umrah-gold-tint text-umrah-primary'
        : 'bg-travel-tint text-travel-primary';
@endphp

<header
    class="sticky top-0 z-50 border-b border-ota-border bg-ota-surface"
    x-data="{ mobileMenuOpen: false, tourMenuOpen: false, countryMenuOpen: false }"
    x-init="$watch('mobileMenuOpen', value => document.body.classList.toggle('overflow-hidden', value))"
    @resize.window="if (window.innerWidth >= 768 && mobileMenuOpen) { mobileMenuOpen = false; document.body.classList.remove('overflow-hidden'); }"
    @mouseleave="tourMenuOpen = false; countryMenuOpen = false"
    @keydown.escape.window="tourMenuOpen = false; countryMenuOpen = false; mobileMenuOpen = false"
>
    @if($isUmrah)
        <div class="h-[2px] w-full bg-umrah-gold-bright"></div>
    @endif

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4 sm:h-[72px]">
            <a href="{{ route('home', ['locale' => $locale]) }}" class="flex shrink-0 items-center gap-2 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary" aria-label="Baharsyah Jelajah Home">
                <x-shared::application-logo />
            </a>

            <nav class="hidden items-center gap-1.5 md:flex lg:gap-2" aria-label="Main Navigation">
                @foreach($navLinks as $link)
                    @php $isActive = request()->routeIs($link['match']); @endphp
                    @if($link['route'] === 'tour.index')
                        <div class="relative inline-flex items-center py-2" @mouseenter="tourMenuOpen = true; countryMenuOpen = false" @focusin="tourMenuOpen = true; countryMenuOpen = false">
                            <a
                                href="{{ route($link['route'], ['locale' => $locale]) }}"
                                class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary {{ $isActive ? $activeNavClass : $inactiveNavClass }}"
                                aria-haspopup="true"
                                aria-controls="tour-mega-menu"
                                x-bind:aria-expanded="tourMenuOpen.toString()"
                                @if($isActive) aria-current="page" @endif
                            >
                                <span>{{ $link['label'] }}</span>
                                <x-tabler-chevron-down class="size-3.5 text-ota-muted transition-transform duration-200" x-bind:class="{ 'rotate-180': tourMenuOpen }" aria-hidden="true" />
                            </a>
                        </div>
                    @elseif($link['route'] === 'country.index')
                        <div class="relative inline-flex items-center py-2" @mouseenter="countryMenuOpen = true; tourMenuOpen = false" @focusin="countryMenuOpen = true; tourMenuOpen = false">
                            <a
                                href="{{ route($link['route'], ['locale' => $locale]) }}"
                                class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary {{ $isActive ? $activeNavClass : $inactiveNavClass }}"
                                aria-haspopup="true"
                                aria-controls="country-mega-menu"
                                x-bind:aria-expanded="countryMenuOpen.toString()"
                                @if($isActive) aria-current="page" @endif
                            >
                                <span>{{ $link['label'] }}</span>
                                <x-tabler-chevron-down class="size-3.5 text-ota-muted transition-transform duration-200" x-bind:class="{ 'rotate-180': countryMenuOpen }" aria-hidden="true" />
                            </a>
                        </div>
                    @else
                        <a
                            href="{{ route($link['route'], ['locale' => $locale]) }}"
                            class="inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary {{ $isActive ? $activeNavClass : $inactiveNavClass }}"
                            @if($isActive) aria-current="page" @endif
                        >
                            {{ $link['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <div class="hidden items-center gap-1 rounded-lg border border-ota-border bg-ota-canvas p-1 lg:flex" x-data="{ switcherOpen: null }" @click.outside="switcherOpen = null" @keydown.escape.window="switcherOpen = null">
                    <div class="relative">
                        <button
                            type="button"
                            @click="switcherOpen = switcherOpen === 'language' ? null : 'language'"
                            class="flex min-h-9 items-center gap-2 rounded-md px-2.5 text-xs font-bold uppercase text-ota-ink transition-colors hover:bg-ota-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                            aria-label="{{ __('frontend.header.switchers.language_current', ['language' => $languages[$locale]['label']]) }}"
                            aria-haspopup="true"
                            aria-controls="language-switcher"
                            x-bind:aria-expanded="(switcherOpen === 'language').toString()"
                        >
                            <img src="{{ $languages[$locale]['flag'] }}" alt="" width="28" height="20" class="h-4.5 w-6.5 rounded-xs border border-ota-border object-cover" aria-hidden="true">
                            <span>{{ strtoupper($locale) }}</span>
                            <x-tabler-chevron-down class="size-3.5 text-ota-muted transition-transform duration-200" x-bind:class="{ 'rotate-180': switcherOpen === 'language' }" aria-hidden="true" />
                        </button>

                        <div id="language-switcher" x-show="switcherOpen === 'language'" x-cloak x-transition.origin.top.right class="absolute right-0 top-full z-60 mt-2 w-56 rounded-xl border border-ota-border bg-ota-surface p-1.5 shadow-lg" aria-label="{{ __('frontend.header.switchers.language') }}">
                            @foreach($languages as $code => $language)
                                @php $isCurrent = $locale === $code; @endphp
                                <a
                                    href="{{ $localeUrls[$code] ?? route(Route::currentRouteName() ?? 'home', array_merge(Route::current()?->parameters() ?? [], ['locale' => $code])) }}"
                                    class="flex min-h-10 items-center gap-3 rounded-lg px-3 text-sm font-semibold transition-colors {{ $isCurrent ? $activeDropdownClass : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}"
                                    @if($isCurrent) aria-current="page" @endif
                                >
                                    <img src="{{ $language['flag'] }}" alt="" width="28" height="20" class="h-4.5 w-6.5 shrink-0 rounded-xs border border-ota-border object-cover" aria-hidden="true">
                                    <span class="min-w-0 flex-1">{{ $language['label'] }}</span>
                                    <span class="text-[10px] font-bold uppercase text-ota-muted">{{ $code }}</span>
                                    @if($isCurrent)
                                        <x-tabler-check class="size-4 shrink-0" aria-hidden="true" />
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <span class="h-4 w-px bg-ota-border" aria-hidden="true"></span>

                    <div class="relative">
                        <button
                            type="button"
                            @click="switcherOpen = switcherOpen === 'currency' ? null : 'currency'"
                            class="flex min-h-9 items-center gap-1.5 rounded-md px-2.5 text-xs font-bold text-ota-ink transition-colors hover:bg-ota-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                            aria-label="{{ __('frontend.header.switchers.currency_current', ['currency' => $currentCurrency]) }}"
                            aria-haspopup="true"
                            aria-controls="currency-switcher"
                            x-bind:aria-expanded="(switcherOpen === 'currency').toString()"
                        >
                            <x-tabler-coin class="size-4 text-ota-muted" aria-hidden="true" />
                            <span>{{ $currentCurrency }}</span>
                            <x-tabler-chevron-down class="size-3.5 text-ota-muted transition-transform duration-200" x-bind:class="{ 'rotate-180': switcherOpen === 'currency' }" aria-hidden="true" />
                        </button>

                        <div id="currency-switcher" x-show="switcherOpen === 'currency'" x-cloak x-transition.origin.top.right class="absolute right-0 top-full z-60 mt-2 max-h-[min(32rem,calc(100vh-7rem))] w-64 overflow-y-auto rounded-xl border border-ota-border bg-ota-surface p-1.5 shadow-lg" aria-label="{{ __('frontend.header.switchers.currency') }}">
                            @foreach($currencies as $code => $label)
                                @php $isCurrent = $currentCurrency === $code; @endphp
                                <a
                                    href="{{ route('set.currency', ['currency' => $code]) }}"
                                    class="flex min-h-10 items-center justify-between gap-3 rounded-lg px-3 text-sm font-semibold transition-colors {{ $isCurrent ? $activeDropdownClass : 'text-ota-body hover:bg-ota-canvas hover:text-ota-ink' }}"
                                    @if($isCurrent) aria-current="true" @endif
                                >
                                    <span>{{ $label }}</span>
                                    <span class="inline-flex items-center gap-2 text-xs font-bold">
                                        {{ $code }}
                                        @if($isCurrent)
                                            <x-tabler-check class="size-4" aria-hidden="true" />
                                        @endif
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a
                    href="{{ $contactUrl }}"
                    class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary {{ $isUmrah ? 'bg-umrah-gold-bright text-umrah-primary hover:opacity-90' : 'bg-travel-primary text-white hover:bg-travel-primary-hover' }}"
                >
                    {{ __('frontend.footer.contact') }}
                </a>
            </div>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="rounded-lg p-2 text-ota-ink transition-colors hover:bg-ota-canvas md:hidden"
                aria-label="Toggle Menu"
                :aria-expanded="mobileMenuOpen"
            >
                <x-tabler-menu-2 x-show="!mobileMenuOpen" class="size-6" aria-hidden="true" />
                <x-tabler-x x-show="mobileMenuOpen" x-cloak class="size-6" aria-hidden="true" />
            </button>
        </div>

        <x-shared.header.tour-mega-menu :$locale :$menuCategories :$menuFeaturedTours />
        <x-shared.header.country-mega-menu :$locale :$menuCountries :$menuDestinations />
    </div>

    <x-shared::header.mobile-nav :$locale :$localeUrls :$navLinks :$menuCategories :$contactUrl :$languages :$currencies :$currentCurrency />
</header>
