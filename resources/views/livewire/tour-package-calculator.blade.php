@php($validPax = ctype_digit($pax) && (int) $pax >= 1 && (int) $pax <= 1000)

<div class="sticky top-32 overflow-hidden rounded-xl border border-ota-border border-t-2 border-t-travel-primary bg-ota-surface shadow-sm">
    <div class="border-b border-ota-border p-5">
        <h2 class="text-base font-extrabold text-ota-ink">{{ __('frontend.tour.package.calculator.title') }}</h2>
        <p class="mt-1 text-xs leading-5 text-ota-body">{{ __('frontend.tour.package.calculator.description') }}</p>
    </div>

    <div class="grid gap-4 p-5">
        @if($this->package->tiers->isNotEmpty())
            <label class="grid gap-1.5 text-xs font-bold text-ota-ink">
                <span>{{ __('frontend.tour.package.calculator.tier_label') }}</span>
                <div class="relative">
                    <select wire:model.live="selectedTierId" class="w-full appearance-none rounded-lg border border-ota-border bg-ota-canvas/60 py-2.5 pl-3.5 pr-10 text-sm font-semibold text-ota-ink transition-colors focus:border-travel-primary focus:bg-white focus:outline-none">
                        @foreach($this->package->tiers as $tier)
                            <option value="{{ $tier->id }}">{{ $tier->name }}</option>
                        @endforeach
                    </select>
                    <x-tabler-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-ota-muted" aria-hidden="true" />
                </div>
            </label>
        @endif

        <label class="grid gap-1.5 text-xs font-bold text-ota-ink">
            <span>{{ __('frontend.tour.package.calculator.pax_label') }}</span>
            <div class="relative">
                <x-tabler-users class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ota-muted" aria-hidden="true" />
                <input wire:model.live.debounce.400ms="pax" type="number" min="1" max="1000" inputmode="numeric" class="w-full rounded-lg border bg-ota-canvas/60 py-2.5 pl-9 pr-3 text-sm font-semibold text-ota-ink transition-colors focus:bg-white focus:outline-none {{ $validPax ? 'border-ota-border focus:border-travel-primary' : 'border-red-300 focus:border-red-500' }}">
            </div>
            @unless($validPax)
                <span class="text-xs font-semibold text-red-600">{{ __('frontend.tour.package.calculator.pax_error') }}</span>
            @endunless
        </label>
    </div>

    <div class="border-t border-ota-border bg-ota-canvas p-5" wire:loading.class="opacity-60">
        @if($validPax && $this->selectedPriceTier)
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.package.calculator.per_person') }}</p>
                    <p class="tabular-nums mt-0.5 text-2xl font-extrabold text-travel-primary">{{ $this->selectedPriceTier->formatted_price }}</p>
                </div>
                <x-tabler-calculator class="size-5 shrink-0 text-travel-primary" aria-hidden="true" />
            </div>
            <div class="mt-3.5 flex items-end justify-between gap-4 border-t border-ota-border pt-3.5">
                <div>
                    <p class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.package.calculator.estimated_total') }}</p>
                    <p class="tabular-nums mt-0.5 text-lg font-extrabold text-ota-ink">{{ $this->formattedTotal }}</p>
                </div>
                <span class="text-xs font-medium text-ota-muted">{{ __('frontend.tour.package.calculator.for_pax', ['count' => (int) $pax]) }}</span>
            </div>
            <p class="mt-3 text-xs leading-5 text-ota-muted">{{ __('frontend.tour.package.calculator.estimate_note') }}</p>
        @elseif($validPax)
            <div class="flex items-start gap-2.5">
                <x-tabler-message-2 class="mt-0.5 size-5 shrink-0 text-travel-primary" aria-hidden="true" />
                <p class="text-xs leading-5 text-ota-body">{{ __('frontend.tour.package.calculator.price_unavailable') }}</p>
            </div>
        @endif

        @if($this->bookingUrl)
            <a
                href="{{ $this->bookingUrl }}"
                class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
            >
                <span>{{ __('frontend.tour.package.calculator.booking_cta') }}</span>
                <x-tabler-arrow-right class="size-4" aria-hidden="true" />
            </a>
        @else
            <button type="button" disabled class="mt-5 inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-ota-subtle px-4 py-2.5 text-sm font-bold text-ota-muted">
                {{ __('frontend.tour.package.calculator.booking_cta') }}
            </button>
        @endif

        <a href="{{ route('tour.show', ['locale' => app()->getLocale(), 'tour' => $this->package->tour->localizedSlug()]) }}" class="mt-3 inline-flex w-full items-center justify-center text-xs font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
            {{ __('frontend.tour.package.calculator.other_packages') }}
        </a>
    </div>
</div>
