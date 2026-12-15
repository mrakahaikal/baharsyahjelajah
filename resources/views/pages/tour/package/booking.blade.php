@php
    $locale = app()->getLocale();
    $seoTitle = __('frontend.tour.booking.seo_title', ['package' => $package->name, 'brand' => config('app.name')]);
    $seoDescription = __('frontend.tour.booking.seo_description', ['package' => $package->name]);
@endphp

<x-layouts::app :title="$seoTitle" :meta-description="$seoDescription" robots="noindex, follow" :show-floating-whatsapp="false" :$canonicalUrl :$alternateUrls breadcrumb-name="tour.package.booking" :breadcrumb-parameters="[$locale, $tour, $package]">
    <article class="bg-ota-canvas">
        <header class="border-b border-ota-border bg-ota-surface">
            <div class="mx-auto max-w-7xl px-4 pt-4 pb-7 sm:px-6 sm:pt-5 sm:pb-9 lg:px-8">
                <x-ui.breadcrumbs name="tour.package.booking" :parameters="[$locale, $tour, $package]" class="mb-4" />

                <div class="max-w-3xl">
                    <h1 class="text-2xl font-extrabold tracking-tight text-balance text-ota-ink sm:text-3xl">
                        {{ __('frontend.tour.booking.title') }}
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-ota-body sm:text-base">
                        {{ __('frontend.tour.booking.description') }}
                    </p>
                </div>
            </div>
        </header>

        <section class="py-8 sm:py-10" aria-label="{{ __('frontend.tour.booking.form_label') }}">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <livewire:tour-booking-form :$package :$initialTierId :$initialPax />
            </div>
        </section>
    </article>
</x-layouts::app>
