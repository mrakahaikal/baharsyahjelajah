@props(['locale', 'heroBanners' => collect()])

@php
    $slides = collect();

    if ($heroBanners instanceof \Illuminate\Support\Collection && $heroBanners->isNotEmpty()) {
        foreach ($heroBanners as $banner) {
            $ctaUrl = $banner->ctaUrl($locale);
            $hasValidCta = filled($ctaUrl);

            $slides->push([
                'id' => $banner->id,
                'imageUrl' => $banner->image_url ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=85',
                'title' => filled($banner->title) ? $banner->title : __('home.hero.title'),
                'subtitle' => filled($banner->subtitle) ? $banner->subtitle : __('home.hero.subtitle'),
                'primaryCtaUrl' => $hasValidCta ? $ctaUrl : '#search-panel',
                'primaryCtaLabel' => $hasValidCta && filled($banner->cta_label)
                    ? $banner->cta_label
                    : __('home.hero.search'),
                'opensInNewTab' => $hasValidCta && $banner->opensCtaInNewTab(),
            ]);
        }
    } else {
        $slides->push([
            'id' => 'default',
            'imageUrl' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=85',
            'title' => __('home.hero.title'),
            'subtitle' => __('home.hero.subtitle'),
            'primaryCtaUrl' => '#search-panel',
            'primaryCtaLabel' => __('home.hero.search'),
            'opensInNewTab' => false,
        ]);
    }

    $slideCount = $slides->count();
@endphp

<section
    class="group relative isolate min-h-[460px] overflow-hidden bg-ota-ink text-white sm:min-h-[500px] lg:min-h-[540px]"
    aria-labelledby="home-hero-heading"
    @if($slideCount > 1)
        x-data="{
            activeIndex: 0,
            total: {{ $slideCount }},
            timer: null,
            touchStartX: 0,
            touchEndX: 0,
            startAutoplay() {
                this.stopAutoplay();
                this.timer = setInterval(() => { this.nextSlide(); }, 6000);
            },
            stopAutoplay() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            nextSlide() {
                this.activeIndex = (this.activeIndex + 1) % this.total;
            },
            prevSlide() {
                this.activeIndex = (this.activeIndex - 1 + this.total) % this.total;
            },
            goToSlide(index) {
                this.activeIndex = index;
            },
            handleSwipe() {
                if (this.touchEndX < this.touchStartX - 40) { this.nextSlide(); }
                else if (this.touchEndX > this.touchStartX + 40) { this.prevSlide(); }
            }
        }"
        x-init="startAutoplay()"
        @mouseenter="stopAutoplay()"
        @mouseleave="startAutoplay()"
        @touchstart="touchStartX = $event.changedTouches[0].screenX"
        @touchend="touchEndX = $event.changedTouches[0].screenX; handleSwipe()"
    @endif
>
    @foreach($slides as $index => $slide)
        <div
            @if($slideCount > 1)
                x-show="activeIndex === {{ $index }}"
                x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 scale-105"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-500"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0"
            @endif
            class="absolute inset-0 h-full w-full"
            @if($slideCount > 1 && $index > 0) x-cloak @endif
        >
            <img
                src="{{ $slide['imageUrl'] }}"
                alt=""
                width="1800"
                height="1100"
                @if($index === 0) fetchpriority="high" @endif
                class="h-full w-full object-cover"
            >
        </div>
    @endforeach

    <div class="pointer-events-none absolute inset-0 bg-linear-to-r from-ota-ink/90 via-ota-ink/65 to-ota-ink/20"></div>
    <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-ota-ink/60 via-transparent to-transparent"></div>

    <div class="relative mx-auto flex min-h-[460px] max-w-7xl items-center px-4 pb-24 pt-16 sm:min-h-[500px] sm:px-6 lg:min-h-[540px] lg:px-8 lg:pb-28">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 rounded-md bg-white/15 px-2.5 py-1 text-xs font-semibold backdrop-blur-xs">
                <x-tabler-shield-check class="size-4" aria-hidden="true" />
                <span>{{ __('home.hero.eyebrow') }}</span>
            </span>

            @foreach($slides as $index => $slide)
                <div
                    @if($slideCount > 1)
                        x-show="activeIndex === {{ $index }}"
                        x-transition:enter="transition ease-out duration-500 delay-150"
                        x-transition:enter-start="opacity-0 translate-y-3"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0"
                    @endif
                    @if($slideCount > 1 && $index > 0) x-cloak @endif
                >
                    <h1 id="home-hero-heading" class="mt-4 max-w-2xl text-balance text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl lg:leading-[1.12]">
                        {{ $slide['title'] }}
                    </h1>

                    <p class="mt-3.5 max-w-xl text-pretty text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                        {{ $slide['subtitle'] }}
                    </p>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="{{ $slide['primaryCtaUrl'] }}"
                            @if($slide['opensInNewTab']) target="_blank" rel="noopener noreferrer" @endif
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-travel-primary px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        >
                            <span>{{ $slide['primaryCtaLabel'] }}</span>
                            <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                        </a>
                        <a
                            href="{{ route('contact.index', ['locale' => $locale]) }}"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur-xs transition-colors hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        >
                            <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                            <span>{{ __('home.hero.consult') }}</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if($slideCount > 1)
        <div class="pointer-events-none absolute inset-y-0 left-4 right-4 z-10 hidden items-center justify-between md:flex lg:left-8 lg:right-8">
            <button
                type="button"
                @click="prevSlide()"
                aria-label="Previous Banner"
                class="pointer-events-auto flex size-10 items-center justify-center rounded-full border border-white/20 bg-ota-ink/50 text-white backdrop-blur-xs transition-colors hover:border-white/50 hover:bg-ota-ink/80 focus-visible:outline-2 focus-visible:outline-white"
            >
                <x-tabler-chevron-left class="size-5" aria-hidden="true" />
            </button>
            <button
                type="button"
                @click="nextSlide()"
                aria-label="Next Banner"
                class="pointer-events-auto flex size-10 items-center justify-center rounded-full border border-white/20 bg-ota-ink/50 text-white backdrop-blur-xs transition-colors hover:border-white/50 hover:bg-ota-ink/80 focus-visible:outline-2 focus-visible:outline-white"
            >
                <x-tabler-chevron-right class="size-5" aria-hidden="true" />
            </button>
        </div>

        <div class="absolute bottom-20 left-1/2 z-10 flex -translate-x-1/2 items-center gap-2 rounded-full border border-white/15 bg-ota-ink/50 px-3 py-1.5 backdrop-blur-xs sm:bottom-22">
            @foreach($slides as $index => $slide)
                <button
                    type="button"
                    @click="goToSlide({{ $index }})"
                    :aria-label="'Slide ' + ({{ $index }} + 1)"
                    :class="activeIndex === {{ $index }} ? 'w-6 bg-travel-primary' : 'w-2.5 bg-white/50 hover:bg-white/80'"
                    class="h-2 rounded-full transition-all duration-300 focus-visible:outline-2 focus-visible:outline-white"
                ></button>
            @endforeach
        </div>
    @endif
</section>
