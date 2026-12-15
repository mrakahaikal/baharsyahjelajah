@php
    $isUmrah = request()->routeIs('umroh.*');
    $accentIconClass = $isUmrah ? 'text-umrah-gold-bright' : 'text-[#88CFD0]';
    $focusOutlineClass = $isUmrah ? 'focus-visible:outline-umrah-gold-bright' : 'focus-visible:outline-travel-primary';
@endphp

<footer id="site-footer" class="scroll-mt-20 border-t border-white/10 text-white {{ $isUmrah ? 'bg-umrah-primary' : 'bg-ota-ink' }}">
    @if($isUmrah)
        <div class="h-[2px] w-full bg-umrah-gold-bright"></div>
    @endif

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 border-b border-white/10 py-9 md:grid-cols-[minmax(0,1fr)_auto] md:items-center lg:py-10">
            <div class="max-w-2xl">
                <h2 class="text-balance text-xl font-extrabold text-white sm:text-2xl">{{ $ctaTitle }}</h2>
                <p class="mt-2 text-sm leading-6 text-white/75">{{ $ctaDescription }}</p>
            </div>

            @if($ctaUrl)
                <a
                    href="{{ $ctaUrl }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg px-5 py-3 text-sm font-bold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 md:w-auto {{ $focusOutlineClass }} {{ $isUmrah ? 'bg-umrah-gold-bright text-umrah-primary hover:opacity-90' : 'bg-travel-primary text-white hover:bg-travel-primary-hover' }}"
                >
                    <span>{{ $ctaLabel }}</span>
                    <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                </a>
            @endif
        </div>

        <div class="grid gap-10 py-10 lg:grid-cols-[minmax(16rem,0.8fr)_minmax(0,1.6fr)] lg:gap-14 lg:py-14">
            <div class="flex flex-col gap-8">
                <div>
                    <a href="{{ route('home', ['locale' => $locale]) }}" class="inline-flex rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 {{ $focusOutlineClass }}" aria-label="Baharsyah Jelajah">
                        <x-shared::application-logo inverted />
                    </a>
                    <p class="mt-4 max-w-md text-sm leading-6 text-white/75">{{ $brandDescription }}</p>
                </div>

                @if($contactItems)
                    <div>
                        <h2 class="text-sm font-bold text-white">{{ $contactTitle }}</h2>
                        <ul class="mt-3.5 flex flex-col gap-3">
                            @foreach($contactItems as $item)
                                <li class="flex min-w-0 items-start gap-3 text-sm leading-6 text-white/75">
                                    @if($item['icon'] === 'message')
                                        <x-tabler-brand-whatsapp class="mt-0.5 size-4 shrink-0 {{ $accentIconClass }}" aria-hidden="true" />
                                    @elseif($item['icon'] === 'mail')
                                        <x-tabler-mail class="mt-0.5 size-4 shrink-0 {{ $accentIconClass }}" aria-hidden="true" />
                                    @else
                                        <x-tabler-map-pin class="mt-0.5 size-4 shrink-0 {{ $accentIconClass }}" aria-hidden="true" />
                                    @endif

                                    @if(filled($item['url']))
                                        <a href="{{ $item['url'] }}" @if($item['external']) target="_blank" rel="noopener" @endif class="min-w-0 break-words transition-colors hover:text-white focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 {{ $focusOutlineClass }}">
                                            {{ $item['value'] }}
                                        </a>
                                    @else
                                        <span class="min-w-0 break-words">{{ $item['value'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="grid gap-x-8 gap-y-8 sm:grid-cols-2 xl:grid-cols-4">
                @foreach($linkGroups as $group)
                    <nav aria-labelledby="footer-link-group-{{ $loop->index }}">
                        <h2 id="footer-link-group-{{ $loop->index }}" class="text-sm font-bold text-white">{{ $group['title'] }}</h2>
                        <ul class="mt-4 flex flex-col gap-3">
                            @foreach($group['links'] as $link)
                                <li>
                                    <a href="{{ $link['url'] }}" class="inline-flex items-start gap-1.5 text-sm leading-6 text-white/70 transition-colors hover:text-white focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 {{ $focusOutlineClass }}">
                                        <span>{{ $link['label'] }}</span>
                                        @if($group['source'] === 'destinations' && $loop->last)
                                            <x-tabler-arrow-up-right class="mt-1 size-3.5 shrink-0" aria-hidden="true" />
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endforeach
            </div>
        </div>

        @if($socialLinks)
            <div class="grid gap-6 border-t border-white/10 py-7 md:grid-cols-[minmax(0,1fr)_auto] md:items-center">
                <div class="max-w-xl">
                    <h2 class="text-sm font-bold text-white">{{ $socialTitle }}</h2>
                    <p class="mt-1.5 text-sm leading-6 text-white/70">{{ $socialDescription }}</p>
                </div>

                <ul class="flex flex-wrap gap-2" aria-label="Media sosial Baharsyah Jelajah">
                    @foreach($socialLinks as $socialLink)
                        <li>
                            <a href="{{ $socialLink['url'] }}" target="_blank" rel="noopener" class="grid size-10 place-items-center rounded-lg border border-white/15 text-white/75 transition-[background-color,border-color,color] hover:border-white/30 hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 {{ $focusOutlineClass }}">
                                <span class="sr-only">{{ $socialLink['label'] }}</span>
                                @if($socialLink['icon'] === 'instagram')
                                    <x-tabler-brand-instagram class="size-4" aria-hidden="true" />
                                @elseif($socialLink['icon'] === 'facebook')
                                    <x-tabler-brand-facebook class="size-4" aria-hidden="true" />
                                @elseif($socialLink['icon'] === 'youtube')
                                    <x-tabler-brand-youtube class="size-4" aria-hidden="true" />
                                @else
                                    <x-tabler-brand-tiktok class="size-4" aria-hidden="true" />
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col gap-4 border-t border-white/10 py-6 text-xs leading-5 text-white/60 md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ now()->year }} {{ $copyrightText }}</p>

            @if($legalLinks)
                <nav aria-label="Legal">
                    <ul class="flex flex-wrap gap-x-5 gap-y-2">
                        @foreach($legalLinks as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="transition-colors hover:text-white focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 {{ $focusOutlineClass }}">{{ $link['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
    </div>
</footer>
