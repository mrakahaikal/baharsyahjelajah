@props(['services', 'locale'])

<section class="border-t border-ota-border bg-ota-canvas py-12 sm:py-16" aria-labelledby="featured-visa-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <h2 id="featured-visa-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('visa.home.title') }}</h2>
                <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('visa.home.subtitle') }}</p>
            </div>

            <a
                href="{{ route('visa.index', ['locale' => $locale]) }}"
                class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-travel-secondary transition-opacity hover:opacity-80 focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-secondary"
            >
                <span>{{ __('visa.home.view_all') }}</span>
                <x-tabler-arrow-right class="size-4" aria-hidden="true" />
            </a>
        </div>

        @if($services->isNotEmpty())
            <div class="mt-8 grid gap-5 xl:grid-cols-2">
                @foreach($services as $service)
                    <x-ui.visa-service-card :$service :$locale />
                @endforeach
            </div>
        @else
            <div class="mt-8 flex flex-col gap-4 rounded-xl border border-ota-border bg-ota-surface p-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="max-w-2xl text-sm leading-6 text-ota-body">{{ __('visa.home.empty') }}</p>
                <a href="{{ route('visa.index', ['locale' => $locale]) }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-travel-secondary hover:opacity-80 focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-secondary">
                    <span>{{ __('visa.home.consult') }}</span>
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                </a>
            </div>
        @endif
    </div>
</section>
