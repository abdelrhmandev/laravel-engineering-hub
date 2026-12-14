@php
    $locale = app()->getLocale();

    $title = $pageBlock->getValueForKey('title') ?? '';
    $subtitle = $pageBlock->getValueForKey('sub_title') ?? '';

    $relationField = $block->fields->firstWhere('type', 'relation');

    $items = $relationField ? $pageBlock->resolveRelationField($relationField) ?? [] : [];
@endphp

<section class="faq-block" aria-label="{{ $block->title[$locale] ?? '' }}">
    <div class="faq-block__inner">

        <div class="faq-block__header">

            @if ($title[$locale] ?? false)
                <div class="faq-block__eyebrow" data-reveal>
                    {{ $title[$locale] }}
                </div>
            @endif

            @if ($subtitle[$locale] ?? false)
                <h2 class="faq-block__heading" data-reveal>
                    {{ $subtitle[$locale] }}
                </h2>
            @endif

        </div>

        @if (count($items))
            <div class="faq-page__list" id="faq-list" data-accordion data-reveal>

                @foreach ($items as $index => $item)
                    @php
                        $translation = $item->translate;
                        $question = $translation?->question ?? '';
                        $answer = $translation?->answer ?? '';
                    @endphp

                    <div class="faq-page__item">

                        <button class="faq-block__trigger" data-accordion-trigger="faq-{{ $index }}"
                            aria-expanded="false">
                            <span class="faq-block__question">
                                {{ $question }}
                            </span>

                            <span class="faq-block__icon" aria-hidden="true"></span>
                        </button>

                        <div class="faq-block__panel hidden" data-accordion-panel="faq-{{ $index }}">
                            <p class="faq-block__answer">
                                {{ $answer }}
                            </p>
                        </div>

                    </div>
                @endforeach

            </div>

            <div class="faq-block__cta-wrap" data-reveal>
                <a href="{{ route('pages.show', 'faq') }}" class="faq-block__cta">
                    {{ __('See all questions →') }}
                </a>
            </div>
        @endif

    </div>
</section>
