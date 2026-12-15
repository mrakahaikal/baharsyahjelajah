@php
    $supportedLocales = ['id', 'ms', 'en'];
    $routeLocale = request()->route('locale');
    $segmentLocale = request()->segment(1);
    $locale = in_array($routeLocale, $supportedLocales, true)
        ? $routeLocale
        : (in_array($segmentLocale, $supportedLocales, true) ? $segmentLocale : 'id');

    $statusCode = (int) ($statusCode ?? 500);
    $isServerError = $statusCode >= 500;

    $copy = [
        'id' => [
            'home' => 'Kembali ke Beranda',
            'tour' => 'Lihat Paket Tour',
            'blog' => 'Baca Panduan',
            'contact' => 'Hubungi Tim',
            'reload' => 'Muat ulang halaman',
            '4xx' => [
                'label' => 'Rute tidak ditemukan',
                'title' => 'Arah perjalanan ini belum tersedia.',
                'description' => 'Tautan mungkin berubah, halaman sudah dipindahkan, atau alamat yang dibuka belum tepat. Anda bisa kembali ke katalog utama dan melanjutkan eksplorasi dari sana.',
            ],
            '5xx' => [
                'label' => 'Sistem sedang dirapikan',
                'title' => 'Ada kendala sementara di sisi sistem.',
                'description' => 'Kami sedang memulihkan halaman ini. Coba muat ulang dalam beberapa saat, atau hubungi tim jika Anda perlu bantuan memilih rute perjalanan.',
            ],
        ],
        'en' => [
            'home' => 'Back to Home',
            'tour' => 'Browse Tours',
            'blog' => 'Read Guides',
            'contact' => 'Contact Team',
            'reload' => 'Reload page',
            '4xx' => [
                'label' => 'Route not found',
                'title' => 'This travel route is not available yet.',
                'description' => 'The link may have changed, the page may have moved, or the address may be incorrect. You can return to the main catalog and continue from there.',
            ],
            '5xx' => [
                'label' => 'System is being restored',
                'title' => 'There is a temporary system issue.',
                'description' => 'We are restoring this page. Try reloading in a moment, or contact the team if you need help choosing a travel route.',
            ],
        ],
        'ms' => [
            'home' => 'Kembali ke Utama',
            'tour' => 'Lihat Pakej Tour',
            'blog' => 'Baca Panduan',
            'contact' => 'Hubungi Pasukan',
            'reload' => 'Muat semula halaman',
            '4xx' => [
                'label' => 'Laluan tidak ditemui',
                'title' => 'Arah perjalanan ini belum tersedia.',
                'description' => 'Pautan mungkin berubah, halaman sudah dipindahkan, atau alamat yang dibuka belum tepat. Anda boleh kembali ke katalog utama dan meneruskan carian dari sana.',
            ],
            '5xx' => [
                'label' => 'Sistem sedang dipulihkan',
                'title' => 'Terdapat masalah sementara pada sistem.',
                'description' => 'Kami sedang memulihkan halaman ini. Cuba muat semula sebentar lagi, atau hubungi pasukan jika anda perlukan bantuan memilih laluan perjalanan.',
            ],
        ],
    ];

    $localized = $copy[$locale] ?? $copy['id'];
    $variant = $isServerError ? '5xx' : '4xx';
    $message = $localized[$variant];

    $homeUrl = route('home', ['locale' => $locale]);
    $tourUrl = route('tour.index', ['locale' => $locale]);
    $blogUrl = route('blog.index', ['locale' => $locale]);
    $contactUrl = route('contact.index', ['locale' => $locale]);
    $illustrationPath = $isServerError ? 'images/errors/error-500.png' : 'images/errors/error-404.png';
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <title>{{ $statusCode }} | Baharsyah Jelajah</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-ota-canvas font-sans text-ota-ink antialiased selection:bg-travel-tint selection:text-travel-primary">
    <header class="border-b border-ota-border bg-ota-surface">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ $homeUrl }}" class="inline-flex rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary" aria-label="Baharsyah Jelajah">
                <img src="{{ asset('images/logo-baharsyah-jelajah.webp') }}" alt="Baharsyah Jelajah" width="160" height="40" class="h-9 w-auto">
            </a>

            <span class="rounded-lg border border-ota-border bg-ota-canvas px-3 py-1.5 text-xs font-bold text-ota-muted">
                Error {{ $statusCode }}
            </span>
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <div class="w-full max-w-5xl overflow-hidden rounded-2xl border border-ota-border bg-ota-surface shadow-sm">
            <div class="h-[3px] w-full bg-[linear-gradient(90deg,#7976E0_0%,#83B2D5_45%,#88CFD0_75%,#B48ECB_100%)]" aria-hidden="true"></div>

            <div class="grid items-center gap-8 p-6 sm:p-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)]">
                <div>
                    <p class="text-xs font-bold text-travel-primary">
                        {{ $statusCode }} &middot; {{ $message['label'] }}
                    </p>

                    <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-ota-ink sm:text-3xl">
                        {{ $message['title'] }}
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-ota-body sm:text-base">
                        {{ $message['description'] }}
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <a href="{{ $homeUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-travel-primary px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                            <x-tabler-home class="size-4" aria-hidden="true" />
                            <span>{{ $localized['home'] }}</span>
                        </a>

                        @if($isServerError)
                            <a href="{{ url()->current() }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-ota-border bg-ota-surface px-5 py-3 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                <x-tabler-refresh class="size-4" aria-hidden="true" />
                                <span>{{ $localized['reload'] }}</span>
                            </a>
                        @else
                            <a href="{{ $tourUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-ota-border bg-ota-surface px-5 py-3 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                <x-tabler-map-2 class="size-4" aria-hidden="true" />
                                <span>{{ $localized['tour'] }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-ota-border/70 bg-ota-canvas p-4">
                    <img
                        src="{{ asset($illustrationPath) }}"
                        alt="{{ $message['label'] }}"
                        width="640"
                        height="480"
                        class="mx-auto aspect-[4/3] w-full max-w-sm rounded-lg object-contain"
                    >
                </div>
            </div>

            <nav class="grid divide-y divide-ota-border border-t border-ota-border bg-ota-canvas/60 sm:grid-cols-3 sm:divide-x sm:divide-y-0" aria-label="Error recovery navigation">
                <a href="{{ $tourUrl }}" class="group flex items-center justify-between gap-3 px-6 py-4 text-sm font-semibold text-ota-body transition-colors hover:bg-ota-subtle hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary">
                    <span class="inline-flex items-center gap-2.5">
                        <x-tabler-map-2 class="size-4 text-travel-primary" aria-hidden="true" />
                        <span>{{ $localized['tour'] }}</span>
                    </span>
                    <x-tabler-chevron-right class="size-4 text-ota-muted transition-transform group-hover:translate-x-0.5 group-hover:text-travel-primary" aria-hidden="true" />
                </a>

                <a href="{{ $blogUrl }}" class="group flex items-center justify-between gap-3 px-6 py-4 text-sm font-semibold text-ota-body transition-colors hover:bg-ota-subtle hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary">
                    <span class="inline-flex items-center gap-2.5">
                        <x-tabler-article class="size-4 text-travel-secondary" aria-hidden="true" />
                        <span>{{ $localized['blog'] }}</span>
                    </span>
                    <x-tabler-chevron-right class="size-4 text-ota-muted transition-transform group-hover:translate-x-0.5 group-hover:text-travel-primary" aria-hidden="true" />
                </a>

                <a href="{{ $contactUrl }}" class="group flex items-center justify-between gap-3 px-6 py-4 text-sm font-semibold text-ota-body transition-colors hover:bg-ota-subtle hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary">
                    <span class="inline-flex items-center gap-2.5">
                        <x-tabler-message-circle class="size-4 text-travel-primary" aria-hidden="true" />
                        <span>{{ $localized['contact'] }}</span>
                    </span>
                    <x-tabler-chevron-right class="size-4 text-ota-muted transition-transform group-hover:translate-x-0.5 group-hover:text-travel-primary" aria-hidden="true" />
                </a>
            </nav>
        </div>
    </main>
</body>
</html>
