@props(['banner', 'locale'])

@php
    $ctaUrl = $banner->ctaUrl($locale);
    $opensInNewTab = $banner->opensCtaInNewTab();
@endphp

<section class="bg-ota-surface py-8" aria-labelledby="home-promo-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative isolate min-h-72 overflow-hidden rounded-2xl bg-ota-ink text-white sm:min-h-80">
            <img
                src="{{ $banner->image_url }}"
                alt=""
                width="1800"
                height="720"
                loading="lazy"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="pointer-events-none absolute inset-0 bg-linear-to-r from-ota-ink/90 via-ota-ink/70 to-ota-ink/20"></div>

            <div class="relative flex min-h-72 items-end px-6 py-8 sm:min-h-80 sm:items-center sm:px-10 sm:py-10">
                <div class="max-w-xl">
                    <h2 id="home-promo-heading" class="text-balance text-2xl font-extrabold leading-tight sm:text-3xl">
                        {{ $banner->title }}
                    </h2>
                    @if(filled($banner->subtitle))
                        <p class="mt-2.5 max-w-lg text-pretty text-sm leading-6 text-white/85 sm:text-base">
                            {{ $banner->subtitle }}
                        </p>
                    @endif
                    @if($ctaUrl && filled($banner->cta_label))
                        <a
                            href="{{ $ctaUrl }}"
                            @if($opensInNewTab) target="_blank" rel="noopener noreferrer" @endif
                            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-white px-5 py-2.5 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-canvas focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        >
                            <span>{{ $banner->cta_label }}</span>
                            <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
