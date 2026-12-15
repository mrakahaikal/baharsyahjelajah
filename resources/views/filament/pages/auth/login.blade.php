<x-filament-panels::page.simple :heading="''" :subheading="''">
    <div class="bj-login-accent" aria-hidden="true"></div>

    <div class="bj-login-body">
        <div class="bj-login-header">
            <img
                src="{{ asset('images/logo-baharsyah-jelajah.webp') }}"
                alt="Baharsyah Jelajah"
                class="bj-login-logo"
            />
            <h1 class="bj-login-title">
                {{ $this->getHeading() }}
            </h1>
            @if (filled($subheading = $this->getSubheading()))
                <p class="bj-login-subtitle">
                    {{ $subheading }}
                </p>
            @endif
        </div>

        <div class="bj-login-form">
            {{ $this->content }}
        </div>

        <div class="bj-login-footer">
            <a href="{{ url('/') }}" class="bj-login-back-link">
                <x-tabler-arrow-left class="bj-login-back-icon" aria-hidden="true" />
                <span>Kembali ke situs utama</span>
            </a>
            <span class="bj-login-copyright">&copy; {{ date('Y') }} Baharsyah Jelajah</span>
        </div>
    </div>
</x-filament-panels::page.simple>
