@php
    $locale = app()->getLocale();

    $title = $pageBlock->getValueForKey('title') ?? '';
    $subtitle = $pageBlock->getValueForKey('sub_title') ?? '';

    $relationField = $block->fields->firstWhere('type', 'relation');

    $items = $relationField ? $pageBlock->resolveRelationField($relationField) ?? collect() : collect();

    $previewLimit = 120;
    $initialLimit = 6;
    $blockId = 'testimonials-' . $pageBlock->id;

    $hasMore = $items->count() > $initialLimit;
@endphp

<style>
    .testimonials-block__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 2rem;
    }

    .tb-quote-card__quote-container {
        position: relative;
    }

    /* Quote mark */
    .tb-quote-card__mark {
        font-size: 1.25rem;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    /* Show More / Show Less */
    .tb-testimonial-more {
        margin-top: 8px;
    }

    .tb-testimonial-more summary {
        display: inline-block;
        cursor: pointer;
        list-style: none;
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
    }

    .tb-testimonial-more summary::-webkit-details-marker {
        display: none;
    }

    .tb-testimonial-more summary:hover {
        text-decoration: underline;
    }

    .tb-testimonial-more__content {
        margin-top: 12px;
        line-height: 1.7;
    }

    .tb-testimonial-more .tb-show-less {
        display: none;
    }

    .tb-testimonial-more[open] .tb-show-more {
        display: none;
    }

    .tb-testimonial-more[open] .tb-show-less {
        display: inline;
    }

    /* Load More */
    .testimonials-block__pagination {
        display: flex;
        justify-content: center;
        margin-top: 2.5rem;
    }

    .testimonials-block__pagination [data-testimonials-load-more] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 150px;
        padding: 0.85rem 1.75rem;
        border: 1px solid currentColor;
        border-radius: 999px;
        background: transparent;
        color: inherit;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.25s ease;
    }

    .testimonials-block__pagination [data-testimonials-load-more]:hover {
        transform: translateY(-2px);
    }

    .testimonials-block__pagination [data-testimonials-load-more]:focus-visible {
        outline: 2px solid currentColor;
        outline-offset: 4px;
    }

    .testimonials-block__pagination [data-testimonials-load-more]:active {
        transform: translateY(0);
    }

    .testimonials-block__card[hidden] {
        display: none !important;
    }

    @media (max-width: 768px) {
        .testimonials-block__grid {
            grid-template-columns: 1fr;
        }

        .testimonials-block__pagination {
            margin-top: 1.75rem;
        }

        .testimonials-block__pagination [data-testimonials-load-more] {
            width: 100%;
            max-width: 280px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .testimonials-block__pagination [data-testimonials-load-more] {
            transition: none;
        }
    }
</style>

<section class="testimonials-block" id="{{ $blockId }}">
    <div class="testimonials-block__inner">

        <div class="testimonials-block__header revealed" data-reveal="">
            <div class="testimonials-block__eyebrow">
                {{ $title[$locale] ?? '' }}
            </div>

            <h2 class="testimonials-block__heading">
                {{ $subtitle[$locale] ?? '' }}
            </h2>
        </div>

        @if ($items->isNotEmpty())
            <div class="testimonials-block__grid" data-testimonials-grid>
                @foreach ($items as $index => $item)
                    @php
                        $content = $item->translate?->content ?? '';
                        $author = $item->translate?->title ?? '';
                        $company = $item->translate?->company ?? '';
                        $position = $item->translate?->position ?? '';

                        $isLong = mb_strlen($content) > $previewLimit;

                        $preview = $isLong ? rtrim(mb_substr($content, 0, $previewLimit)) . '...' : $content;
                    @endphp

                    <div class="tb-quote-card testimonials-block__card" data-testimonial-item data-reveal=""
                        @if ($index >= $initialLimit) hidden @endif
                        style="transition-delay: {{ 200 * ($index + 1) }}ms;">
                        <div class="tb-quote-card__mark" aria-hidden="true">"</div>

                        <div class="tb-quote-card__quote-container">
                            @if ($isLong)
                                <p class="tb-quote-card__quote">
                                    {{ $preview }}
                                </p>

                                <details class="tb-testimonial-more">
                                    <summary>
                                        <span class="tb-show-more">Show More</span>
                                        <span class="tb-show-less">Show Less</span>
                                    </summary>

                                    <div class="tb-testimonial-more__content">
                                        {{ $content }}
                                    </div>
                                </details>
                            @else
                                <p class="tb-quote-card__quote">
                                    {{ $content }}
                                </p>
                            @endif
                        </div>

                        <div class="tb-quote-card__author-row">
                            <div class="tb-quote-card__avatar-placeholder" aria-hidden="true">
                                {{ strtoupper(mb_substr($author, 0, 1)) }}
                            </div>

                            <div class="tb-quote-card__meta">
                                <span class="tb-quote-card__name">
                                    {{ $author }}
                                </span>

                                <span class="tb-quote-card__title">
                                    {{ $position }}
                                    @if ($position && $company)
                                        -
                                    @endif
                                    {{ $company }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($hasMore)
                <div class="testimonials-block__pagination">
                    <button type="button" data-testimonials-load-more>
                        Load More
                    </button>
                </div>
            @endif
        @endif

    </div>
</section>
