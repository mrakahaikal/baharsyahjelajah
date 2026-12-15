@props([
    'package',
    'locale' => app()->getLocale(),
    'whatsappNumber' => '',
    'dark' => false,
])

@php
    $departure = $package->upcomingDepartures->first();
    $isLimited = $departure && ($departure->status === 'nearly_full' || $departure->quota_sisa <= 10);
    $detailUrl = route('umroh.show', [
        'locale' => $locale,
        'umrah' => $package->localizedSlug($locale),
    ]);
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-xl border border-ota-border bg-ota-surface text-ota-ink shadow-2xs transition-shadow duration-200 hover:shadow-md']) }}>
    <div class="h-1 w-full bg-umrah-gold-bright"></div>

    <a href="{{ $detailUrl }}" class="relative block aspect-[16/10] overflow-hidden bg-umrah-primary focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-umrah-gold-bright">
        <img src="{{ $package->thumbnail_url }}" alt="{{ $package->name }}" width="720" height="450" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent"></div>
        <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-md bg-umrah-primary/80 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-xs">
            <x-tabler-building-mosque class="size-3.5 text-umrah-gold-bright" aria-hidden="true" />
            <span>{{ __('umrah.card.days', ['count' => $package->duration_days]) }}</span>
        </span>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-md bg-umrah-gold-tint px-2.5 py-0.5 text-[11px] font-bold text-umrah-gold-text">
                {{ __('umrah.types.'.$package->package_type) }}
            </span>

            @if($departure)
                <span class="rounded-md px-2 py-0.5 text-[11px] font-bold {{ $isLimited ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                    {{ $isLimited ? __('umrah.card.limited') : __('umrah.card.available') }}
                </span>
            @endif
        </div>

        <h3 class="mt-2.5 line-clamp-2 text-base font-extrabold leading-snug text-ota-ink">
            <a href="{{ $detailUrl }}" class="transition-colors hover:text-umrah-gold-text focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-umrah-gold-bright">
                {{ $package->name }}
            </a>
        </h3>

        <dl class="mt-3.5 space-y-2 rounded-lg bg-ota-canvas p-3 text-xs text-ota-body">
            <div class="flex items-center justify-between gap-3">
                <dt class="inline-flex items-center gap-1.5 text-ota-muted">
                    <x-tabler-calendar-event class="size-4 shrink-0 text-umrah-gold-text" aria-hidden="true" />
                    <span>{{ __('umrah.card.departure') }}</span>
                </dt>
                <dd class="text-right font-bold text-ota-ink">
                    @if($package->package_type === 'private')
                        {{ __('umrah.card.private_departure') }}
                    @elseif($departure)
                        <time datetime="{{ $departure->departure_date->toDateString() }}">{{ $departure->departure_date->translatedFormat('d M Y') }}</time>
                    @else
                        {{ __('umrah.card.no_departure') }}
                    @endif
                </dd>
            </div>

            @if($package->hotel_makkah)
                <div class="flex items-center justify-between gap-3">
                    <dt class="inline-flex items-center gap-1.5 text-ota-muted">
                        <x-tabler-bed class="size-4 shrink-0 text-umrah-gold-text" aria-hidden="true" />
                        <span>{{ __('umrah.card.hotel') }}</span>
                    </dt>
                    <dd class="line-clamp-1 text-right font-semibold text-ota-ink">{{ $package->hotel_makkah }}</dd>
                </div>
            @elseif($package->airline)
                <div class="flex items-center justify-between gap-3">
                    <dt class="inline-flex items-center gap-1.5 text-ota-muted">
                        <x-tabler-plane-departure class="size-4 shrink-0 text-umrah-gold-text" aria-hidden="true" />
                        <span>{{ __('umrah.card.airline') }}</span>
                    </dt>
                    <dd class="line-clamp-1 text-right font-semibold text-ota-ink">{{ $package->airline }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-auto flex items-center justify-between gap-3 border-t border-ota-border pt-4">
            <div>
                <p class="text-[11px] text-ota-muted">{{ __('umrah.card.start_from') }}</p>
                <p class="tabular-nums text-lg font-extrabold text-umrah-primary">{{ $package->formatted_price }}</p>
            </div>

            <a
                href="{{ $detailUrl }}"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-umrah-gold-bright px-3.5 py-2 text-xs font-bold text-umrah-primary transition-opacity hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-umrah-gold-bright"
            >
                <span>{{ __('umrah.card.details') }}</span>
                <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
            </a>
        </div>
    </div>
</article>
