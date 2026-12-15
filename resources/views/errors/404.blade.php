@php
    $homeUrl = route('home', ['locale' => $locale]);
    $tourUrl = route('tour.index', ['locale' => $locale]);
    $blogUrl = route('blog.index', ['locale' => $locale]);
    $contactUrl = route('contact.index', ['locale' => $locale]);
@endphp

<x-layouts::app
    :title="__('frontend.error.404.seo_title', ['brand' => config('app.name')])"
    robots="noindex, follow"
    :show-floating-whatsapp="false"
>
    <div class="bg-ota-surface">
        <section class="border-b border-ota-border bg-ota-canvas py-10 sm:py-14" aria-labelledby="not-found-heading">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl border border-ota-border bg-ota-surface shadow-sm">
                    <div class="h-[3px] w-full bg-[linear-gradient(90deg,#7976E0_0%,#83B2D5_45%,#88CFD0_75%,#B48ECB_100%)]" aria-hidden="true"></div>

                    <div class="grid items-center gap-8 p-6 sm:p-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
                        <div>
                            <p class="text-xs font-bold text-travel-primary">
                                404 &middot; {{ __('frontend.error.404.eyebrow') }}
                            </p>

                            <h1 id="not-found-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-ota-ink sm:text-3xl lg:text-4xl">
                                {{ __('frontend.error.404.title') }}
                            </h1>

                            <p class="mt-3 max-w-2xl text-sm leading-7 text-ota-body sm:text-base">
                                {{ __('frontend.error.404.description') }}
                            </p>

                            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                                <a href="{{ $homeUrl }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-travel-primary px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-travel-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary sm:w-fit">
                                    <x-tabler-home class="size-4" aria-hidden="true" />
                                    <span>{{ __('frontend.error.404.back_home') }}</span>
                                </a>
                                <a href="{{ $tourUrl }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-ota-border bg-ota-surface px-5 py-3 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary sm:w-fit">
                                    <x-tabler-compass class="size-4" aria-hidden="true" />
                                    <span>{{ __('frontend.error.404.browse_tours') }}</span>
                                </a>
                            </div>

                            <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-ota-border pt-4 text-xs text-ota-muted">
                                <span class="font-semibold text-ota-ink">{{ __('frontend.error.404.quick_help') }}</span>
                                <span>{{ __('frontend.error.404.quick_help_description') }}</span>
                                <a href="{{ $contactUrl }}" class="inline-flex items-center gap-1 font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                    <span>{{ __('frontend.error.404.contact') }}</span>
                                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                                </a>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-ota-border/70 bg-ota-canvas p-4">
                            <img
                                src="{{ asset('images/errors/error-404.png') }}"
                                alt="{{ __('frontend.error.404.eyebrow') }}"
                                width="640"
                                height="480"
                                class="mx-auto aspect-[4/3] w-full max-w-sm rounded-lg object-contain"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($packages->isNotEmpty())
            <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14 lg:px-8" aria-labelledby="recommended-packages-heading">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <h2 id="recommended-packages-heading" class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">
                        {{ __('frontend.error.404.packages_title') }}
                    </h2>
                    <a href="{{ $tourUrl }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary">
                        <span>{{ __('frontend.error.404.view_all_packages') }}</span>
                        <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                    </a>
                </div>

                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    @foreach($packages as $package)
                        @php
                            $packageUrl = route('tour.package.show', [
                                'locale' => $locale,
                                'tour' => $package->tour->localizedSlug($locale),
                                'package' => $package->localizedSlug($locale),
                            ]);
                        @endphp
                        <article class="group grid overflow-hidden rounded-xl border border-ota-border bg-ota-surface shadow-xs transition-[border-color,box-shadow] hover:border-travel-primary/35 hover:shadow-md sm:grid-cols-[11rem_minmax(0,1fr)]">
                            <a href="{{ $packageUrl }}" class="block aspect-[16/9] overflow-hidden bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-travel-primary sm:aspect-auto" aria-label="{{ $package->name }}">
                                <img src="{{ $package->cover_url }}" alt="{{ $package->name }}" width="440" height="360" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </a>
                            <div class="flex min-w-0 flex-col p-5">
                                <p class="text-xs font-semibold text-travel-primary">{{ $package->tour->name }}</p>
                                <h3 class="mt-1.5 text-base font-bold leading-snug text-ota-ink sm:text-lg">
                                    <a href="{{ $packageUrl }}" class="hover:text-travel-primary focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary">{{ $package->name }}</a>
                                </h3>
                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-medium text-ota-muted">
                                    <span class="inline-flex items-center gap-1.5">
                                        <x-tabler-clock class="size-3.5 text-travel-primary" aria-hidden="true" />
                                        {{ $package->duration_label }}
                                    </span>
                                </div>
                                <a href="{{ $packageUrl }}" class="mt-4 inline-flex w-fit items-center gap-1.5 text-xs font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary">
                                    <span>{{ __('frontend.error.404.package_details') }}</span>
                                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if($posts->isNotEmpty())
            <section class="border-y border-ota-border bg-ota-canvas py-12 sm:py-14" aria-labelledby="recommended-posts-heading">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <h2 id="recommended-posts-heading" class="text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">
                            {{ __('frontend.error.404.posts_title') }}
                        </h2>
                        <a href="{{ $blogUrl }}" class="inline-flex w-fit items-center gap-1.5 text-sm font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary">
                            <span>{{ __('frontend.error.404.view_all_posts') }}</span>
                            <x-tabler-arrow-right class="size-4" aria-hidden="true" />
                        </a>
                    </div>

                    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($posts as $post)
                            @php
                                $postUrl = route('blog.show', ['locale' => $locale, 'post' => $post->localizedSlug($locale)]);
                                $excerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content ?? ''), 130);
                            @endphp
                            <article class="group flex h-full flex-col rounded-xl border border-ota-border bg-ota-surface p-5 shadow-xs transition-[border-color,box-shadow] hover:border-travel-primary/35 hover:shadow-md sm:p-6">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold text-ota-muted">
                                    @if($post->category)
                                        <span class="text-travel-primary">{{ $post->category->name }}</span>
                                    @endif
                                    @if($post->published_at)
                                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-base font-bold leading-snug text-ota-ink group-hover:text-travel-primary sm:text-lg">
                                    <a href="{{ $postUrl }}" class="focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary">{{ $post->title }}</a>
                                </h3>
                                @if($excerpt)
                                    <p class="mt-2.5 line-clamp-3 text-sm leading-6 text-ota-body">{{ $excerpt }}</p>
                                @endif
                                <a href="{{ $postUrl }}" class="mt-auto inline-flex w-fit items-center gap-1.5 pt-4 text-xs font-bold text-travel-primary hover:text-travel-primary-hover focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-travel-primary">
                                    <span>{{ __('frontend.blog.read_more') }}</span>
                                    <x-tabler-arrow-right class="size-3.5" aria-hidden="true" />
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($packages->isEmpty() && $posts->isEmpty())
            <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8" aria-labelledby="recovery-options-heading">
                <div class="rounded-xl border border-ota-border bg-ota-canvas/60 p-6 sm:flex sm:items-center sm:justify-between sm:gap-8">
                    <div>
                        <h2 id="recovery-options-heading" class="text-lg font-extrabold text-ota-ink sm:text-xl">{{ __('frontend.error.404.empty_title') }}</h2>
                        <p class="mt-1.5 max-w-2xl text-sm leading-6 text-ota-body">{{ __('frontend.error.404.empty_description') }}</p>
                    </div>
                    <div class="mt-5 flex flex-col gap-3 sm:mt-0 sm:shrink-0 sm:flex-row">
                        <a href="{{ $tourUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-ota-border bg-ota-surface px-4 py-2.5 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">{{ __('frontend.error.404.browse_tours') }}</a>
                        <a href="{{ $blogUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-ota-border bg-ota-surface px-4 py-2.5 text-sm font-bold text-ota-ink transition-colors hover:bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">{{ __('frontend.error.404.read_guides') }}</a>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-layouts::app>
