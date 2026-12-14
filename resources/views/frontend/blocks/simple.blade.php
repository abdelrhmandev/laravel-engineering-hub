@php
    $locale = app()->getLocale();
    $title = $pageBlock->getValueForKey('tite') ?? [];
    $description = $pageBlock->getValueForKey('description') ?? [];
    $image = $pageBlock->getValueForKey('image') ?? '';
@endphp


@if (($block->settings['view'] ?? null) === 'our-team')

    <section class="team-block">
        <div class="team-block__inner">


            <div class="team-block__img-wrap revealed" data-reveal="">
                @if ($image)
                    <img src="{{ Storage::url($image) }}" alt="The Top Business team — Cairo headquarters"
                        class="team-block__img" loading="lazy" data-alpine-devtools-right-click="">
                @endif


                <div class="team-block__caption"> {!! $title[$locale] !!}</div>
            </div>

        </div>
    </section>
@else
    <section class="contact-block" aria-label="{{ $block->title[app()->getLocale()] ?? '' }}">
        <div class="contact-block__grid">

            <div class="contact-block__left">

                @if ($title)
                    <h2 class="contact-block__heading" data-reveal>
                        {!! $title[$locale] !!}
                    </h2>
                @endif

                @if ($description)
                    <p class="contact-block__intro" data-reveal>
                        {!! $description[$locale] !!}
                    </p>
                @endif

            </div>

        </div>
    </section>
@endif
