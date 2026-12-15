@php($validPax = ctype_digit($pax) && (int) $pax >= 1 && (int) $pax <= 1000)

<div
    x-data="tourPricing({
        tiers: @js($this->pricingPayload),
        pax: $wire.entangle('pax'),
        selectedTierId: $wire.entangle('selectedTierId'),
        onRequestLabel: @js(__('frontend.tour.booking.summary.on_request')),
        bookingBaseUrl: @js($this->bookingBaseUrl),
        forPaxTemplate: @js(__('frontend.tour.package.calculator.for_pax', ['count' => '__COUNT__'])),
    })"
    class="sticky top-32 overflow-hidden rounded-xl border border-ota-border border-t-2 border-t-travel-primary bg-ota-surface shadow-sm"
>
    <div class="border-b border-ota-border p-5">
        <h2 class="text-base font-extrabold text-ota-ink">{{ __('frontend.tour.package.calculator.title') }}</h2>
        <p class="mt-1 text-xs leading-5 text-ota-body">{{ __('frontend.tour.package.calculator.description') }}</p>
    </div>

    <div class="grid gap-4 p-5">
        @if($this->package->tiers->isNotEmpty())
            <label class="grid gap-1.5 text-xs font-bold text-ota-ink">
                <span>{{ __('frontend.tour.package.calculator.tier_label') }}</span>
                <div class="relative">
                    <select x-model.number="selectedTierId" class="w-full appearance-none rounded-lg border border-ota-border bg-ota-canvas/60 py-2.5 pl-3.5 pr-10 text-sm font-semibold text-ota-ink transition-colors focus:border-travel-primary focus:bg-white focus:outline-none">
                        @foreach($this->package->tiers as $tier)
                            <option value="{{ $tier->id }}">{{ $tier->name }}</option>
                        @endforeach
                    </select>
                    <x-tabler-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-ota-muted" aria-hidden="true" />
                </div>
            </label>
        @endif

        <div class="grid gap-1.5">
            <label for="calculator-pax" class="text-xs font-bold text-ota-ink">{{ __('frontend.tour.package.calculator.pax_label') }}</label>
            <div
                :class="isValidPax ? 'border-ota-border focus-within:border-travel-primary focus-within:ring-travel-tint' : 'border-red-300 focus-within:border-red-500 focus-within:ring-red-100'"
                class="flex items-center overflow-hidden rounded-lg border bg-ota-canvas/60 transition-colors focus-within:bg-white focus-within:ring-2 {{ $validPax ? 'border-ota-border' : 'border-red-300' }}"
            >
                <button
                    type="button"
                    @click="decrementPax()"
                    aria-label="Decrease travelers"
                    class="grid size-10 shrink-0 place-items-center border-r border-ota-border text-ota-body transition-colors hover:bg-ota-subtle hover:text-ota-ink focus-visible:outline-none focus-visible:bg-ota-subtle"
                >
                    <x-tabler-minus class="size-4" aria-hidden="true" />
                </button>
                <input
                    id="calculator-pax"
                    x-model="pax"
                    type="number"
                    min="1"
                    max="1000"
                    inputmode="numeric"
                    class="w-full border-0 bg-transparent px-3 py-2 text-center text-sm font-bold text-ota-ink focus:outline-none focus:ring-0"
                >
                <button
                    type="button"
                    @click="incrementPax()"
                    aria-label="Increase travelers"
                    class="grid size-10 shrink-0 place-items-center border-l border-ota-border text-ota-body transition-colors hover:bg-ota-subtle hover:text-ota-ink focus-visible:outline-none focus-visible:bg-ota-subtle"
                >
                    <x-tabler-plus class="size-4" aria-hidden="true" />
                </button>
            </div>
            <span x-show="!isValidPax" @if($validPax) x-cloak @endif class="text-xs font-semibold text-red-600">{{ __('frontend.tour.package.calculator.pax_error') }}</span>
        </div>
    </div>

    <div class="border-t border-ota-border bg-ota-canvas p-5">
        @if($validPax && $this->selectedPriceTier)
            <div x-show="isValidPax && hasFixedPrice">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.package.calculator.per_person') }}</p>
                        <p class="tabular-nums mt-0.5 text-2xl font-extrabold text-travel-primary" x-text="formattedPerPerson">{{ $this->selectedPriceTier->formatted_price }}</p>
                    </div>
                    <x-tabler-calculator class="size-5 shrink-0 text-travel-primary" aria-hidden="true" />
                </div>
                <div class="mt-3.5 flex items-end justify-between gap-4 border-t border-ota-border pt-3.5">
                    <div>
                        <p class="text-xs font-semibold text-ota-muted">{{ __('frontend.tour.package.calculator.estimated_total') }}</p>
                        <p class="tabular-nums mt-0.5 text-lg font-extrabold text-ota-ink" x-text="formattedTotal">{{ $this->formattedTotal }}</p>
                    </div>
                    <span class="text-xs font-medium text-ota-muted" x-text="forPaxLabel">{{ __('frontend.tour.package.calculator.for_pax', ['count' => (int) $pax]) }}</span>
                </div>
                <p class="mt-3 text-xs leading-5 text-ota-muted">{{ __('frontend.tour.package.calculator.estimate_note') }}</p>
            </div>

            <div x-show="isValidPax && !hasFixedPrice" x-cloak class="flex items-start gap-2.5">
                <x-tabler-message-2 class="mt-0.5 size-5 shrink-0 text-travel-primary" aria-hidden="true" />
                <p class="text-xs leading-5 text-ota-body">{{ __('frontend.tour.package.calculator.price_unavailable') }}</p>
            </div>
        @elseif($validPax)
            <div x-show="isValidPax" class="flex items-start gap-2.5">
                <x-tabler-message-2 class="mt-0.5 size-5 shrink-0 text-travel-primary" aria-hidden="true" />
                <p class="text-xs leading-5 text-ota-body">{{ __('frontend.tour.package.calculator.price_unavailable') }}</p>
            </div>
        @endif

        @if($this->bookingUrl)
            <a
                href="{{ $this->bookingUrl }}"
                :href="bookingUrl"
                x-show="isValidPax"
                class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
            >
                <span>{{ __('frontend.tour.package.calculator.booking_cta') }}</span>
                <x-tabler-arrow-right class="size-4" aria-hidden="true" />
            </a>
            <button type="button" disabled x-show="!isValidPax" x-cloak class="mt-5 inline-flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-ota-subtle px-4 py-2.5 text-sm font-bold text-ota-muted">
                {{ __('frontend.tour.package.calculator.booking_cta') }}
            </button>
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
