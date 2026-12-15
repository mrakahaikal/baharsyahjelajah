<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Otorisasi Aplikasi — Baharsyah Jelajah OAuth</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-ota-canvas p-4 font-sans text-ota-ink antialiased selection:bg-travel-tint selection:text-travel-primary">
    <div class="w-full max-w-lg overflow-hidden rounded-xl border border-ota-border bg-ota-surface shadow-sm">
        <div class="h-[3px] w-full bg-[linear-gradient(90deg,#7976E0_0%,#83B2D5_45%,#88CFD0_75%,#B48ECB_100%)]"></div>

        <div class="p-6 sm:p-8">
            <div class="flex flex-col gap-3 border-b border-ota-border pb-5 sm:flex-row sm:items-center sm:justify-between">
                <x-shared::application-logo class="h-8 w-auto" />
                <div class="sm:text-right">
                    <h1 class="text-base font-extrabold tracking-tight text-ota-ink">Otorisasi Aplikasi</h1>
                    <p class="text-xs font-medium text-ota-muted">Baharsyah Jelajah OAuth Server</p>
                </div>
            </div>

            <div class="space-y-4 py-6">
                <p class="text-sm leading-6 text-ota-body">
                    Aplikasi <strong class="font-bold text-travel-primary">{{ $client->name }}</strong> meminta izin untuk mengakses akun Anda atas nama:
                </p>

                <div class="flex items-center gap-3 rounded-lg border border-ota-border bg-ota-canvas p-3.5">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-travel-tint text-sm font-extrabold text-travel-primary">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-ota-ink">{{ $user->name }}</p>
                        <p class="truncate text-xs text-ota-muted">{{ $user->email }}</p>
                    </div>
                </div>

                @if (count($scopes) > 0)
                    <div class="space-y-2 pt-1">
                        <p class="text-xs font-bold text-ota-muted">
                            Izin yang Diminta (Scopes)
                        </p>
                        <ul class="space-y-1.5 text-xs text-ota-body">
                            @foreach ($scopes as $scope)
                                <li class="flex items-start gap-2.5 rounded-lg border border-ota-border bg-ota-canvas/70 p-3">
                                    <x-tabler-shield-check class="mt-0.5 size-4 shrink-0 text-travel-secondary" aria-hidden="true" />
                                    <div class="min-w-0">
                                        <span class="font-mono text-xs font-semibold text-ota-ink">{{ $scope->id }}</span>
                                        <p class="mt-0.5 text-[11px] leading-4 text-ota-muted">{{ $scope->description }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-3 border-t border-ota-border pt-5 sm:flex-row">
                {{-- Approve Form --}}
                <form method="post" action="{{ route('passport.authorizations.approve') }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="state" value="{{ $request->input('state') }}" />
                    <input type="hidden" name="client_id" value="{{ $client->id }}" />
                    <input type="hidden" name="auth_token" value="{{ $authToken }}" />
                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-travel-primary px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                    >
                        <x-tabler-check class="size-4" aria-hidden="true" />
                        <span>Izinkan Akses</span>
                    </button>
                </form>

                {{-- Deny Form --}}
                <form method="post" action="{{ route('passport.authorizations.deny') }}" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="state" value="{{ $request->input('state') }}" />
                    <input type="hidden" name="client_id" value="{{ $client->id }}" />
                    <input type="hidden" name="auth_token" value="{{ $authToken }}" />
                    <button
                        type="submit"
                        class="w-full rounded-lg border border-ota-border bg-ota-surface px-4 py-2.5 text-sm font-bold text-ota-body transition-colors hover:bg-ota-canvas hover:text-ota-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
                    >
                        Tolak
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
