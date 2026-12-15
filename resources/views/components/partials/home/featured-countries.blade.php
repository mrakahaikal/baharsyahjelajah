@props(['countries', 'locale' => app()->getLocale()])

@if($countries->isNotEmpty())
    <section class="bg-ota-surface py-12 sm:py-16" aria-labelledby="featured-countries-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 id="featured-countries-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">
                        {{ __('country.home.title') }}
                    </h2>
                    <p class="mt-1.5 text-sm leading-6 text-ota-body">
                        {{ __('country.home.subtitle') }}
                    </p>
                </div>
                <a
                    href="{{ route('country.index', ['locale' => $locale]) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-travel-primary transition-colors hover:text-travel-primary-hover focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                >
                    <span>{{ __('country.home.view_all') }}</span>
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:grid-rows-2">
                @foreach($countries as $country)
                    <x-ui.country-bento-card :$country :$locale :is-large="$loop->first" />
                @endforeach
            </div>
        </div>
    </section>
@endif
