@props(['posts', 'locale' => app()->getLocale()])

<section class="border-t border-ota-border bg-ota-surface py-12 sm:py-16" aria-labelledby="blog-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <h2 id="blog-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('home.blog.title') }}</h2>
                <p class="mt-1.5 text-sm leading-6 text-ota-body">{{ __('home.blog.subtitle') }}</p>
            </div>
            <a
                href="{{ route('blog.index', ['locale' => $locale]) }}"
                class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-travel-primary transition-colors hover:text-travel-primary-hover focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
            >
                <span>{{ __('home.blog.view_all') }}</span>
                <x-tabler-arrow-right class="size-4" aria-hidden="true" />
            </a>
        </div>

        @if($posts->isEmpty())
            <div class="mt-8 rounded-xl border border-ota-border bg-ota-canvas px-6 py-10 text-center">
                <h3 class="text-sm font-bold text-ota-ink">{{ __('frontend.blog.empty.title') }}</h3>
                <p class="mt-1.5 text-xs text-ota-muted">{{ __('frontend.blog.empty.subtitle') }}</p>
            </div>
        @elseif($posts->count() === 1)
            <div class="mt-8">
                <x-ui.post-card :post="$posts->first()" :$locale layout="horizontal" featured />
            </div>
        @else
            @php
                $leadPost = $posts->first();
                $leadUrl = route('blog.show', ['locale' => $locale, 'post' => $leadPost->localizedSlug($locale)]);
                $leadDate = $leadPost->published_at ?? $leadPost->created_at;
                $leadExcerpt = $leadPost->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($leadPost->content ?? ''), 120);
            @endphp

            <div class="mt-8 grid gap-5 lg:grid-cols-12 lg:items-stretch">
                {{-- Left: Featured Full-Bleed Cover Card --}}
                <article class="group relative flex min-h-[320px] flex-col justify-between overflow-hidden rounded-xl border border-ota-border bg-ota-ink text-white transition-shadow duration-200 hover:shadow-lg sm:min-h-[360px] lg:col-span-7 lg:h-full">
                    <x-ui.resilient-image
                        :src="$leadPost->cover_image_url"
                        :alt="$leadPost->title"
                        width="920"
                        height="580"
                        class="absolute inset-0 h-full w-full"
                        image-class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-ota-ink/95 via-ota-ink/50 to-ota-ink/15"></div>

                    <div class="relative z-10 flex h-full flex-col justify-between p-6 sm:p-7">
                        <div>
                            @if($leadPost->category)
                                <span class="inline-block rounded-md bg-white/95 px-2.5 py-1 text-[11px] font-bold text-ota-ink">
                                    {{ $leadPost->category->name }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-auto pt-12">
                            @if($leadDate)
                                <p class="inline-flex items-center gap-1.5 text-xs font-medium text-white/80">
                                    <x-tabler-calendar-event class="size-3.5" aria-hidden="true" />
                                    <time datetime="{{ $leadDate->toDateString() }}">{{ $leadDate->translatedFormat('d M Y') }}</time>
                                </p>
                            @endif

                            <h3 class="mt-2 line-clamp-2 text-xl font-extrabold leading-snug text-white sm:text-2xl">
                                <a href="{{ $leadUrl }}" class="focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    {{ $leadPost->title }}
                                    <span class="absolute inset-0 z-10"></span>
                                </a>
                            </h3>

                            @if($leadExcerpt)
                                <p class="mt-2 line-clamp-2 max-w-xl text-sm leading-6 text-white/80">
                                    {{ $leadExcerpt }}
                                </p>
                            @endif

                            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-white">
                                <span>{{ __('frontend.blog.read_more') }}</span>
                                <x-tabler-arrow-right class="size-4 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true" />
                            </span>
                        </div>
                    </div>
                </article>

                {{-- Right: Compact Horizontal Article Cards --}}
                <div class="flex flex-col gap-4 lg:col-span-5">
                    @foreach($posts->skip(1) as $post)
                        @php
                            $postUrl = route('blog.show', ['locale' => $locale, 'post' => $post->localizedSlug($locale)]);
                            $postDate = $post->published_at ?? $post->created_at;
                        @endphp

                        <article class="group relative flex flex-1 items-center gap-4 rounded-xl border border-ota-border bg-ota-canvas/60 p-3.5 transition-colors hover:border-travel-primary/30 hover:bg-ota-surface hover:shadow-sm">
                            <div class="h-24 w-28 shrink-0 overflow-hidden rounded-lg bg-ota-subtle sm:h-28 sm:w-32">
                                <x-ui.resilient-image
                                    :src="$post->cover_image_url"
                                    :alt="$post->title"
                                    width="320"
                                    height="240"
                                    class="h-full w-full"
                                    image-class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($post->category)
                                        <span class="rounded-md bg-travel-tint px-2 py-0.5 text-[11px] font-semibold text-travel-primary">
                                            {{ $post->category->name }}
                                        </span>
                                    @endif
                                    @if($postDate)
                                        <time datetime="{{ $postDate->toDateString() }}" class="text-[11px] font-medium text-ota-muted">
                                            {{ $postDate->translatedFormat('d M Y') }}
                                        </time>
                                    @endif
                                </div>

                                <h3 class="mt-2 line-clamp-2 text-sm font-extrabold leading-snug text-ota-ink transition-colors group-hover:text-travel-primary sm:text-base">
                                    <a href="{{ $postUrl }}" class="focus-visible:rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                                        {{ $post->title }}
                                        <span class="absolute inset-0 z-10"></span>
                                    </a>
                                </h3>

                                <span class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-travel-primary">
                                    <span>{{ __('frontend.blog.read_more') }}</span>
                                    <x-tabler-arrow-right class="size-3.5 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true" />
                                </span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
