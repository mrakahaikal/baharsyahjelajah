@php
    $locale = app()->getLocale();
    $settings = app(\App\Settings\GeneralSettings::class);
    $address = data_get($settings->address, $locale)
        ?? data_get($settings->address, 'id')
        ?? data_get($settings->address, 'en');
    $officeHours = data_get($settings->office_hours, $locale)
        ?? data_get($settings->office_hours, 'id')
        ?? data_get($settings->office_hours, 'en');
    $phoneNumber = preg_replace('/\D+/', '', $settings->whatsapp_number);
    $whatsappUrl = $phoneNumber ? 'https://wa.me/'.$phoneNumber : null;
    $directWhatsappUrl = $whatsappUrl
        ? $whatsappUrl.'?text='.rawurlencode(__('frontend.contact_page.sidebar.whatsapp_message'))
        : null;
    $mapEmbedUrl = trim($settings->map_embed_url ?? '');
    $mapSearchUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address ?: config('app.name'));
    $tourContext = request('tour') ? (string) str(request('tour'))->replace('-', ' ')->title() : '';
    $selectedTab = request('type') === 'b2b' ? 'b2b' : 'trip';
    $tripMessage = __('frontend.contact_page.form.trip.message');
    $b2bMessage = __('frontend.contact_page.form.b2b.message');
    $seoTitle = __('frontend.contact_page.seo_title', ['brand' => config('app.name')]);
    $seoDescription = __('frontend.contact_page.seo_description');
    $inputClass = 'mt-2 min-h-11 w-full rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-2.5 text-sm font-medium text-ota-ink transition-colors placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none';
@endphp

<x-layouts::app
    seo-page="contact_index"
    :title="$seoTitle"
    :meta-description="$seoDescription"
    :show-floating-whatsapp="false"
    breadcrumb-name="contact.index"
    :breadcrumb-parameters="[$locale]"
    :$canonicalUrl
    :$alternateUrls>
    <section class="bg-[linear-gradient(110deg,#353F9E_0%,#4F5BD5_55%,#1698A0_100%)] text-white">
        <div class="mx-auto max-w-7xl px-4 pb-10 pt-5 sm:px-6 sm:pb-12 lg:px-8">
            <x-ui.breadcrumbs name="contact.index" :parameters="[$locale]" variant="dark" class="mb-8" />

            <div class="grid gap-8 lg:grid-cols-[minmax(0,1.25fr)_minmax(20rem,0.75fr)] lg:items-end">
                <div>
                    <span class="inline-flex items-center rounded-md bg-white/15 px-2.5 py-1 text-xs font-semibold backdrop-blur-xs">
                        {{ __('frontend.contact_page.hero.eyebrow') }}
                    </span>
                    <h1 class="mt-3.5 max-w-3xl text-balance text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-[2.75rem] lg:leading-[1.12]">
                        {{ __('frontend.contact_page.hero.title') }}
                    </h1>
                    <p class="mt-3.5 max-w-2xl text-pretty text-sm leading-6 text-white/85 sm:text-base">
                        {{ __('frontend.contact_page.hero.description') }}
                    </p>
                    <a
                        href="#consultation"
                        class="mt-6 inline-flex min-h-11 touch-manipulation items-center justify-center gap-2 rounded-lg bg-white px-5 py-2.5 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-canvas focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    >
                        <span>{{ __('frontend.contact_page.hero.cta') }}</span>
                        <x-tabler-arrow-down class="size-4" aria-hidden="true" />
                    </a>
                </div>

                <dl class="grid gap-4 rounded-xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs sm:grid-cols-2 lg:grid-cols-1">
                    <div>
                        <dt class="text-xs font-semibold text-white/75">{{ __('frontend.contact_page.hero.availability_label') }}</dt>
                        <dd class="mt-1.5 text-sm font-bold leading-6 text-white">{{ $officeHours }}</dd>
                    </div>
                    <div class="border-t border-white/15 pt-4 sm:border-t-0 sm:pt-0 lg:border-t lg:pt-4">
                        <dt class="text-xs font-semibold text-white/75">{{ __('frontend.contact_page.hero.response_label') }}</dt>
                        <dd class="mt-1.5 flex items-center gap-2 text-sm font-bold text-white">
                            <span class="size-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                            <span>{{ __('frontend.contact_page.hero.response_value') }}</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <section id="consultation" class="scroll-mt-20 bg-ota-canvas py-10 sm:py-14">
        <div
            class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
            x-data="contactWorkspace"
            data-initial-tab="{{ $selectedTab }}"
            data-trip-copy="{{ json_encode($tripMessage, JSON_HEX_APOS | JSON_HEX_QUOT) }}"
            data-b2b-copy="{{ json_encode($b2bMessage, JSON_HEX_APOS | JSON_HEX_QUOT) }}">
            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_21rem] lg:items-start xl:gap-10">
                <div class="min-w-0">
                    <div class="max-w-2xl">
                        <h2 class="text-balance text-2xl font-extrabold tracking-tight text-ota-ink sm:text-3xl">
                            {{ __('frontend.contact_page.workspace.title') }}
                        </h2>
                        <p class="mt-2 text-pretty text-sm leading-6 text-ota-body">
                            {{ __('frontend.contact_page.workspace.description') }}
                        </p>
                    </div>

                    @if($whatsappUrl)
                        <div class="mt-6 overflow-hidden rounded-xl border border-ota-border bg-ota-surface shadow-xs">
                            <div class="border-b border-ota-border bg-ota-canvas p-1.5">
                                <div class="grid grid-cols-2 gap-1.5" role="tablist" aria-label="{{ __('frontend.contact_page.workspace.tabs_label') }}">
                                    <button
                                        id="trip-tab"
                                        type="button"
                                        role="tab"
                                        aria-controls="trip-panel"
                                        x-ref="tripTab"
                                        :aria-selected="activeTab === 'trip'"
                                        :tabindex="activeTab === 'trip' ? 0 : -1"
                                        @click="selectTab('trip')"
                                        @keydown.right.prevent="moveTab('next')"
                                        @keydown.down.prevent="moveTab('next')"
                                        @keydown.home.prevent="moveTab('first')"
                                        @keydown.end.prevent="moveTab('last')"
                                        :class="activeTab === 'trip' ? 'bg-travel-primary text-white shadow-2xs' : 'text-ota-body hover:bg-ota-surface hover:text-ota-ink'"
                                        class="min-h-11 touch-manipulation rounded-lg px-3 py-2.5 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                        {{ __('frontend.contact_page.workspace.tabs.trip') }}
                                    </button>
                                    <button
                                        id="b2b-tab"
                                        type="button"
                                        role="tab"
                                        aria-controls="b2b-panel"
                                        x-ref="b2bTab"
                                        :aria-selected="activeTab === 'b2b'"
                                        :tabindex="activeTab === 'b2b' ? 0 : -1"
                                        @click="selectTab('b2b')"
                                        @keydown.left.prevent="moveTab('previous')"
                                        @keydown.up.prevent="moveTab('previous')"
                                        @keydown.home.prevent="moveTab('first')"
                                        @keydown.end.prevent="moveTab('last')"
                                        :class="activeTab === 'b2b' ? 'bg-travel-primary text-white shadow-2xs' : 'text-ota-body hover:bg-ota-surface hover:text-ota-ink'"
                                        class="min-h-11 touch-manipulation rounded-lg px-3 py-2.5 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                        {{ __('frontend.contact_page.workspace.tabs.b2b') }}
                                    </button>
                                </div>
                            </div>

                            <div
                                id="trip-panel"
                                role="tabpanel"
                                aria-labelledby="trip-tab"
                                x-show="activeTab === 'trip'"
                                @if($selectedTab !== 'trip') x-cloak @endif
                                class="p-5 sm:p-7">
                                <div class="flex items-start gap-3">
                                    <x-tabler-compass class="mt-0.5 size-5 shrink-0 text-travel-primary" aria-hidden="true" />
                                    <div class="min-w-0">
                                        <h3 class="text-base font-extrabold text-ota-ink sm:text-lg">{{ __('frontend.contact_page.form.trip.title') }}</h3>
                                        <p class="mt-1 text-sm leading-6 text-ota-body">{{ __('frontend.contact_page.form.trip.description') }}</p>
                                    </div>
                                </div>

                                <form action="{{ $whatsappUrl }}" method="get" target="_blank" rel="noopener" @submit="syncTripMessage($event.currentTarget)" class="mt-6">
                                    <input type="hidden" name="text" value="{{ $tripMessage['default'] }}" x-ref="tripMessage">
                                    <p class="text-xs font-medium text-ota-muted">{{ __('frontend.contact_page.form.required_hint') }}</p>

                                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="customer-name" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.trip.fields.name.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="customer-name" type="text" name="customer_name" autocomplete="name" required placeholder="{{ __('frontend.contact_page.form.trip.fields.name.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label for="destination-interest" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.trip.fields.destination.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="destination-interest" type="text" name="destination_interest" value="{{ $tourContext }}" autocomplete="off" required placeholder="{{ __('frontend.contact_page.form.trip.fields.destination.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label for="estimated-date" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.trip.fields.date.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="estimated-date" type="date" name="estimated_date" min="{{ now()->toDateString() }}" autocomplete="off" required class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label for="participants" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.trip.fields.participants.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="participants" type="number" name="participants" inputmode="numeric" min="1" autocomplete="off" required placeholder="{{ __('frontend.contact_page.form.trip.fields.participants.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="travel-notes" class="text-sm font-bold text-ota-ink">{{ __('frontend.contact_page.form.trip.fields.notes.label') }}</label>
                                            <textarea id="travel-notes" name="travel_notes" rows="4" autocomplete="off" placeholder="{{ __('frontend.contact_page.form.trip.fields.notes.placeholder') }}" class="mt-2 w-full resize-y rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-3 text-sm font-medium text-ota-ink transition-colors placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none"></textarea>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex flex-col gap-4 border-t border-ota-border pt-5 sm:flex-row sm:items-center sm:justify-between">
                                        <p class="max-w-md text-xs leading-5 text-ota-muted">{{ __('frontend.contact_page.form.privacy') }}</p>
                                        <button type="submit" class="inline-flex min-h-11 shrink-0 touch-manipulation items-center justify-center gap-2 rounded-lg bg-travel-primary px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                            <x-tabler-send class="size-4" aria-hidden="true" />
                                            <span>{{ __('frontend.contact_page.form.trip.submit') }}</span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div
                                id="b2b-panel"
                                role="tabpanel"
                                aria-labelledby="b2b-tab"
                                x-show="activeTab === 'b2b'"
                                @if($selectedTab !== 'b2b') x-cloak @endif
                                class="p-5 sm:p-7">
                                <div class="flex items-start gap-3">
                                    <x-tabler-briefcase class="mt-0.5 size-5 shrink-0 text-travel-secondary" aria-hidden="true" />
                                    <div class="min-w-0">
                                        <h3 class="text-base font-extrabold text-ota-ink sm:text-lg">{{ __('frontend.contact_page.form.b2b.title') }}</h3>
                                        <p class="mt-1 text-sm leading-6 text-ota-body">{{ __('frontend.contact_page.form.b2b.description') }}</p>
                                    </div>
                                </div>

                                <form action="{{ $whatsappUrl }}" method="get" target="_blank" rel="noopener" @submit="syncB2bMessage($event.currentTarget)" class="mt-6">
                                    <input type="hidden" name="text" value="{{ $b2bMessage['default'] }}" x-ref="b2bMessage">
                                    <p class="text-xs font-medium text-ota-muted">{{ __('frontend.contact_page.form.required_hint') }}</p>

                                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                        <div class="sm:col-span-2">
                                            <label for="organization-name" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.b2b.fields.organization.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="organization-name" type="text" name="organization_name" autocomplete="organization" required placeholder="{{ __('frontend.contact_page.form.b2b.fields.organization.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label for="pic-name" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.b2b.fields.pic.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="pic-name" type="text" name="pic_name" autocomplete="name" required placeholder="{{ __('frontend.contact_page.form.b2b.fields.pic.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label for="business-email" class="text-sm font-bold text-ota-ink">{{ __('frontend.contact_page.form.b2b.fields.email.label') }}</label>
                                            <input id="business-email" type="email" name="business_email" autocomplete="email" spellcheck="false" placeholder="{{ __('frontend.contact_page.form.b2b.fields.email.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div>
                                            <label for="partnership-type" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.b2b.fields.type.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <div class="relative mt-2">
                                                <select id="partnership-type" name="partnership_type" autocomplete="off" required class="min-h-11 w-full appearance-none rounded-lg border border-ota-border bg-ota-canvas/60 py-2.5 pl-3.5 pr-10 text-sm font-medium text-ota-ink transition-colors focus:border-travel-primary focus:bg-white focus:outline-none">
                                                    <option value="">{{ __('frontend.contact_page.form.b2b.fields.type.placeholder') }}</option>
                                                    @foreach(__('frontend.contact_page.form.b2b.types') as $type)
                                                        <option value="{{ $type }}">{{ $type }}</option>
                                                    @endforeach
                                                </select>
                                                <x-tabler-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-ota-muted" aria-hidden="true" />
                                            </div>
                                        </div>
                                        <div>
                                            <label for="estimated-volume" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.b2b.fields.volume.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <input id="estimated-volume" type="number" name="estimated_volume" inputmode="numeric" min="1" autocomplete="off" required placeholder="{{ __('frontend.contact_page.form.b2b.fields.volume.placeholder') }}" class="{{ $inputClass }}">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="partnership-needs" class="text-sm font-bold text-ota-ink">
                                                {{ __('frontend.contact_page.form.b2b.fields.needs.label') }} <span class="text-travel-primary" aria-hidden="true">*</span><span class="sr-only">({{ __('frontend.contact_page.form.required') }})</span>
                                            </label>
                                            <textarea id="partnership-needs" name="partnership_needs" rows="4" autocomplete="off" required placeholder="{{ __('frontend.contact_page.form.b2b.fields.needs.placeholder') }}" class="mt-2 w-full resize-y rounded-lg border border-ota-border bg-ota-canvas/60 px-3.5 py-3 text-sm font-medium text-ota-ink transition-colors placeholder:text-ota-muted focus:border-travel-primary focus:bg-white focus:outline-none"></textarea>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex flex-col gap-4 border-t border-ota-border pt-5 sm:flex-row sm:items-center sm:justify-between">
                                        <p class="max-w-md text-xs leading-5 text-ota-muted">{{ __('frontend.contact_page.form.privacy') }}</p>
                                        <button type="submit" class="inline-flex min-h-11 shrink-0 touch-manipulation items-center justify-center gap-2 rounded-lg bg-travel-secondary px-5 py-2.5 text-sm font-bold text-white transition-opacity hover:opacity-90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-secondary">
                                            <x-tabler-send class="size-4" aria-hidden="true" />
                                            <span>{{ __('frontend.contact_page.form.b2b.submit') }}</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-6">
                            <x-tabler-alert-circle class="size-6 text-amber-700" aria-hidden="true" />
                            <h3 class="mt-3 text-lg font-extrabold text-ota-ink">{{ __('frontend.contact_page.form.fallback_title') }}</h3>
                            <p class="mt-1.5 max-w-xl text-sm leading-6 text-ota-body">{{ __('frontend.contact_page.form.fallback_description') }}</p>
                            <a href="mailto:{{ $settings->email }}" class="mt-5 inline-flex min-h-11 items-center gap-2 rounded-lg bg-travel-primary px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                <x-tabler-mail class="size-4" aria-hidden="true" />
                                <span>{{ __('frontend.contact_page.form.fallback_email') }}</span>
                            </a>
                        </div>
                    @endif
                </div>

                <aside class="rounded-xl border border-ota-border border-t-2 border-t-travel-primary bg-ota-surface p-6 text-ota-ink shadow-xs lg:sticky lg:top-24">
                    <h2 class="text-base font-extrabold text-ota-ink">{{ __('frontend.contact_page.sidebar.title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-ota-body">{{ __('frontend.contact_page.sidebar.description') }}</p>

                    <dl class="mt-5 divide-y divide-ota-border border-y border-ota-border">
                        @if($phoneNumber)
                            <div class="py-4">
                                <dt class="flex items-center gap-2 text-xs font-semibold text-ota-muted">
                                    <x-tabler-brand-whatsapp class="size-4 text-travel-secondary" aria-hidden="true" />
                                    <span>{{ __('frontend.contact_page.sidebar.whatsapp') }}</span>
                                </dt>
                                <dd class="mt-1.5 break-words text-sm font-bold text-ota-ink">+{{ $phoneNumber }}</dd>
                            </div>
                        @endif
                        <div class="py-4">
                            <dt class="flex items-center gap-2 text-xs font-semibold text-ota-muted">
                                <x-tabler-mail class="size-4 text-travel-primary" aria-hidden="true" />
                                <span>{{ __('frontend.contact_page.sidebar.email') }}</span>
                            </dt>
                            <dd class="mt-1.5 break-words text-sm font-bold text-ota-ink">
                                <a href="mailto:{{ $settings->email }}" class="rounded-sm transition-colors hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">{{ $settings->email }}</a>
                            </dd>
                        </div>
                        <div class="py-4">
                            <dt class="flex items-center gap-2 text-xs font-semibold text-ota-muted">
                                <x-tabler-clock class="size-4 text-travel-primary" aria-hidden="true" />
                                <span>{{ __('frontend.contact_page.sidebar.hours') }}</span>
                            </dt>
                            <dd class="mt-1.5 text-sm font-bold leading-6 text-ota-ink">{{ $officeHours }}</dd>
                        </div>
                    </dl>

                    <p class="mt-4 text-xs leading-5 text-ota-muted">{{ __('frontend.contact_page.sidebar.official_note') }}</p>

                    @if($directWhatsappUrl)
                        <a href="{{ $directWhatsappUrl }}" target="_blank" rel="noopener" class="mt-5 inline-flex min-h-11 w-full touch-manipulation items-center justify-center gap-2 rounded-lg border border-ota-border bg-ota-canvas px-4 py-2.5 text-sm font-bold text-ota-ink transition-colors hover:border-travel-primary hover:bg-travel-tint hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                            <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                            <span>{{ __('frontend.contact_page.sidebar.whatsapp_cta') }}</span>
                        </a>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    <section class="border-t border-ota-border bg-ota-surface py-12 sm:py-14">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[minmax(18rem,0.75fr)_minmax(0,1.25fr)] lg:items-stretch lg:px-8">
            <div class="flex flex-col justify-center">
                <h2 class="text-balance text-2xl font-extrabold tracking-tight text-ota-ink sm:text-3xl">{{ __('frontend.contact_page.location.title') }}</h2>
                <p class="mt-3 text-sm leading-6 text-ota-body">{{ __('frontend.contact_page.location.description') }}</p>

                <div class="mt-6 border-l-2 border-travel-primary pl-4">
                    <p class="text-xs font-semibold text-ota-muted">{{ __('frontend.contact_page.location.address') }}</p>
                    <p class="mt-1.5 break-words text-sm font-bold leading-6 text-ota-ink">{{ $address }}</p>
                </div>

                <a href="{{ $mapSearchUrl }}" target="_blank" rel="noopener" class="mt-6 inline-flex min-h-11 w-fit touch-manipulation items-center gap-2 rounded-lg border border-ota-border bg-ota-canvas px-4 py-2.5 text-sm font-bold text-ota-ink transition-colors hover:border-travel-primary hover:bg-travel-tint hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                    <x-tabler-navigation class="size-4" aria-hidden="true" />
                    <span>{{ __('frontend.contact_page.location.directions') }}</span>
                </a>
            </div>

            <div class="min-h-80 overflow-hidden rounded-xl border border-ota-border bg-ota-canvas">
                @if($mapEmbedUrl)
                    <iframe
                        src="{{ $mapEmbedUrl }}"
                        title="{{ __('frontend.contact_page.location.map_title') }}"
                        class="h-80 w-full border-0 lg:h-full lg:min-h-96"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                @else
                    <div class="flex h-full min-h-80 items-center justify-center p-7 text-center lg:min-h-96">
                        <div class="max-w-sm">
                            <span class="mx-auto grid size-12 place-items-center rounded-lg bg-ota-surface text-travel-primary shadow-xs">
                                <x-tabler-map-pin class="size-6" aria-hidden="true" />
                            </span>
                            <h3 class="mt-4 text-base font-extrabold text-ota-ink">{{ __('frontend.contact_page.location.fallback_title') }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('frontend.contact_page.location.fallback_description') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts::app>
