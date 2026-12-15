@props(['destination'])

@php
    $destinationImage = $destination->getFirstMedia(
        \App\Models\Destination::MEDIA_COLLECTION_GALLERY,
    );
@endphp

@if($destinationImage)
    <x-ui.lightbox-gallery
        :images="[[
            'src' => $destinationImage->getUrl(),
            'alt' => $destination->name,
            'caption' => $destination->name,
        ]]"
        :alt="$destination->name"
        :label="$destination->name"
        variant="compact"
        {{ $attributes }}
    />
@else
    <figure {{ $attributes->merge(['class' => 'relative aspect-4/3 overflow-hidden rounded-xl bg-ota-ink']) }}>
        <div class="absolute inset-0 grid place-items-center bg-ota-ink/80" aria-hidden="true">
            <x-tabler-photo class="size-6 text-white/40" />
        </div>
        <div class="absolute inset-0 bg-linear-to-t from-ota-ink/90 via-ota-ink/25 to-transparent" aria-hidden="true"></div>
        <figcaption class="absolute inset-x-0 bottom-0 flex items-center gap-1.5 p-3 text-xs font-bold leading-5 text-white sm:text-sm">
            <x-tabler-map-pin class="size-3.5 shrink-0 text-[#88CFD0]" aria-hidden="true" />
            <span class="line-clamp-2">{{ $destination->name }}</span>
        </figcaption>
    </figure>
@endif
