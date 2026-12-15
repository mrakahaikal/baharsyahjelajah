<?php

use App\Enums\UmrahPackageType;
use App\Models\Country;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;

new class extends Component
{
    #[Locked]
    public string $locale;

    public string $activeService = 'tour';

    public string $tourDestination = '';

    public string $tourType = '';

    public string $umrahType = '';

    public string $visaCountry = '';

    public string $transportPax = '';

    public string $transportRate = '';

    public function mount(string $locale): void
    {
        $this->locale = $locale;
    }

    public function selectService(string $service): void
    {
        if (! in_array($service, $this->services(), true)) {
            return;
        }

        $this->activeService = $service;
        $this->resetValidation();
    }

    public function search(): Redirector|RedirectResponse
    {
        if (! in_array($this->activeService, $this->services(), true)) {
            $this->activeService = 'tour';
        }

        $this->validate($this->rules());

        return match ($this->activeService) {
            'umrah' => redirect()->route('umroh.index', array_filter([
                'locale' => $this->locale,
                'type' => $this->umrahType,
            ])),
            'visa' => redirect()->route('visa.index', array_filter([
                'locale' => $this->locale,
                'country' => $this->visaCountry,
            ])),
            'transport' => redirect()->route('transport.index', array_filter([
                'locale' => $this->locale,
                'pax' => $this->transportPax,
                'rate' => $this->transportRate,
            ])),
            default => redirect()->route('tour.index', array_filter([
                'locale' => $this->locale,
                'destination' => trim($this->tourDestination),
                'type' => $this->tourType,
            ])),
        };
    }

    #[Computed]
    public function countries(): Collection
    {
        return Country::query()
            ->select(['id', 'name', 'slug'])
            ->active()
            ->whereHas('visaServices', fn (Builder $query): Builder => $query->active())
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(): array
    {
        return match ($this->activeService) {
            'umrah' => [
                'umrahType' => ['nullable', Rule::enum(UmrahPackageType::class)],
            ],
            'visa' => [
                'visaCountry' => ['nullable', Rule::in($this->countries->pluck('slug')->all())],
            ],
            'transport' => [
                'transportPax' => ['nullable', 'integer', 'min:1', 'max:100'],
                'transportRate' => ['nullable', Rule::in(['daily', 'trip'])],
            ],
            default => [
                'tourDestination' => ['nullable', 'string', 'max:100'],
                'tourType' => ['nullable', Rule::in(['domestic', 'international'])],
            ],
        };
    }

    /** @return array<int, string> */
    private function services(): array
    {
        return ['tour', 'umrah', 'visa', 'transport'];
    }
};
?>

<section id="search-panel" class="relative z-20 -mt-16 scroll-mt-24" aria-labelledby="search-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-xl border border-ota-border bg-ota-surface p-4 shadow-md sm:p-5">
            <h2 id="search-heading" class="sr-only">{{ __('home.search.title') }}</h2>

            <div class="grid grid-cols-2 gap-1.5 rounded-lg bg-ota-canvas p-1 sm:inline-grid sm:grid-cols-4" role="tablist" aria-label="{{ __('home.search.service_label') }}">
                @foreach(['tour', 'umrah', 'visa', 'transport'] as $service)
                    @php
                        $isActive = $activeService === $service;
                        $tabActiveClass = match ($service) {
                            'umrah' => 'bg-umrah-primary text-umrah-gold-bright shadow-2xs',
                            'visa' => 'bg-travel-secondary text-white shadow-2xs',
                            default => 'bg-travel-primary text-white shadow-2xs',
                        };
                    @endphp
                    <button
                        type="button"
                        role="tab"
                        wire:click="selectService('{{ $service }}')"
                        @if($isActive) aria-selected="true" @else aria-selected="false" @endif
                        aria-controls="search-{{ $service }}-panel"
                        class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-md px-3.5 py-2 text-xs font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary sm:text-sm {{ $isActive ? $tabActiveClass : 'text-ota-body hover:bg-ota-surface hover:text-ota-ink' }}"
                    >
                        @if($service === 'tour')
                            <x-tabler-compass class="size-4 shrink-0" aria-hidden="true" />
                        @elseif($service === 'umrah')
                            <x-tabler-building-mosque class="size-4 shrink-0" aria-hidden="true" />
                        @elseif($service === 'visa')
                            <x-tabler-e-passport class="size-4 shrink-0" aria-hidden="true" />
                        @else
                            <x-tabler-car class="size-4 shrink-0" aria-hidden="true" />
                        @endif
                        <span>{{ __('home.search.tabs.'.$service) }}</span>
                    </button>
                @endforeach
            </div>

            <form wire:submit="search" class="mt-3.5" role="search">
                @php
                    $submitClass = match ($activeService) {
                        'umrah' => 'bg-umrah-gold-bright text-umrah-primary hover:opacity-90 focus-visible:outline-umrah-gold-bright',
                        'visa' => 'bg-travel-secondary text-white hover:opacity-90 focus-visible:outline-travel-secondary',
                        default => 'bg-travel-primary text-white hover:bg-travel-primary-hover focus-visible:outline-travel-primary',
                    };
                @endphp

                <div id="search-{{ $activeService }}-panel" role="tabpanel" class="grid gap-2.5 lg:grid-cols-[minmax(0,1fr)_minmax(0,0.75fr)_auto] lg:items-stretch">
                    @if($activeService === 'tour')
                        <label class="min-w-0 rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 transition-colors focus-within:border-travel-primary focus-within:bg-white">
                            <span class="block text-[11px] font-bold text-ota-muted">{{ __('home.search.tour.destination') }}</span>
                            <span class="mt-0.5 flex min-w-0 items-center gap-2">
                                <x-tabler-map-pin class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                                <input name="destination" type="search" wire:model="tourDestination" autocomplete="off" placeholder="{{ __('home.search.tour.destination_placeholder') }}" class="min-w-0 w-full bg-transparent text-sm font-semibold text-ota-ink outline-none placeholder:font-normal placeholder:text-ota-muted">
                            </span>
                        </label>

                        <label class="min-w-0 rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 transition-colors focus-within:border-travel-primary focus-within:bg-white">
                            <span class="block text-[11px] font-bold text-ota-muted">{{ __('home.search.tour.type') }}</span>
                            <span class="relative mt-0.5 flex min-w-0 items-center gap-2">
                                <x-tabler-compass class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                                <select name="type" wire:model="tourType" class="min-w-0 w-full appearance-none bg-transparent pr-6 text-sm font-semibold text-ota-ink outline-none">
                                    <option value="">{{ __('home.search.tour.all_types') }}</option>
                                    <option value="domestic">{{ __('home.search.tour.domestic') }}</option>
                                    <option value="international">{{ __('home.search.tour.international') }}</option>
                                </select>
                                <x-tabler-chevron-down class="pointer-events-none absolute right-0 size-4 text-ota-muted" aria-hidden="true" />
                            </span>
                        </label>
                    @elseif($activeService === 'umrah')
                        <label class="min-w-0 rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 transition-colors focus-within:border-umrah-gold-bright focus-within:bg-white lg:col-span-2">
                            <span class="block text-[11px] font-bold text-ota-muted">{{ __('home.search.umrah.type') }}</span>
                            <span class="relative mt-0.5 flex min-w-0 items-center gap-2">
                                <x-tabler-building-mosque class="size-4 shrink-0 text-umrah-gold-text" aria-hidden="true" />
                                <select name="type" wire:model="umrahType" class="min-w-0 w-full appearance-none bg-transparent pr-6 text-sm font-semibold text-ota-ink outline-none">
                                    <option value="">{{ __('home.search.umrah.all_types') }}</option>
                                    @foreach(UmrahPackageType::cases() as $packageType)
                                        <option value="{{ $packageType->value }}">{{ __('umrah.types.'.$packageType->value) }}</option>
                                    @endforeach
                                </select>
                                <x-tabler-chevron-down class="pointer-events-none absolute right-0 size-4 text-ota-muted" aria-hidden="true" />
                            </span>
                        </label>
                    @elseif($activeService === 'visa')
                        <label class="min-w-0 rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 transition-colors focus-within:border-travel-secondary focus-within:bg-white lg:col-span-2">
                            <span class="block text-[11px] font-bold text-ota-muted">{{ __('home.search.visa.country') }}</span>
                            <span class="relative mt-0.5 flex min-w-0 items-center gap-2">
                                <x-tabler-e-passport class="size-4 shrink-0 text-travel-secondary" aria-hidden="true" />
                                <select name="country" wire:model="visaCountry" class="min-w-0 w-full appearance-none bg-transparent pr-6 text-sm font-semibold text-ota-ink outline-none">
                                    <option value="">{{ __('home.search.visa.all_countries') }}</option>
                                    @foreach($this->countries as $country)
                                        <option value="{{ $country->slug }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                <x-tabler-chevron-down class="pointer-events-none absolute right-0 size-4 text-ota-muted" aria-hidden="true" />
                            </span>
                        </label>
                    @else
                        <label class="min-w-0 rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 transition-colors focus-within:border-travel-primary focus-within:bg-white">
                            <span class="block text-[11px] font-bold text-ota-muted">{{ __('home.search.transport.pax') }}</span>
                            <span class="mt-0.5 flex min-w-0 items-center gap-2">
                                <x-tabler-users class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                                <input name="pax" type="number" wire:model="transportPax" min="1" max="100" inputmode="numeric" placeholder="{{ __('home.search.transport.pax_placeholder') }}" class="min-w-0 w-full bg-transparent text-sm font-semibold text-ota-ink outline-none placeholder:font-normal placeholder:text-ota-muted">
                            </span>
                        </label>

                        <label class="min-w-0 rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 transition-colors focus-within:border-travel-primary focus-within:bg-white">
                            <span class="block text-[11px] font-bold text-ota-muted">{{ __('home.search.transport.rate') }}</span>
                            <span class="relative mt-0.5 flex min-w-0 items-center gap-2">
                                <x-tabler-calendar-event class="size-4 shrink-0 text-travel-primary" aria-hidden="true" />
                                <select name="rate" wire:model="transportRate" class="min-w-0 w-full appearance-none bg-transparent pr-6 text-sm font-semibold text-ota-ink outline-none">
                                    <option value="">{{ __('home.search.transport.all_rates') }}</option>
                                    <option value="daily">{{ __('home.search.transport.daily') }}</option>
                                    <option value="trip">{{ __('home.search.transport.trip') }}</option>
                                </select>
                                <x-tabler-chevron-down class="pointer-events-none absolute right-0 size-4 text-ota-muted" aria-hidden="true" />
                            </span>
                        </label>
                    @endif

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="search"
                        class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-lg px-6 py-3 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-70 lg:w-auto {{ $submitClass }}"
                    >
                        <x-tabler-search class="size-4" aria-hidden="true" />
                        <span wire:loading.remove wire:target="search">{{ __('home.search.submit.'.$activeService) }}</span>
                        <span wire:loading wire:target="search">{{ __('home.search.searching') }}</span>
                    </button>
                </div>

                @error('tourDestination') <p class="mt-2.5 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                @error('tourType') <p class="mt-2.5 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                @error('umrahType') <p class="mt-2.5 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                @error('visaCountry') <p class="mt-2.5 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                @error('transportPax') <p class="mt-2.5 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                @error('transportRate') <p class="mt-2.5 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
            </form>
        </div>
    </div>
</section>
