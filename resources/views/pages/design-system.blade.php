<x-layouts::app title="Design System v2.0 — Baharsyah Jelajah" :show-floating-whatsapp="false">
    <div
        class="ds-v2 min-h-screen bg-[var(--v2-canvas)] text-[var(--v2-ink)] selection:bg-[var(--v2-travel-tint)] selection:text-[var(--v2-travel-primary)]"
        x-data="{
            brandMode: 'travel',
            copiedToken: null,
            activeServiceTab: 'tours',
            copyTimer: null,
            copyToken(value) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(value).catch(() => {});
                }
                this.copiedToken = value;
                clearTimeout(this.copyTimer);
                this.copyTimer = setTimeout(() => {
                    this.copiedToken = null;
                }, 1800);
            }
        }"
        :data-brand-mode="brandMode"
    >
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

        <style>
            .ds-v2 {
                --v2-canvas: #F5F7FA;
                --v2-surface: #FFFFFF;
                --v2-surface-subtle: #EDF1F7;
                --v2-ink: #0F294D;
                --v2-ink-body: #455873;
                --v2-ink-muted: #6B7A90;
                --v2-border: #E5E9F0;

                --v2-travel-primary: #4F5BD5;
                --v2-travel-primary-hover: #3D48B8;
                --v2-travel-tint: #EEF0FD;
                --v2-travel-secondary: #1698A0;
                --v2-travel-aqua-tint: #E6F7F8;
                --v2-travel-hero: linear-gradient(110deg, #353F9E 0%, #4F5BD5 55%, #1698A0 100%);

                --v2-umrah-primary: #1F1F1F;
                --v2-umrah-gold: #FFC000;
                --v2-umrah-gold-text: #B38600;
                --v2-umrah-gold-tint: #FFF8DB;
                --v2-umrah-hero: linear-gradient(110deg, #141414 0%, #262626 68%, #3D310D 100%);
            }

            .ds-v2 .font-mono-code {
                font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
            }

            .ds-v2 .tabular-nums {
                font-variant-numeric: tabular-nums;
            }

            .ds-v2 .v2-hero-bg {
                background: var(--v2-travel-hero);
            }

            .ds-v2[data-brand-mode='umrah'] .v2-hero-bg {
                background: var(--v2-umrah-hero);
            }
        </style>

        {{-- Sticky OTA Header Bar --}}
        <header class="sticky top-0 z-40 border-b border-[var(--v2-border)] bg-[var(--v2-surface)]">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-3.5 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div class="flex flex-wrap items-center gap-3">
                    <img
                        x-show="brandMode === 'travel'"
                        src="{{ asset('images/logo-baharsyah-jelajah.png') }}"
                        alt="Baharsyah Jelajah"
                        class="h-8 w-auto object-contain"
                    >
                    <img
                        x-show="brandMode === 'umrah'"
                        x-cloak
                        src="{{ asset('images/logo-baharsyah-jelajah-umrah.png') }}"
                        alt="Baharsyah Jelajah Umrah"
                        class="h-8 w-auto object-contain"
                    >
                    <span class="hidden h-5 w-px bg-[var(--v2-border)] sm:inline-block"></span>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-bold text-[var(--v2-ink)]">Design System v2.0</span>
                        <span class="inline-flex items-center gap-1.5 rounded-md border border-[var(--v2-border)] bg-[var(--v2-canvas)] px-2.5 py-0.5 text-[11px] font-semibold text-[var(--v2-ink-body)]">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            Sandbox Preview · Belum Diterapkan
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 lg:justify-end">
                    <nav class="hidden items-center gap-4 text-xs font-semibold text-[var(--v2-ink-body)] xl:flex" aria-label="Navigasi Design System">
                        <a href="#ota-hero" class="hover:text-[var(--v2-travel-primary)]">Hero &amp; Search</a>
                        <a href="#ota-palette" class="hover:text-[var(--v2-travel-primary)]">Palet Logo</a>
                        <a href="#ota-typography" class="hover:text-[var(--v2-travel-primary)]">Tipografi</a>
                        <a href="#ota-cognitive" class="hover:text-[var(--v2-travel-primary)]">Anti-Overload</a>
                        <a href="#ota-icons" class="hover:text-[var(--v2-travel-primary)]">Tabler Icons</a>
                        <a href="#ota-controls" class="hover:text-[var(--v2-travel-primary)]">Kontrol</a>
                        <a href="#ota-cards" class="hover:text-[var(--v2-travel-primary)]">Kartu OTA</a>
                        <a href="#ota-footer" class="hover:text-[var(--v2-travel-primary)]">Footer</a>
                    </nav>

                    {{-- Brand Mode Switcher --}}
                    <div class="inline-flex rounded-lg border border-[var(--v2-border)] bg-[var(--v2-canvas)] p-1 text-xs font-bold">
                        <button
                            type="button"
                            @click="brandMode = 'travel'"
                            :class="brandMode === 'travel'
                                ? 'bg-[var(--v2-travel-primary)] text-white shadow-2xs'
                                : 'text-[var(--v2-ink-muted)] hover:text-[var(--v2-ink)]'"
                            class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 transition-colors"
                        >
                            <x-tabler-compass class="size-4" aria-hidden="true" />
                            <span>Baharsyah Travel</span>
                        </button>
                        <button
                            type="button"
                            @click="brandMode = 'umrah'"
                            :class="brandMode === 'umrah'
                                ? 'bg-[var(--v2-umrah-primary)] text-[var(--v2-umrah-gold)] shadow-2xs'
                                : 'text-[var(--v2-ink-muted)] hover:text-[var(--v2-ink)]'"
                            class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 transition-colors"
                        >
                            <x-tabler-building-mosque class="size-4" aria-hidden="true" />
                            <span>Baharsyah Umrah</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        {{-- Copied Toast --}}
        <div
            x-show="copiedToken"
            x-cloak
            x-transition.opacity.duration.150ms
            class="fixed bottom-5 right-5 z-50 inline-flex items-center gap-2 rounded-lg bg-[var(--v2-ink)] px-4 py-2.5 text-xs font-semibold text-white shadow-lg"
            role="status"
            aria-live="polite"
        >
            <x-tabler-check class="size-4 text-emerald-400" aria-hidden="true" />
            <span>Disalin: <code class="font-mono-code text-emerald-300" x-text="copiedToken"></code></span>
        </div>

        <main class="mx-auto max-w-7xl space-y-12 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">

            {{-- SECTION 1: HERO & CONNECTED SEARCH HUB --}}
            <section id="ota-hero" class="scroll-mt-24">
                <div class="v2-hero-bg relative overflow-hidden rounded-2xl px-6 pb-24 pt-10 text-white sm:px-10 sm:pb-28 sm:pt-12">
                    <div class="max-w-2xl">
                        <p class="inline-flex items-center gap-1.5 rounded-md bg-white/15 px-2.5 py-1 text-xs font-semibold backdrop-blur-xs">
                            <x-tabler-shield-check class="size-4" aria-hidden="true" />
                            <span x-text="brandMode === 'travel' ? 'Baharsyah Jelajah · Wisata Halal &amp; Visa' : 'Baharsyah Jelajah Umrah · Perjalanan Ibadah'"></span>
                        </p>
                        <h1 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-4xl">
                            <span x-show="brandMode === 'travel'">Rencanakan Tour, Visa, &amp; Transport dalam Satu Tempat</span>
                            <span x-show="brandMode === 'umrah'" x-cloak>Paket Umrah Terjadwal dengan Akomodasi Dekat Haram</span>
                        </h1>
                        <p class="mt-2 text-sm text-white/85 sm:text-base">
                            Antarmuka gaya marketplace OTA: cepat dipindai, 100% Plus Jakarta Sans, harga transparan, dan langsung terhubung ke tim konsultan.
                        </p>
                    </div>
                </div>

                {{-- Floating Connected Search Card --}}
                <div class="relative z-10 mx-auto -mt-16 max-w-5xl rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-4 shadow-md sm:p-5">
                    {{-- Service Tabs (2x2 Mobile, 4-col Desktop) --}}
                    <div class="grid grid-cols-2 gap-1.5 rounded-lg bg-[var(--v2-canvas)] p-1 sm:inline-grid sm:grid-cols-4">
                        <button
                            type="button"
                            @click="activeServiceTab = 'tours'"
                            :class="activeServiceTab === 'tours' ? 'bg-[var(--v2-travel-primary)] text-white shadow-2xs' : 'text-[var(--v2-ink-body)] hover:text-[var(--v2-ink)]'"
                            class="inline-flex items-center justify-center gap-1.5 rounded-md px-4 py-2 text-xs font-bold transition-colors"
                        >
                            <x-tabler-compass class="size-4" aria-hidden="true" />
                            <span>Tours</span>
                        </button>
                        <button
                            type="button"
                            @click="activeServiceTab = 'umrah'"
                            :class="activeServiceTab === 'umrah' ? 'bg-[var(--v2-umrah-primary)] text-[var(--v2-umrah-gold)] shadow-2xs' : 'text-[var(--v2-ink-body)] hover:text-[var(--v2-ink)]'"
                            class="inline-flex items-center justify-center gap-1.5 rounded-md px-4 py-2 text-xs font-bold transition-colors"
                        >
                            <x-tabler-building-mosque class="size-4" aria-hidden="true" />
                            <span>Umrah</span>
                        </button>
                        <button
                            type="button"
                            @click="activeServiceTab = 'visa'"
                            :class="activeServiceTab === 'visa' ? 'bg-[var(--v2-travel-secondary)] text-white shadow-2xs' : 'text-[var(--v2-ink-body)] hover:text-[var(--v2-ink)]'"
                            class="inline-flex items-center justify-center gap-1.5 rounded-md px-4 py-2 text-xs font-bold transition-colors"
                        >
                            <x-tabler-e-passport class="size-4" aria-hidden="true" />
                            <span>Visa</span>
                        </button>
                        <button
                            type="button"
                            @click="activeServiceTab = 'transport'"
                            :class="activeServiceTab === 'transport' ? 'bg-[var(--v2-travel-primary)] text-white shadow-2xs' : 'text-[var(--v2-ink-body)] hover:text-[var(--v2-ink)]'"
                            class="inline-flex items-center justify-center gap-1.5 rounded-md px-4 py-2 text-xs font-bold transition-colors"
                        >
                            <x-tabler-car class="size-4" aria-hidden="true" />
                            <span>Transport</span>
                        </button>
                    </div>

                    {{-- Connected Field Bar --}}
                    <div class="mt-3.5 grid gap-2.5 lg:grid-cols-[1.4fr_1fr_0.9fr_auto]">
                        <div class="relative">
                            <x-tabler-map-pin class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[var(--v2-ink-muted)]" aria-hidden="true" />
                            <input
                                type="text"
                                placeholder="Tujuan: Dubai, Mesir, Saudi, Jakarta..."
                                class="w-full rounded-lg border border-[var(--v2-border)] bg-[var(--v2-surface-subtle)]/50 py-2.5 pl-10 pr-3.5 text-sm font-medium text-[var(--v2-ink)] placeholder:text-[var(--v2-ink-muted)] focus:border-[var(--v2-travel-primary)] focus:bg-white focus:outline-none"
                            >
                        </div>

                        <div class="relative">
                            <select
                                aria-label="Tipe perjalanan"
                                class="w-full appearance-none rounded-lg border border-[var(--v2-border)] bg-[var(--v2-surface-subtle)]/50 py-2.5 pl-3.5 pr-10 text-sm font-medium text-[var(--v2-ink)] focus:border-[var(--v2-travel-primary)] focus:bg-white focus:outline-none"
                            >
                                <option>Semua Tipe</option>
                                <option>Private Tour</option>
                                <option>Group Departure</option>
                                <option>Layover &amp; Transit</option>
                            </select>
                            <x-tabler-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[var(--v2-ink-muted)]" aria-hidden="true" />
                        </div>

                        <div class="relative">
                            <x-tabler-calendar-event class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[var(--v2-ink-muted)]" aria-hidden="true" />
                            <select
                                aria-label="Durasi perjalanan"
                                class="w-full appearance-none rounded-lg border border-[var(--v2-border)] bg-[var(--v2-surface-subtle)]/50 py-2.5 pl-10 pr-10 text-sm font-medium text-[var(--v2-ink)] focus:border-[var(--v2-travel-primary)] focus:bg-white focus:outline-none"
                            >
                                <option>Semua Durasi</option>
                                <option>1–3 Hari</option>
                                <option>4–7 Hari</option>
                                <option>8+ Hari</option>
                            </select>
                            <x-tabler-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[var(--v2-ink-muted)]" aria-hidden="true" />
                        </div>

                        <button
                            type="button"
                            :class="brandMode === 'umrah'
                                ? 'bg-[var(--v2-umrah-gold)] text-[var(--v2-umrah-primary)] hover:opacity-90'
                                : 'bg-[var(--v2-travel-primary)] text-white hover:bg-[var(--v2-travel-primary-hover)]'"
                            class="inline-flex items-center justify-center gap-2 rounded-lg px-6 py-2.5 text-sm font-bold transition-colors"
                        >
                            <x-tabler-search class="size-4" aria-hidden="true" />
                            <span>Cari</span>
                        </button>
                    </div>

                    {{-- Inline Trust Strip --}}
                    <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-[var(--v2-border)] pt-3.5 text-xs font-medium text-[var(--v2-ink-body)]">
                        <span class="inline-flex items-center gap-1.5">
                            <x-tabler-headset class="size-4 text-[var(--v2-travel-primary)]" aria-hidden="true" />
                            Dukungan WhatsApp 24/7
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-tabler-shield-check class="size-4 text-[var(--v2-travel-secondary)]" aria-hidden="true" />
                            Harga Transparan Tanpa Biaya Tersembunyi
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-tabler-moon-stars class="size-4 text-[var(--v2-travel-primary)]" aria-hidden="true" />
                            100% Ramah Muslim
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-tabler-file-certificate class="size-4 text-[var(--v2-travel-secondary)]" aria-hidden="true" />
                            Biro Perjalanan Berizin Resmi
                        </span>
                    </div>
                </div>
            </section>

            {{-- SECTION 2: DUAL-LOGO EXTRACTION & UNIFIED OTA PALETTE --}}
            <section id="ota-palette" class="scroll-mt-24 space-y-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        1. Ekstraksi Warna Dual-Logo &amp; Palet OTA Baharsyah
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Menggabungkan karakter biru-indigo &amp; aqua dari logo umum dengan charcoal &amp; emas dari logo Umrah di atas kanvas OTA terang <code class="font-mono-code text-xs">#F5F7FA</code>. Klik token untuk menyalin.
                    </p>
                </div>

                {{-- Dual Logo Comparison --}}
                <div class="grid gap-5 lg:grid-cols-2">
                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                        <div class="flex items-center justify-between gap-4 border-b border-[var(--v2-border)] pb-4">
                            <img src="{{ asset('images/logo-baharsyah-jelajah.png') }}" alt="Logo Baharsyah Jelajah" class="h-10 w-auto object-contain">
                            <span class="rounded-md bg-[var(--v2-travel-tint)] px-2.5 py-1 text-xs font-bold text-[var(--v2-travel-primary)]">Mode Travel &amp; Visa</span>
                        </div>
                        <div class="mt-4 grid gap-2.5 text-xs sm:grid-cols-2">
                            <div class="flex items-center gap-2.5 rounded-lg bg-[var(--v2-canvas)] p-2.5">
                                <span class="h-7 w-7 shrink-0 rounded-md bg-[#7976E0]"></span>
                                <div>
                                    <p class="font-bold text-[var(--v2-ink)]">Logo: #7976E0 / #7C84DD</p>
                                    <p class="font-mono-code text-[var(--v2-travel-primary)]">→ #4F5BD5 (Primary OTA)</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 rounded-lg bg-[var(--v2-canvas)] p-2.5">
                                <span class="h-7 w-7 shrink-0 rounded-md bg-[#88CFD0]"></span>
                                <div>
                                    <p class="font-bold text-[var(--v2-ink)]">Logo: #88CFD0 / #83B2D5</p>
                                    <p class="font-mono-code text-[var(--v2-travel-secondary)]">→ #1698A0 (Visa &amp; Perks)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                        <div class="flex items-center justify-between gap-4 border-b border-[var(--v2-border)] pb-4">
                            <img src="{{ asset('images/logo-baharsyah-jelajah-umrah.png') }}" alt="Logo Baharsyah Jelajah Umrah" class="h-10 w-auto object-contain">
                            <span class="rounded-md bg-[var(--v2-umrah-gold-tint)] px-2.5 py-1 text-xs font-bold text-[var(--v2-umrah-gold-text)]">Mode Umrah</span>
                        </div>
                        <div class="mt-4 grid gap-2.5 text-xs sm:grid-cols-2">
                            <div class="flex items-center gap-2.5 rounded-lg bg-[var(--v2-canvas)] p-2.5">
                                <span class="h-7 w-7 shrink-0 rounded-md bg-[#262626]"></span>
                                <div>
                                    <p class="font-bold text-[var(--v2-ink)]">Logo: #262626 / #000000</p>
                                    <p class="font-mono-code text-[var(--v2-ink-body)]">→ #1F1F1F (Tab &amp; Header)</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 rounded-lg bg-[var(--v2-canvas)] p-2.5">
                                <span class="h-7 w-7 shrink-0 rounded-md border border-black/10 bg-[#FFC000]"></span>
                                <div>
                                    <p class="font-bold text-[var(--v2-ink)]">Logo: #FFC000 / #FED34F</p>
                                    <p class="font-mono-code text-[var(--v2-umrah-gold-text)]">→ #FFC000 / #B38600</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $otaPalette = [
                        ['name' => 'OTA Canvas', 'hex' => '#F5F7FA', 'var' => '--v2-canvas', 'role' => 'Latar halaman utama', 'border' => true],
                        ['name' => 'Card Surface', 'hex' => '#FFFFFF', 'var' => '--v2-surface', 'role' => 'Kartu & search bar', 'border' => true],
                        ['name' => 'OTA Navy Ink', 'hex' => '#0F294D', 'var' => '--v2-ink', 'role' => 'Judul & teks primer', 'border' => false],
                        ['name' => 'Baharsyah Indigo', 'hex' => '#4F5BD5', 'var' => '--v2-travel-primary', 'role' => 'CTA, score pill, harga', 'border' => false],
                        ['name' => 'Lagoon Teal', 'hex' => '#1698A0', 'var' => '--v2-travel-secondary', 'role' => 'Visa, halal badge, info', 'border' => false],
                        ['name' => 'Indigo Wash', 'hex' => '#EEF0FD', 'var' => '--v2-travel-tint', 'role' => 'Latar tag & highlight', 'border' => true],
                        ['name' => 'Ka\'bah Charcoal', 'hex' => '#1F1F1F', 'var' => '--v2-umrah-primary', 'role' => 'Header & tab Umrah', 'border' => false],
                        ['name' => 'Kiswah Gold', 'hex' => '#FFC000', 'var' => '--v2-umrah-gold', 'role' => 'CTA & garis aksen Umrah', 'border' => true],
                        ['name' => 'Saffron Wash', 'hex' => '#FFF8DB', 'var' => '--v2-umrah-gold-tint', 'role' => 'Badge lembut Umrah', 'border' => true],
                    ];
                @endphp

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($otaPalette as $swatch)
                        <button
                            type="button"
                            @click="copyToken('{{ $swatch['hex'] }}')"
                            class="group flex items-center gap-3 rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-3 text-left transition-colors hover:border-[var(--v2-travel-primary)]"
                        >
                            <span
                                class="h-11 w-11 shrink-0 rounded-lg {{ $swatch['border'] ? 'border border-black/10' : '' }}"
                                style="background-color: {{ $swatch['hex'] }};"
                            ></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-sm font-bold text-[var(--v2-ink)]">{{ $swatch['name'] }}</p>
                                    <x-tabler-copy class="size-3.5 shrink-0 text-[var(--v2-ink-muted)] opacity-0 transition-opacity group-hover:opacity-100" aria-hidden="true" />
                                </div>
                                <p class="font-mono-code text-xs text-[var(--v2-ink-body)]">{{ $swatch['hex'] }} · {{ $swatch['var'] }}</p>
                                <p class="truncate text-[11px] text-[var(--v2-ink-muted)]">{{ $swatch['role'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            </section>

            {{-- SECTION 3: PURE SANS-SERIF TYPOGRAPHY --}}
            <section id="ota-typography" class="scroll-mt-24 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        2. Tipografi 100% Sans-Serif (Plus Jakarta Sans)
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Tanpa font serif. Hirarki dibentuk dari ketebalan huruf (<code class="font-mono-code text-xs">600–800</code>), kontras ukuran, warna ink <code class="font-mono-code text-xs">#0F294D</code>, dan angka harga <code class="font-mono-code text-xs">tabular-nums</code>.
                    </p>
                </div>

                <div class="grid gap-5 lg:grid-cols-[1.3fr_0.7fr]">
                    <div class="divide-y divide-[var(--v2-border)] rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] px-6">
                        <div class="py-5">
                            <span class="font-mono-code text-[11px] text-[var(--v2-ink-muted)]">Hero H1 · Plus Jakarta Sans Extrabold · text-3xl sm:text-4xl</span>
                            <p class="mt-1.5 text-3xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-4xl">
                                Jelajahi Dubai, Mesir, &amp; Tanah Suci dengan Nyaman
                            </p>
                        </div>
                        <div class="py-5">
                            <span class="font-mono-code text-[11px] text-[var(--v2-ink-muted)]">Section Heading H2 · Plus Jakarta Sans Extrabold · text-xl sm:text-2xl</span>
                            <p class="mt-1.5 text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                                Paket Tour Pilihan Minggu Ini
                            </p>
                        </div>
                        <div class="py-5">
                            <span class="font-mono-code text-[11px] text-[var(--v2-ink-muted)]">Card Title H3 · Plus Jakarta Sans Bold · text-base</span>
                            <p class="mt-1.5 text-base font-bold text-[var(--v2-ink)]">
                                Dubai Essence &amp; Desert Sunset — Private Family Tour 5 Hari
                            </p>
                        </div>
                        <div class="py-5">
                            <span class="font-mono-code text-[11px] text-[var(--v2-ink-muted)]">Body &amp; Metadata · Plus Jakarta Sans Regular/Medium · 14px</span>
                            <p class="mt-1.5 text-sm leading-6 text-[var(--v2-ink-body)]">
                                Termasuk hotel bintang 4, transportasi privat ber-AC, pemandu berbahasa Indonesia, dan rekomendasi kuliner halal.
                            </p>
                        </div>
                    </div>

                    {{-- Score & Price Anatomy --}}
                    <div class="flex flex-col justify-between rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-6">
                        <div>
                            <h3 class="text-sm font-bold text-[var(--v2-ink)]">Anatomi Skor &amp; Harga v2.0</h3>
                            <p class="mt-1 text-xs text-[var(--v2-ink-muted)]">Informasi keputusan utama dibuat ringkas dan rata kanan.</p>

                            <div class="mt-5 rounded-lg border border-[var(--v2-border)] bg-[var(--v2-canvas)] p-4">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-md rounded-bl-none bg-[var(--v2-travel-primary)] px-2 py-0.5 text-xs font-extrabold text-white">
                                        4.9<span class="font-normal opacity-80">/5</span>
                                    </span>
                                    <span class="text-xs font-bold text-[var(--v2-travel-primary)]">Luar Biasa</span>
                                    <span class="text-xs text-[var(--v2-ink-muted)]">· 128 ulasan</span>
                                </div>

                                <div class="mt-5 text-right">
                                    <p class="text-[11px] font-medium text-[var(--v2-ink-muted)]">Mulai dari</p>
                                    <p class="tabular-nums text-2xl font-extrabold text-[var(--v2-travel-primary)]">Rp 14.900.000</p>
                                    <p class="text-[11px] text-[var(--v2-ink-muted)]">Termasuk pajak &amp; biaya layanan</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 rounded-lg bg-[var(--v2-travel-tint)] p-3.5 text-xs text-[var(--v2-ink)]">
                            <span class="font-bold">Aturan Copy:</span> Tidak ada tanda titik di akhir heading H2, tidak ada teks koran di kartu, dan tidak ada badge berlebihan.
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION 3B: ANTI-EYEBROW & ANTI-COGNITIVE OVERLOAD --}}
            <section id="ota-cognitive" class="scroll-mt-24 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        3. Aturan Anti-Eyebrow &amp; Anti-Cognitive Overload
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Menjaga setiap section, kartu, dan layar tetap ringan dipindai tanpa label berulang atau elemen yang berebut perhatian pengguna.
                    </p>
                </div>

                {{-- Cognitive Load Budget Grid --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                        <p class="text-xs font-extrabold text-[var(--v2-travel-primary)]">Anti-Eyebrow Berlebihan</p>
                        <p class="mt-2 text-sm font-bold text-[var(--v2-ink)]">Maks. 1× di Hero</p>
                        <p class="mt-1 text-xs leading-5 text-[var(--v2-ink-body)]">
                            Heading H2 section berdiri langsung tanpa label kecil <code class="font-mono-code">UPPERCASE</code> di atasnya.
                        </p>
                    </div>

                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                        <p class="text-xs font-extrabold text-[var(--v2-travel-primary)]">Batas Per Kartu</p>
                        <p class="mt-2 text-sm font-bold text-[var(--v2-ink)]">3–4 Titik Info</p>
                        <p class="mt-1 text-xs leading-5 text-[var(--v2-ink-body)]">
                            Maksimal 2 tag kecil, 0 paragraf panjang di kartu katalog, dan maksimal 1 tombol aksi.
                        </p>
                    </div>

                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                        <p class="text-xs font-extrabold text-[var(--v2-travel-secondary)]">Batas Per Section</p>
                        <p class="mt-2 text-sm font-bold text-[var(--v2-ink)]">1 Tujuan Utama</p>
                        <p class="mt-1 text-xs leading-5 text-[var(--v2-ink-body)]">
                            Hanya 1 judul + maksimal 1 baris keterangan singkat. Jangan menumpuk banner, grid, dan CTA sekaligus.
                        </p>
                    </div>

                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                        <p class="text-xs font-extrabold text-[var(--v2-travel-secondary)]">Batas Per Viewport</p>
                        <p class="mt-2 text-sm font-bold text-[var(--v2-ink)]">1 CTA Primer + 3–4 Kontrol</p>
                        <p class="mt-1 text-xs leading-5 text-[var(--v2-ink-body)]">
                            Hentikan pengulangan tombol WhatsApp di tiap kartu. Baris filter maksimal 3–4 input sejajar.
                        </p>
                    </div>
                </div>

                {{-- Visual Hindari vs Terapkan --}}
                <div class="grid gap-5 lg:grid-cols-2">
                    {{-- Hindari --}}
                    <div class="rounded-xl border border-red-200 bg-red-50/40 p-5">
                        <div class="flex items-center gap-2 text-xs font-extrabold text-red-700">
                            <x-tabler-x class="size-4" aria-hidden="true" />
                            <span>Hindari: Eyebrow Berulang &amp; Kartu Overload</span>
                        </div>
                        <div class="mt-3 rounded-lg border border-red-200/80 bg-white p-4 opacity-85">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">FEATURED TOURS</p>
                            <p class="mt-0.5 text-sm font-extrabold text-slate-900">Paket Pilihan Terbaik Kami.</p>
                            <div class="mt-2.5 flex flex-wrap gap-1">
                                <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">Internasional</span>
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Halal</span>
                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Populer</span>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700">5 Hari</span>
                            </div>
                            <p class="mt-2 text-[11px] leading-4 text-slate-500">
                                Deskripsi panjang 3 baris yang menjelaskan semua fasilitas secara rinci hingga kartu terasa penuh sesak dan melelahkan mata...
                            </p>
                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <span class="rounded-md bg-blue-600 py-1.5 text-center text-[11px] font-bold text-white">Pesan</span>
                                <span class="rounded-md border border-slate-300 py-1.5 text-center text-[11px] font-bold text-slate-700">Tanya WA</span>
                            </div>
                        </div>
                    </div>

                    {{-- Terapkan --}}
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-5">
                        <div class="flex items-center gap-2 text-xs font-extrabold text-emerald-800">
                            <x-tabler-check class="size-4" aria-hidden="true" />
                            <span>Terapkan: Judul Langsung &amp; 3–4 Titik Fokus</span>
                        </div>
                        <div class="mt-3 rounded-lg border border-[var(--v2-border)] bg-white p-4">
                            <p class="text-sm font-extrabold text-[var(--v2-ink)]">Paket Tour Pilihan</p>
                            <div class="mt-3 flex items-center gap-2">
                                <span class="inline-flex items-center rounded bg-[var(--v2-travel-primary)] px-1.5 py-0.5 text-[10px] font-extrabold text-white">4.9/5</span>
                                <span class="text-xs font-bold text-[var(--v2-ink)]">Dubai Essence · 5 Hari</span>
                            </div>
                            <div class="mt-2 flex gap-1.5">
                                <span class="rounded bg-[var(--v2-travel-tint)] px-2 py-0.5 text-[10px] font-semibold text-[var(--v2-travel-primary)]">Private Car</span>
                                <span class="rounded bg-[var(--v2-travel-aqua-tint)] px-2 py-0.5 text-[10px] font-semibold text-[var(--v2-travel-secondary)]">Halal Dining</span>
                            </div>
                            <div class="mt-3 flex items-center justify-between border-t border-[var(--v2-border)] pt-2.5">
                                <span class="text-[11px] text-[var(--v2-ink-muted)]">Mulai dari</span>
                                <span class="tabular-nums text-sm font-extrabold text-[var(--v2-travel-primary)]">Rp 14.900.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION 4: TABLER ICONS --}}
            <section id="ota-icons" class="scroll-mt-24 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        4. Tabler Icons (<code class="font-mono-code text-lg sm:text-xl">secondnetwork/blade-tabler-icons</code>)
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Pilihan ikon spesifik untuk OTA travel, Umrah, visa, dan transport. Klik ikon untuk menyalin tag Blade.
                    </p>
                </div>

                @php
                    $iconGroups = [
                        [
                            'title' => 'Travel & Destinasi',
                            'items' => ['compass', 'map-pin', 'map', 'route', 'world', 'plane-departure', 'luggage', 'calendar-event'],
                        ],
                        [
                            'title' => 'Umrah & Ibadah',
                            'items' => ['building-mosque', 'moon-stars', 'stars', 'heart-handshake', 'bed', 'shield-check'],
                        ],
                        [
                            'title' => 'Visa & Dokumen',
                            'items' => ['e-passport', 'rubber-stamp', 'file-certificate', 'file-text', 'id', 'clock'],
                        ],
                        [
                            'title' => 'Transport & Aksi OTA',
                            'items' => ['car', 'bus', 'users', 'steering-wheel', 'brand-whatsapp', 'headset', 'search', 'chevron-down'],
                        ],
                    ];
                @endphp

                <div class="grid gap-5 md:grid-cols-2">
                    @foreach($iconGroups as $group)
                        <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--v2-ink-muted)]">{{ $group['title'] }}</h3>
                            <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                @foreach($group['items'] as $icon)
                                    @php $tag = '<x-tabler-' . $icon . ' class="size-4" />'; @endphp
                                    <button
                                        type="button"
                                        @click="copyToken('{{ $tag }}')"
                                        class="group flex flex-col items-center gap-1.5 rounded-lg border border-[var(--v2-border)] bg-[var(--v2-canvas)] px-2 py-3 transition-colors hover:border-[var(--v2-travel-primary)] hover:bg-[var(--v2-travel-tint)]/50"
                                    >
                                        <x-dynamic-component :component="'tabler-' . $icon" class="size-5 stroke-[1.7] text-[var(--v2-ink)] group-hover:text-[var(--v2-travel-primary)]" aria-hidden="true" />
                                        <span class="font-mono-code w-full truncate text-center text-[10px] text-[var(--v2-ink-body)]">{{ $icon }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- SECTION 5: BUTTONS, PERK TAGS & FIXED FORM CONTROLS --}}
            <section id="ota-controls" class="scroll-mt-24 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        5. Tombol, Perk Tags &amp; Kontrol Form
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Radius ringkas <code class="font-mono-code text-xs">rounded-lg</code> ala OTA modern dengan kontras jelas dan dropdown tanpa caret ganda.
                    </p>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-6 space-y-5">
                        <div>
                            <h3 class="text-sm font-bold text-[var(--v2-ink)]">Tombol Aksi Utama &amp; Sekunder</h3>
                            <div class="mt-3 flex flex-wrap gap-2.5">
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-travel-primary)] px-4 py-2.5 text-xs font-bold text-white hover:bg-[var(--v2-travel-primary-hover)]">
                                    <span>Pesan Sekarang</span>
                                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                                </button>
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-travel-secondary)] px-4 py-2.5 text-xs font-bold text-white hover:opacity-90">
                                    <x-tabler-e-passport class="size-4" aria-hidden="true" />
                                    <span>Ajukan Visa</span>
                                </button>
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-umrah-gold)] px-4 py-2.5 text-xs font-bold text-[var(--v2-umrah-primary)] hover:opacity-90">
                                    <x-tabler-building-mosque class="size-4" aria-hidden="true" />
                                    <span>Pilih Paket Umrah</span>
                                </button>
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-[var(--v2-border)] bg-white px-4 py-2.5 text-xs font-bold text-[var(--v2-ink)] hover:border-[var(--v2-travel-primary)] hover:text-[var(--v2-travel-primary)]">
                                    <span>Lihat Detail</span>
                                </button>
                            </div>
                        </div>

                        <div class="border-t border-[var(--v2-border)] pt-4">
                            <h3 class="text-sm font-bold text-[var(--v2-ink)]">OTA Perk Tags &amp; Score Badges</h3>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-md rounded-bl-none bg-[var(--v2-travel-primary)] px-2 py-0.5 text-xs font-extrabold text-white">4.9/5</span>
                                <span class="rounded-md bg-[var(--v2-travel-tint)] px-2.5 py-1 text-xs font-semibold text-[var(--v2-travel-primary)]">Konfirmasi Cepat</span>
                                <span class="rounded-md bg-[var(--v2-travel-aqua-tint)] px-2.5 py-1 text-xs font-semibold text-[var(--v2-travel-secondary)]">Makanan Halal Terjamin</span>
                                <span class="rounded-md bg-[var(--v2-umrah-gold-tint)] px-2.5 py-1 text-xs font-semibold text-[var(--v2-umrah-gold-text)]">Hotel Dekat Haram</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-[var(--v2-ink)]">Select Dropdown Tunggal (Fix Caret Ganda)</h3>
                            <span class="font-mono-code rounded bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">appearance-none</span>
                        </div>
                        <div class="relative">
                            <select
                                aria-label="Pilih kategori wisata"
                                class="w-full appearance-none rounded-lg border border-[var(--v2-border)] bg-[var(--v2-canvas)] py-2.5 pl-3.5 pr-10 text-sm font-medium text-[var(--v2-ink)] focus:border-[var(--v2-travel-primary)] focus:bg-white focus:outline-none"
                            >
                                <option>Semua Kategori Tour</option>
                                <option>Keluarga &amp; Anak</option>
                                <option>City Tour &amp; Layover</option>
                                <option>Wisata Sejarah Islam</option>
                            </select>
                            <x-tabler-chevron-down class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[var(--v2-ink-muted)]" aria-hidden="true" />
                        </div>
                        <p class="text-xs text-[var(--v2-ink-muted)]">
                            Menggunakan <code class="font-mono-code text-[var(--v2-ink)]">appearance-none</code> agar panah bawaan browser tidak muncul berdampingan dengan <code class="font-mono-code text-[var(--v2-ink)]">&lt;x-tabler-chevron-down /&gt;</code>.
                        </p>
                    </div>
                </div>
            </section>

            {{-- SECTION 6: MARKETPLACE CARDS & DESTINATIONS --}}
            <section id="ota-cards" class="scroll-mt-24 space-y-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        6. Kartu Produk Marketplace OTA (Tour, Umrah, Visa, Transport)
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Keempat layanan menggunakan kanvas putih bersih yang seragam agar halaman terasa menyatu seperti satu aplikasi OTA, namun tetap membawa identitas masing-masing logo.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    {{-- 6A. Tour OTA Card --}}
                    <article class="group flex flex-col overflow-hidden rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] transition-shadow hover:shadow-md">
                        <div class="relative aspect-[16/9] overflow-hidden bg-[var(--v2-surface-subtle)]">
                            <img
                                src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=900&q=80"
                                alt="Dubai skyline"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                            >
                            <span class="absolute left-3 top-3 rounded-md bg-[var(--v2-travel-primary)] px-2.5 py-1 text-[11px] font-bold text-white">
                                Best Seller
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-md rounded-bl-none bg-[var(--v2-travel-primary)] px-2 py-0.5 text-[11px] font-extrabold text-white">4.9/5</span>
                                    <span class="text-xs font-bold text-[var(--v2-travel-primary)]">Luar Biasa</span>
                                    <span class="text-xs text-[var(--v2-ink-muted)]">· Uni Emirat Arab</span>
                                </div>
                                <h3 class="mt-2.5 line-clamp-2 text-base font-extrabold text-[var(--v2-ink)]">
                                    Dubai Essence &amp; Desert Safari — Private Tour 5 Hari
                                </h3>
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    <span class="rounded bg-[var(--v2-travel-tint)] px-2 py-0.5 text-[11px] font-semibold text-[var(--v2-travel-primary)]">Private Car</span>
                                    <span class="rounded bg-[var(--v2-travel-aqua-tint)] px-2 py-0.5 text-[11px] font-semibold text-[var(--v2-travel-secondary)]">Halal Dining</span>
                                </div>
                            </div>
                            <div class="mt-4 flex items-end justify-between border-t border-[var(--v2-border)] pt-3.5">
                                <span class="text-xs font-medium text-[var(--v2-ink-muted)]">5 Hari · Min. 2 Pax</span>
                                <div class="text-right">
                                    <p class="text-[11px] text-[var(--v2-ink-muted)]">Mulai dari</p>
                                    <p class="tabular-nums text-lg font-extrabold text-[var(--v2-travel-primary)]">Rp 14.900.000</p>
                                </div>
                            </div>
                        </div>
                    </article>

                    {{-- 6B. Umrah OTA Card (Unified White Card + Kiswah Gold & Charcoal Accent) --}}
                    <article class="flex flex-col justify-between overflow-hidden rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] transition-shadow hover:shadow-md">
                        <div class="h-1 w-full bg-[var(--v2-umrah-gold)]"></div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[var(--v2-umrah-gold-tint)] px-2.5 py-1 text-[11px] font-bold text-[var(--v2-umrah-gold-text)]">
                                        <x-tabler-building-mosque class="size-3.5" aria-hidden="true" />
                                        <span>Umrah Private · 9 Hari</span>
                                    </span>
                                    <span class="text-xs font-semibold text-[var(--v2-ink-muted)]">Jadwal Fleksibel</span>
                                </div>

                                <h3 class="mt-3 line-clamp-2 text-base font-extrabold text-[var(--v2-ink)]">
                                    Paket Nyaman — Grand Plaza Al Madinah &amp; Makkah ★4–5
                                </h3>

                                <div class="mt-4 grid grid-cols-2 gap-2 rounded-lg bg-[var(--v2-canvas)] p-3 text-xs text-[var(--v2-ink-body)]">
                                    <span class="inline-flex items-center gap-1.5">
                                        <x-tabler-bed class="size-4 text-[var(--v2-umrah-gold-text)]" aria-hidden="true" />
                                        <span>Quad / Double Room</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <x-tabler-plane-departure class="size-4 text-[var(--v2-umrah-gold-text)]" aria-hidden="true" />
                                        <span>Saudia / Garuda Direct</span>
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-[var(--v2-border)] pt-3.5">
                                <div>
                                    <p class="text-[11px] text-[var(--v2-ink-muted)]">Mulai per jamaah</p>
                                    <p class="tabular-nums text-lg font-extrabold text-[var(--v2-umrah-primary)]">Rp 32.500.000</p>
                                </div>
                                <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-umrah-gold)] px-4 py-2 text-xs font-bold text-[var(--v2-umrah-primary)] hover:opacity-90">
                                    <span>Lihat Paket</span>
                                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- 6C. Visa OTA Card (Clean Utility Card, NO Passport Scan) --}}
                    <article class="flex flex-col justify-between rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5 transition-shadow hover:shadow-md">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-[var(--v2-travel-aqua-tint)] px-2.5 py-1 text-[11px] font-bold text-[var(--v2-travel-secondary)]">
                                    <x-tabler-e-passport class="size-3.5" aria-hidden="true" />
                                    <span>Visa · Mesir</span>
                                </span>
                                <span class="font-mono-code text-[11px] font-semibold text-[var(--v2-ink-muted)]">14–21 Hari Kerja</span>
                            </div>

                            <h3 class="mt-3 line-clamp-2 text-base font-extrabold text-[var(--v2-ink)]">
                                Visa Pelajar Al-Azhar (Reguler)
                            </h3>

                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <span class="rounded bg-[var(--v2-canvas)] px-2 py-1 text-[11px] font-semibold text-[var(--v2-ink-body)]">Cek Berkas</span>
                                <span class="rounded bg-[var(--v2-canvas)] px-2 py-1 text-[11px] font-semibold text-[var(--v2-ink-body)]">Pendampingan Kedutaan</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-[var(--v2-border)] pt-3.5">
                            <span class="text-xs font-semibold text-[var(--v2-travel-secondary)]">Konsultasi Syarat Gratis</span>
                            <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-travel-secondary)] px-4 py-2 text-xs font-bold text-white hover:opacity-90">
                                <span>Lihat Detail</span>
                                <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                            </button>
                        </div>
                    </article>

                    {{-- 6D. Transport OTA Card --}}
                    <article class="flex flex-col justify-between rounded-xl border border-[var(--v2-border)] bg-[var(--v2-surface)] p-5 transition-shadow hover:shadow-md">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-md bg-[var(--v2-travel-tint)] px-2.5 py-1 text-[11px] font-bold text-[var(--v2-travel-primary)]">
                                    <x-tabler-car class="size-3.5" aria-hidden="true" />
                                    <span>Sewa Mobil + Driver</span>
                                </span>
                                <span class="text-xs font-bold text-emerald-700">Tersedia</span>
                            </div>

                            <h3 class="mt-3 text-base font-extrabold text-[var(--v2-ink)]">
                                Toyota Innova Zenix Q Hybrid
                            </h3>

                            <div class="mt-3 grid grid-cols-3 gap-2 rounded-lg bg-[var(--v2-canvas)] p-3 text-xs font-semibold text-[var(--v2-ink)]">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-tabler-users class="size-4 text-[var(--v2-travel-primary)]" aria-hidden="true" />
                                    <span>6 Kursi</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-tabler-luggage class="size-4 text-[var(--v2-travel-primary)]" aria-hidden="true" />
                                    <span>4 Koper</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-tabler-steering-wheel class="size-4 text-[var(--v2-travel-primary)]" aria-hidden="true" />
                                    <span>Driver</span>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-[var(--v2-border)] pt-3.5">
                            <div>
                                <p class="text-[11px] text-[var(--v2-ink-muted)]">Mulai per hari</p>
                                <p class="tabular-nums text-lg font-extrabold text-[var(--v2-travel-primary)]">Rp 1.350.000</p>
                            </div>
                            <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-travel-primary)] px-4 py-2 text-xs font-bold text-white hover:bg-[var(--v2-travel-primary-hover)]">
                                <span>Pilih Unit</span>
                                <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                            </button>
                        </div>
                    </article>
                </div>

                {{-- 4-Col Popular Destinations Strip --}}
                @php
                    $destCards = [
                        ['name' => 'Indonesia', 'offers' => '18 Armada · 31 Destinasi', 'img' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80'],
                        ['name' => 'Arab Saudi', 'offers' => '28 Paket Umrah', 'img' => 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=600&q=80'],
                        ['name' => 'Uni Emirat Arab', 'offers' => 'Dubai & Abu Dhabi', 'img' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=600&q=80'],
                        ['name' => 'Mesir', 'offers' => '9 Layanan Visa & Tour', 'img' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?auto=format&fit=crop&w=600&q=80'],
                    ];
                @endphp

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($destCards as $dest)
                        <div class="group relative aspect-[4/3] overflow-hidden rounded-xl bg-[var(--v2-ink)]">
                            <img src="{{ $dest['img'] }}" alt="{{ $dest['name'] }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                            <div class="absolute inset-x-4 bottom-3.5 text-white">
                                <p class="text-base font-extrabold">{{ $dest['name'] }}</p>
                                <p class="text-xs text-white/85">{{ $dest['offers'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- SECTION 7: FOOTER & CTA ATMOSPHERE COMPARISON --}}
            <section id="ota-footer" class="scroll-mt-24 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-[var(--v2-ink)] sm:text-2xl">
                        7. Blok Penutup &amp; Footer (Travel vs Umrah)
                    </h2>
                    <p class="mt-1 text-sm text-[var(--v2-ink-body)]">
                        Struktur kompak dengan aksen warna sesuai sub-brand tanpa pengulangan CTA berlebihan.
                    </p>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    <div class="rounded-xl bg-[var(--v2-ink)] p-6 text-white">
                        <span class="font-mono-code text-xs text-[#88CFD0]">Travel Footer · #0F294D + #4F5BD5</span>
                        <h3 class="mt-3 text-lg font-extrabold">Siap menyusun itinerary perjalanan?</h3>
                        <p class="mt-1.5 text-xs leading-5 text-slate-300">Konsultasikan kebutuhan tour, visa, atau armada privat langsung bersama tim Baharsyah Jelajah.</p>
                        <div class="mt-4 flex flex-wrap gap-2.5">
                            <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-travel-primary)] px-4 py-2 text-xs font-bold text-white hover:bg-[var(--v2-travel-primary-hover)]">
                                <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                                <span>Chat WhatsApp</span>
                            </button>
                            <button type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 px-4 py-2 text-xs font-bold text-white hover:bg-white/10">
                                <span>Hubungi Kami</span>
                            </button>
                        </div>
                    </div>

                    <div class="rounded-xl bg-[var(--v2-umrah-primary)] p-6 text-white">
                        <span class="font-mono-code text-xs text-[var(--v2-umrah-gold)]">Umrah Footer · #1F1F1F + #FFC000</span>
                        <h3 class="mt-3 text-lg font-extrabold">Konsultasi keberangkatan Umrah</h3>
                        <p class="mt-1.5 text-xs leading-5 text-neutral-300">Dapatkan jadwal keberangkatan terbaru, pilihan kamar dekat Haram, dan rincian biaya yang transparan.</p>
                        <div class="mt-4 flex flex-wrap gap-2.5">
                            <button type="button" class="inline-flex items-center gap-1.5 rounded-lg bg-[var(--v2-umrah-gold)] px-4 py-2 text-xs font-bold text-[var(--v2-umrah-primary)] hover:opacity-90">
                                <x-tabler-brand-whatsapp class="size-4" aria-hidden="true" />
                                <span>Konsultasi Pembimbing</span>
                            </button>
                            <button type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 px-4 py-2 text-xs font-bold text-white hover:bg-white/10">
                                <span>Lihat Paket Umrah</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</x-layouts::app>
