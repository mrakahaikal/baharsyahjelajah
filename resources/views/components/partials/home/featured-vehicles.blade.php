@props(['vehicles', 'locale'])

<section class="border-t border-ota-border bg-ota-canvas py-12 sm:py-16" aria-labelledby="featured-vehicles-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <h2 id="featured-vehicles-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('transport.home.title') }}</h2>
                <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('transport.home.subtitle') }}</p>
            </div>
            <a
                href="{{ route('transport.index', ['locale' => $locale]) }}"
                class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-travel-primary transition-colors hover:text-travel-primary-hover focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
            >
                <span>{{ __('transport.home.view_all') }}</span>
                <x-tabler-arrow-right class="size-4" aria-hidden="true" />
            </a>
        </div>

        @if($vehicles->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($vehicles as $vehicle)
                    <x-ui.vehicle-card :$vehicle :$locale compact />
                @endforeach
            </div>
        @else
            <div class="mt-8 rounded-xl border border-ota-border bg-ota-surface px-6 py-8 text-sm text-ota-muted">{{ __('transport.index.empty_text') }}</div>
        @endif
    </div>
</section>
