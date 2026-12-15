@props(['faqs'])

@if($faqs->isNotEmpty())
    <section id="faq" class="scroll-mt-24 border-t border-ota-border bg-ota-canvas py-12 sm:py-16" aria-labelledby="faq-heading">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[0.75fr_1.25fr] lg:gap-12 lg:px-8">
            <div class="lg:sticky lg:top-24 lg:self-start">
                <h2 id="faq-heading" class="text-balance text-xl font-extrabold tracking-tight text-ota-ink sm:text-2xl">{{ __('home.faq.title') }}</h2>
                <p class="mt-2 max-w-lg text-sm leading-6 text-ota-body">{{ __('home.faq.subtitle') }}</p>
            </div>

            <div class="divide-y divide-ota-border overflow-hidden rounded-xl border border-ota-border bg-ota-surface">
                @foreach($faqs as $faq)
                    <details name="home-faq" class="group px-5 py-4 sm:px-6 sm:py-5">
                        <summary class="flex min-h-10 cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold leading-6 text-ota-ink transition-colors hover:text-travel-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-travel-primary sm:text-base">
                            <span>{{ $faq->question }}</span>
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg border border-ota-border bg-ota-canvas text-ota-muted transition-colors group-open:border-travel-primary group-open:bg-travel-primary group-open:text-white">
                                <x-tabler-plus class="size-4 transition-transform duration-200 group-open:rotate-45" aria-hidden="true" />
                            </span>
                        </summary>
                        <p class="max-w-3xl pr-10 pt-3 text-sm leading-6 text-ota-body">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
