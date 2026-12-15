@php
    $locale = app()->getLocale();
@endphp

<x-layouts::app
    seo-page="home"
    :title="__('home.seo.title')"
    :meta-description="__('home.seo.description')"
    :show-floating-whatsapp="false"
    :$schemaJson
    :$canonicalUrl
    :$alternateUrls>
    <x-partials.home.hero-section :$locale :$heroBanners />
    <livewire:partials.home.search-panel :$locale />

    <section class="border-b border-ota-border bg-ota-surface pt-8 pb-6 sm:pt-10" aria-label="{{ __('home.hero.eyebrow') }}">
        <div class="mx-auto grid max-w-7xl gap-4 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:gap-6 lg:px-8">
            @foreach(__('home.trust') as $item)
                <div class="flex min-w-0 items-start gap-2.5">
                    @if($loop->index === 0)
                        <x-tabler-route class="mt-0.5 size-4.5 shrink-0 text-travel-primary" aria-hidden="true" />
                    @elseif($loop->index === 1)
                        <x-tabler-receipt class="mt-0.5 size-4.5 shrink-0 text-travel-secondary" aria-hidden="true" />
                    @elseif($loop->index === 2)
                        <x-tabler-moon-stars class="mt-0.5 size-4.5 shrink-0 text-travel-primary" aria-hidden="true" />
                    @else
                        <x-tabler-headset class="mt-0.5 size-4.5 shrink-0 text-travel-secondary" aria-hidden="true" />
                    @endif
                    <div class="min-w-0">
                        <h2 class="text-xs font-extrabold text-ota-ink sm:text-sm">{{ $item['title'] }}</h2>
                        <p class="mt-0.5 text-xs leading-5 text-ota-muted">{{ $item['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-ota-canvas py-12 sm:py-16" aria-labelledby="featured-tours-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 id="featured-tours-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('home.featured.title') }}</h2>
                    <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('home.featured.subtitle') }}</p>
                </div>
                <a
                    href="{{ route('tour.index', ['locale' => $locale]) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-travel-primary transition-colors hover:text-travel-primary-hover focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                >
                    <span>{{ __('home.featured.view_all') }}</span>
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                </a>
            </div>

            @if($featuredTours->isNotEmpty())
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($featuredTours as $tour)
                        <x-ui.tour-card :$tour :$locale />
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-xl border border-ota-border bg-ota-surface px-6 py-10 text-center">
                    <h3 class="text-sm font-bold text-ota-ink">{{ __('frontend.featured_tour.empty.title') }}</h3>
                    <p class="mt-1.5 text-xs text-ota-muted">{{ __('frontend.featured_tour.empty.subtitle') }}</p>
                </div>
            @endif
        </div>
    </section>

    <x-partials.home.featured-countries :countries="$featuredCountries" :$locale />

    <x-partials.home.featured-vehicles :vehicles="$featuredVehicles" :$locale />

    @if($promoBanner)
        <x-partials.home.promo-banner :banner="$promoBanner" :$locale />
    @endif

    <section class="border-y border-ota-border border-t-2 border-t-umrah-gold-bright bg-ota-surface py-12 sm:py-16" aria-labelledby="featured-umrah-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 id="featured-umrah-heading" class="inline-flex items-center gap-2 text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">
                        <x-tabler-building-mosque class="size-5 shrink-0 text-umrah-gold-text" aria-hidden="true" />
                        <span>{{ __('home.umrah.title') }}</span>
                    </h2>
                    <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('home.umrah.subtitle') }}</p>
                </div>
                <a
                    href="{{ route('umroh.index', ['locale' => $locale]) }}"
                    class="inline-flex w-fit shrink-0 items-center gap-1.5 rounded-lg bg-umrah-gold-bright px-4 py-2 text-xs font-bold text-umrah-primary transition-opacity hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-umrah-gold-bright"
                >
                    <span>{{ __('home.umrah.view_all') }}</span>
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                </a>
            </div>

            @if($featuredUmrahPackages->isNotEmpty())
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($featuredUmrahPackages as $package)
                        <x-ui.umrah-package-card :$package :$locale :$whatsappNumber />
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-xl border border-ota-border bg-ota-canvas px-6 py-8 text-sm leading-6 text-ota-muted">
                    {{ __('home.umrah.empty') }}
                </div>
            @endif
        </div>
    </section>

    <x-partials.home.featured-visa-services :services="$featuredVisaServices" :$locale />

    @if($testimonials->isNotEmpty())
        <section class="border-t border-ota-border bg-ota-canvas py-12 sm:py-16" aria-labelledby="testimonials-heading">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <h2 id="testimonials-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('home.testimonials.title') }}</h2>
                        <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('home.testimonials.subtitle') }}</p>
                    </div>
                    @if($testimonials->count() >= 3)
                        <div class="hidden gap-2 sm:flex">
                            <button type="button" aria-label="{{ __('home.testimonials.previous') }}" class="swiper-button-prev static! m-0! grid! size-9! place-items-center rounded-lg border border-ota-border bg-ota-surface text-ota-ink! hover:border-travel-primary after:text-xs! after:font-bold!" />
                            <button type="button" aria-label="{{ __('home.testimonials.next') }}" class="swiper-button-next static! m-0! grid! size-9! place-items-center rounded-lg border border-ota-border bg-ota-surface text-ota-ink! hover:border-travel-primary after:text-xs! after:font-bold!" />
                        </div>
                    @endif
                </div>

                @if($testimonials->count() === 1)
                    @php $singleTestimonial = $testimonials->first(); @endphp
                    <figure class="mx-auto mt-8 max-w-3xl rounded-xl border border-ota-border bg-ota-surface p-7 text-center sm:p-8">
                        <x-tabler-quote class="mx-auto size-6 text-travel-primary/40" aria-hidden="true" />
                        <blockquote class="mt-3 text-pretty text-base font-medium leading-7 text-ota-ink sm:text-lg">
                            “{{ $singleTestimonial->content }}”
                        </blockquote>
                        <figcaption class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs text-ota-muted">
                            <span class="font-bold text-ota-ink">{{ $singleTestimonial->reviewer_name }}</span>
                            @if($singleTestimonial->reviewer_country)
                                <span>·</span>
                                <span>{{ $singleTestimonial->reviewer_country }}</span>
                            @endif
                            <span>·</span>
                            <span class="font-bold text-amber-600" aria-label="{{ $singleTestimonial->rating }} / 5">{{ $singleTestimonial->rating }}/5</span>
                        </figcaption>
                    </figure>
                @elseif($testimonials->count() === 2)
                    <div class="mt-8 grid gap-5 md:grid-cols-2">
                        @foreach($testimonials as $testimonial)
                            <figure class="flex h-full flex-col rounded-xl border border-ota-border bg-ota-surface p-6">
                                <div class="text-xs font-bold tracking-wider text-amber-500" aria-label="{{ $testimonial->rating }} / 5">{{ $testimonial->stars }}</div>
                                <blockquote class="mt-4 flex-1 text-pretty text-sm leading-6 text-ota-body sm:text-base">“{{ $testimonial->content }}”</blockquote>
                                <figcaption class="mt-5 border-t border-ota-border pt-4">
                                    <p class="text-sm font-bold text-ota-ink">{{ $testimonial->reviewer_name }}</p>
                                    @if($testimonial->reviewer_country)
                                        <p class="mt-0.5 text-xs text-ota-muted">{{ $testimonial->reviewer_country }}</p>
                                    @endif
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @else
                    <div class="swiper js-testimonial-swiper mt-8 pb-10">
                        <div class="swiper-wrapper">
                            @foreach($testimonials as $testimonial)
                                <div class="swiper-slide h-auto">
                                    <figure class="flex h-full flex-col rounded-xl border border-ota-border bg-ota-surface p-6">
                                        <div class="text-xs font-bold tracking-wider text-amber-500" aria-label="{{ $testimonial->rating }} / 5">{{ $testimonial->stars }}</div>
                                        <blockquote class="mt-4 flex-1 text-pretty text-sm leading-6 text-ota-body">“{{ $testimonial->content }}”</blockquote>
                                        <figcaption class="mt-5 border-t border-ota-border pt-4">
                                            <p class="text-sm font-bold text-ota-ink">{{ $testimonial->reviewer_name }}</p>
                                            @if($testimonial->reviewer_country)
                                                <p class="mt-0.5 text-xs text-ota-muted">{{ $testimonial->reviewer_country }}</p>
                                            @endif
                                        </figcaption>
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination text-travel-primary"></div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <x-partials.home.featured-articles :posts="$latestPosts" :$locale />

    <x-partials.home.faq-section :$faqs />
</x-layouts::app>
