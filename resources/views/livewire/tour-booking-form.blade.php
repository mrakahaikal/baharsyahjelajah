@php
    $effectivePax = ctype_digit((string) $pax) ? max(1, (int) $pax) : 1;
    $packageUrl = route('tour.package.show', [
        'locale' => app()->getLocale(),
        'tour' => $this->package->tour->localizedSlug(),
        'package' => $this->package->localizedSlug(),
    ]);
    $tierGridClass = $this->package->tiers->count() >= 3
        ? 'grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3'
        : 'grid gap-2.5 sm:grid-cols-2';
@endphp

<div
    x-data="tourPricing({
        tiers: @js($this->pricingPayload),
        pax: $wire.entangle('pax'),
        selectedTierId: $wire.entangle('selectedTierId'),
        onRequestLabel: @js(__('frontend.tour.booking.summary.on_request')),
    })"
>
    {{-- Mobile Top Summary Card --}}
    <div class="mb-6 rounded-2xl border border-ota-border bg-ota-surface p-4 shadow-xs lg:hidden">
        <div class="flex items-center gap-3.5">
            <img
                src="{{ $this->package->cover_url }}"
                alt="{{ $this->package->name }}"
                width="128"
                height="128"
                class="size-16 shrink-0 rounded-xl object-cover"
            >
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-extrabold text-ota-ink">{{ $this->package->name }}</p>
                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ota-muted">
                    <span class="inline-flex items-center gap-1">
                        <x-tabler-clock class="size-3.5 text-travel-primary" aria-hidden="true" />
                        <span>{{ $this->package->duration_label }}</span>
                    </span>
                    @if($this->selectedTier)
                        <span class="inline-flex items-center gap-1" x-show="currentTierName">
                            <x-tabler-layers-subtract class="size-3.5 text-travel-primary" aria-hidden="true" />
                            <span x-text="currentTierName">{{ $this->selectedTier->name }}</span>
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-3.5 flex items-center justify-between gap-4 border-t border-ota-border pt-3">
            <div>
                <p class="text-xs font-medium text-ota-muted">{{ __('frontend.tour.booking.summary.estimated_total') }}</p>
                <p class="text-xs text-ota-muted">
                    <span x-text="formattedPerPerson">{{ $this->selectedPriceTier?->formatted_price ?? __('frontend.tour.booking.summary.on_request') }}</span>
                    / pax
                </p>
            </div>
            <p class="text-right text-base font-extrabold text-travel-primary" x-text="formattedTotal">
                {{ $this->formattedTotal ?? __('frontend.tour.booking.summary.on_request') }}
            </p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start lg:gap-8">
        <form wire:submit="submit" class="min-w-0 space-y-6">
            {{-- Step 1: Contact Details --}}
            <section class="rounded-2xl border border-ota-border bg-ota-surface p-5 shadow-xs sm:p-6" aria-labelledby="booking-contact-heading">
                <div class="flex items-start gap-3">
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-travel-tint text-sm font-extrabold text-travel-primary">1</span>
                    <div>
                        <h2 id="booking-contact-heading" class="text-lg font-extrabold text-ota-ink">{{ __('frontend.tour.booking.form.contact_title') }}</h2>
                        <p class="mt-1 text-sm leading-6 text-ota-body">{{ __('frontend.tour.booking.form.contact_description') }}</p>
                    </div>
                </div>

                <div class="mt-5 grid items-start gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="booking-customer-name" class="text-sm font-semibold text-ota-ink">
                            {{ __('frontend.tour.booking.form.name') }}
                            <span class="text-red-500" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="booking-customer-name"
                            wire:model="customerName"
                            type="text"
                            autocomplete="name"
                            placeholder="{{ __('frontend.tour.booking.form.name_placeholder') }}"
                            required
                            aria-required="true"
                            @error('customerName') aria-invalid="true" aria-describedby="booking-customer-name-error" @enderror
                            class="w-full rounded-xl border bg-ota-surface px-3.5 py-2.5 text-sm text-ota-ink placeholder:text-ota-muted transition-colors focus:outline-none focus:ring-2 @error('customerName') border-red-400 focus:border-red-500 focus:ring-red-100 @else border-ota-border focus:border-travel-primary focus:ring-travel-tint @enderror"
                        >
                        @error('customerName')
                            <p id="booking-customer-name-error" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="booking-whatsapp-number" class="text-sm font-semibold text-ota-ink">
                            {{ __('frontend.tour.booking.form.whatsapp') }}
                            <span class="text-red-500" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="booking-whatsapp-number"
                            wire:model="whatsappNumber"
                            type="tel"
                            inputmode="tel"
                            autocomplete="tel"
                            placeholder="{{ __('frontend.tour.booking.form.whatsapp_placeholder') }}"
                            required
                            aria-required="true"
                            @error('whatsappNumber') aria-invalid="true" aria-describedby="booking-whatsapp-number-error" @enderror
                            class="w-full rounded-xl border bg-ota-surface px-3.5 py-2.5 text-sm text-ota-ink placeholder:text-ota-muted transition-colors focus:outline-none focus:ring-2 @error('whatsappNumber') border-red-400 focus:border-red-500 focus:ring-red-100 @else border-ota-border focus:border-travel-primary focus:ring-travel-tint @enderror"
                        >
                        @error('whatsappNumber')
                            <p id="booking-whatsapp-number-error" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label for="booking-email" class="text-sm font-semibold text-ota-ink">
                            {{ __('frontend.tour.booking.form.email') }}
                        </label>
                        <input
                            id="booking-email"
                            wire:model="email"
                            type="email"
                            autocomplete="email"
                            spellcheck="false"
                            placeholder="{{ __('frontend.tour.booking.form.email_placeholder') }}"
                            @error('email') aria-invalid="true" aria-describedby="booking-email-error" @enderror
                            class="w-full rounded-xl border bg-ota-surface px-3.5 py-2.5 text-sm text-ota-ink placeholder:text-ota-muted transition-colors focus:outline-none focus:ring-2 @error('email') border-red-400 focus:border-red-500 focus:ring-red-100 @else border-ota-border focus:border-travel-primary focus:ring-travel-tint @enderror"
                        >
                        @error('email')
                            <p id="booking-email-error" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Step 2: Trip Details --}}
            <section class="rounded-2xl border border-ota-border bg-ota-surface p-5 shadow-xs sm:p-6" aria-labelledby="booking-trip-heading">
                <div class="flex items-start gap-3">
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-travel-tint text-sm font-extrabold text-travel-primary">2</span>
                    <div>
                        <h2 id="booking-trip-heading" class="text-lg font-extrabold text-ota-ink">{{ __('frontend.tour.booking.form.trip_title') }}</h2>
                        <p class="mt-1 text-sm leading-6 text-ota-body">{{ __('frontend.tour.booking.form.trip_description') }}</p>
                    </div>
                </div>

                <div class="mt-5 grid items-start gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label for="booking-departure-date" class="text-sm font-semibold text-ota-ink">
                            {{ __('frontend.tour.booking.form.departure_date') }}
                            <span class="text-red-500" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="booking-departure-date"
                            wire:model="departureDate"
                            type="date"
                            min="{{ now()->toDateString() }}"
                            required
                            aria-required="true"
                            @error('departureDate') aria-invalid="true" aria-describedby="booking-departure-date-error" @enderror
                            class="w-full rounded-xl border bg-ota-surface px-3.5 py-2.5 text-sm text-ota-ink transition-colors focus:outline-none focus:ring-2 @error('departureDate') border-red-400 focus:border-red-500 focus:ring-red-100 @else border-ota-border focus:border-travel-primary focus:ring-travel-tint @enderror"
                        >
                        @error('departureDate')
                            <p id="booking-departure-date-error" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="booking-pax" class="text-sm font-semibold text-ota-ink">
                            {{ __('frontend.tour.booking.form.pax') }}
                            <span class="text-red-500" aria-hidden="true">*</span>
                        </label>
                        <div class="flex items-center overflow-hidden rounded-xl border bg-ota-surface transition-colors focus-within:ring-2 @error('pax') border-red-400 focus-within:border-red-500 focus-within:ring-red-100 @else border-ota-border focus-within:border-travel-primary focus-within:ring-travel-tint @enderror">
                            <button
                                type="button"
                                @click="decrementPax()"
                                aria-label="Decrease travelers"
                                class="grid size-10 shrink-0 place-items-center border-r border-ota-border text-ota-body transition-colors hover:bg-ota-subtle hover:text-ota-ink focus-visible:outline-none focus-visible:bg-ota-subtle"
                            >
                                <x-tabler-minus class="size-4" aria-hidden="true" />
                            </button>
                            <input
                                id="booking-pax"
                                x-model="pax"
                                type="number"
                                min="1"
                                max="1000"
                                inputmode="numeric"
                                required
                                aria-required="true"
                                @error('pax') aria-invalid="true" aria-describedby="booking-pax-error" @enderror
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
                        @error('pax')
                            <p id="booking-pax-error" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if($this->package->tiers->isNotEmpty())
                        <div class="flex flex-col gap-2 sm:col-span-2">
                            <span class="text-sm font-semibold text-ota-ink">
                                {{ __('frontend.tour.booking.form.tier') }}
                                <span class="text-red-500" aria-hidden="true">*</span>
                            </span>
                            <div class="{{ $tierGridClass }}" role="radiogroup" aria-label="{{ __('frontend.tour.booking.form.tier') }}">
                                @foreach($this->package->tiers as $tier)
                                    @php
                                        $isSelectedTier = (int) $selectedTierId === (int) $tier->id;
                                        $tierPerPerson = $tier->priceTierForPax($effectivePax)?->formatted_price
                                            ?? __('frontend.tour.booking.summary.on_request');
                                    @endphp
                                    <label
                                        :class="Number(selectedTierId) === {{ $tier->id }} ? 'border-travel-primary bg-travel-tint/50 ring-1 ring-travel-primary/30' : 'border-ota-border bg-ota-surface hover:border-travel-primary/40 hover:bg-ota-canvas/60'"
                                        @class([
                                            'relative flex cursor-pointer items-start justify-between gap-2 rounded-xl border p-3.5 transition-colors',
                                            'border-travel-primary bg-travel-tint/50 ring-1 ring-travel-primary/30' => $isSelectedTier,
                                            'border-ota-border bg-ota-surface hover:border-travel-primary/40 hover:bg-ota-canvas/60' => ! $isSelectedTier,
                                        ])
                                    >
                                        <input
                                            type="radio"
                                            x-model.number="selectedTierId"
                                            name="selectedTierId"
                                            value="{{ $tier->id }}"
                                            class="sr-only"
                                        >
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-ota-ink">{{ $tier->name }}</p>
                                            <p class="mt-0.5 text-xs font-semibold text-travel-primary" x-text="unitPriceForTier({{ $tier->id }})">{{ $tierPerPerson }}</p>
                                        </div>
                                        <span
                                            x-show="Number(selectedTierId) === {{ $tier->id }}"
                                            @unless($isSelectedTier) x-cloak @endunless
                                            class="grid size-5 shrink-0 place-items-center rounded-full bg-travel-primary text-white"
                                            aria-hidden="true"
                                        >
                                            <x-tabler-check class="size-3.5" />
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('selectedTierId')
                                <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label for="booking-notes" class="text-sm font-semibold text-ota-ink">
                            {{ __('frontend.tour.booking.form.notes') }}
                        </label>
                        <textarea
                            id="booking-notes"
                            wire:model="notes"
                            rows="4"
                            maxlength="1000"
                            placeholder="{{ __('frontend.tour.booking.form.notes_placeholder') }}"
                            @error('notes') aria-invalid="true" aria-describedby="booking-notes-error" @enderror
                            class="w-full resize-y rounded-xl border bg-ota-surface px-3.5 py-2.5 text-sm text-ota-ink placeholder:text-ota-muted transition-colors focus:outline-none focus:ring-2 @error('notes') border-red-400 focus:border-red-500 focus:ring-red-100 @else border-ota-border focus:border-travel-primary focus:ring-travel-tint @enderror"
                        ></textarea>
                        @error('notes')
                            <p id="booking-notes-error" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Submit Bar --}}
            <div class="rounded-2xl border border-ota-border bg-ota-surface p-5 shadow-xs sm:p-6">
                @error('service')
                    <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ $message }}</div>
                @enderror

                <p class="flex items-start gap-2.5 text-xs leading-5 text-ota-muted">
                    <x-tabler-shield-check class="mt-0.5 size-4 shrink-0 text-travel-secondary" aria-hidden="true" />
                    <span>{{ __('frontend.tour.booking.form.privacy_note') }}</span>
                </p>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="submit"
                    class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-travel-primary px-6 py-3.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary disabled:cursor-wait disabled:opacity-70 sm:w-auto"
                >
                    <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">
                        <span>{{ __('frontend.tour.booking.form.submit') }}</span>
                        <x-tabler-brand-whatsapp class="size-5" aria-hidden="true" />
                    </span>
                    <span wire:loading wire:target="submit">
                        {{ __('frontend.tour.booking.form.submitting') }}
                    </span>
                </button>
            </div>
        </form>

        {{-- Desktop Sticky Summary --}}
        <aside class="hidden lg:block lg:sticky lg:top-24">
            <div class="overflow-hidden rounded-2xl border border-ota-border bg-ota-surface shadow-xs">
                <img src="{{ $this->package->cover_url }}" alt="{{ $this->package->name }}" width="720" height="450" class="aspect-[16/9] w-full object-cover">
                <div class="p-5">
                    <p class="text-xs font-semibold text-ota-muted">{{ $this->package->tour->name }}</p>
                    <h2 class="mt-1.5 text-base font-extrabold leading-snug text-ota-ink">{{ $this->package->name }}</h2>

                    <div class="mt-4 space-y-2 text-sm text-ota-body">
                        <div class="flex items-center gap-2">
                            <x-tabler-clock class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                            <span>{{ $this->package->duration_label }}</span>
                        </div>
                        @if($this->selectedTier)
                            <div class="flex items-center gap-2" x-show="currentTierName">
                                <x-tabler-layers-subtract class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                                <span x-text="currentTierName">{{ $this->selectedTier->name }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <dl class="border-t border-ota-border bg-ota-canvas/70 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="text-sm text-ota-muted">{{ __('frontend.tour.booking.summary.per_person') }}</dt>
                        <dd class="text-right text-sm font-bold text-ota-ink" x-text="formattedPerPerson">{{ $this->selectedPriceTier?->formatted_price ?? __('frontend.tour.booking.summary.on_request') }}</dd>
                    </div>
                    <div class="mt-3 flex items-start justify-between gap-4 border-t border-ota-border pt-3">
                        <dt class="text-sm font-semibold text-ota-ink">{{ __('frontend.tour.booking.summary.estimated_total') }}</dt>
                        <dd class="text-right text-lg font-extrabold text-travel-primary" x-text="formattedTotal">{{ $this->formattedTotal ?? __('frontend.tour.booking.summary.on_request') }}</dd>
                    </div>
                    <p class="mt-3 text-xs leading-5 text-ota-muted">{{ __('frontend.tour.booking.summary.disclaimer') }}</p>
                </dl>
            </div>

            <a href="{{ $packageUrl }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 text-sm font-bold text-travel-primary transition-colors hover:text-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                <x-tabler-arrow-left class="size-4" aria-hidden="true" />
                <span>{{ __('frontend.tour.booking.back_to_package') }}</span>
            </a>
        </aside>
    </div>

    {{-- Mobile Back Link --}}
    <div class="mt-6 lg:hidden">
        <a href="{{ $packageUrl }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-ota-border bg-ota-surface px-4 py-3 text-sm font-bold text-travel-primary transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
            <x-tabler-arrow-left class="size-4" aria-hidden="true" />
            <span>{{ __('frontend.tour.booking.back_to_package') }}</span>
        </a>
    </div>
</div>
