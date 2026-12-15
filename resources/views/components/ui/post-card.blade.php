@props([
    'post',
    'locale' => app()->getLocale(),
    'imageHeight' => 'h-52',
    'featured' => false,
    'stretch' => true,
    'layout' => 'vertical',
    'priority' => false,
])

@php
    $publishedAt = $post->published_at ?? $post->created_at;
    $excerpt = $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content ?? ''), 140);
    $isHorizontal = $layout === 'horizontal';
    $cardClass = 'group grid min-w-0 overflow-hidden rounded-xl border border-ota-border bg-ota-surface transition-shadow duration-200 hover:shadow-md';
    $cardClass .= $isHorizontal ? ' md:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]' : ' grid-rows-[auto_minmax(0,1fr)]';
    $cardClass = $stretch ? $cardClass.' h-full' : $cardClass;
    $resolvedImageHeight = $isHorizontal ? 'h-64 sm:h-80 md:h-full md:min-h-96' : $imageHeight;
    $postUrl = route('blog.show', ['locale' => $locale, 'post' => $post->localizedSlug($locale)]);
@endphp

<article {{ $attributes->merge([
    'class' => $cardClass,
]) }}>
    <a href="{{ $postUrl }}" class="relative block overflow-hidden bg-ota-subtle focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-travel-primary" aria-label="{{ $post->title }}">
        <x-ui.resilient-image
            :src="$post->cover_image_url"
            :alt="$post->title"
            :width="$featured ? 920 : 640"
            :height="$featured ? 560 : 420"
            :$priority
            class="{{ $resolvedImageHeight }}"
            image-class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
        />

        @if($post->category)
            <span class="absolute left-3 top-3 rounded-md bg-ota-ink/90 px-2.5 py-1 text-[11px] font-bold text-white">
                {{ $post->category->name }}
            </span>
        @endif
    </a>

    <div class="flex min-w-0 flex-col p-5 {{ $featured ? 'sm:p-6' : '' }}">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium text-ota-muted">
            @if($publishedAt)
                <span class="inline-flex items-center gap-1.5">
                    <x-tabler-calendar-event class="size-3.5" aria-hidden="true" />
                    <time datetime="{{ $publishedAt->toDateString() }}">
                        {{ $publishedAt->translatedFormat('d M Y') }}
                    </time>
                </span>
            @endif

            @if($post->author)
                <span class="inline-flex items-center gap-1.5">
                    <span aria-hidden="true">&bull;</span>
                    <span>{{ $post->author->name }}</span>
                </span>
            @endif
        </div>

        <h3 class="mt-2.5 line-clamp-2 font-extrabold leading-snug text-ota-ink transition-colors group-hover:text-travel-primary {{ $featured ? 'text-xl sm:text-2xl' : 'text-base' }}">
            <a href="{{ $postUrl }}" class="focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary">
                {{ $post->title }}
            </a>
        </h3>

        <p class="mt-2 text-sm leading-6 text-ota-body {{ $featured ? 'line-clamp-3' : 'line-clamp-2' }}">
            {{ $excerpt }}
        </p>

        <a
            href="{{ $postUrl }}"
            class="mt-auto inline-flex w-fit items-center gap-1.5 pt-4 text-sm font-bold text-travel-primary transition-colors hover:text-travel-primary-hover focus-visible:rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary"
        >
            <span>{{ __('frontend.blog.read_more') }}</span>
            <x-tabler-arrow-right class="size-4 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true" />
        </a>
    </div>
</article>
