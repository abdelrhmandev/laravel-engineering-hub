@php
    $locale = app()->getLocale();

    $title = $pageBlock->getValueForKey('title') ?? '';
    $subtitle = $pageBlock->getValueForKey('sub_title') ?? '';

    $relationField = $block->fields->firstWhere('type', 'relation');
    $items = $relationField ? $pageBlock->resolveRelationField($relationField) : collect();

    $items = $items ?? collect();

    $limit = $relationField?->settings['relation']['limit'] ?? $items->count();
    $limit = (int) $limit;
@endphp

<section class="services-block" aria-label="{{ $block->title[$locale] ?? '' }}" data-showcase>
    <div class="services-block__header">

        @if ($title[$locale] ?? false)
            <div class="services-block__eyebrow" data-reveal>
                {{ $title[$locale] }}
            </div>
        @endif

        @if ($subtitle[$locale] ?? false)
            <h2 class="services-block__heading" data-reveal>
                {!! $subtitle[$locale] !!}
            </h2>
        @endif

    </div>

    @if ($items->isNotEmpty())
        <div class="services-block__carousel-wrap" data-reveal>

            <div class="services-block__overflow">
                <div class="services-block__track" data-showcase-track>

                    @foreach ($items as $index => $item)
                        @php
                            $itemTitle = $item->translate->title ?? '';
                            $itemDescription = $item->translate->description ?? '';
                            $itemImage = $item->image ?? '';
                            $itemSlug = $item->translate->slug ?? '';
                        @endphp

                        <a href="{{ $itemSlug ? route('pages.show', $itemSlug) : '#' }}" class="services-block__card"
                            data-showcase-card aria-label="{{ $itemTitle }}">

                            @if ($itemImage)
                                <img src="{{ Storage::url($itemImage) }}" alt="{{ $itemTitle }}"
                                    class="services-block__card-img" loading="lazy" aria-hidden="true"
                                    title="{{ $itemTitle }}">
                            @endif

                            <div class="services-block__card-overlay" aria-hidden="true"></div>

                            <div class="services-block__card-body">
                                <span class="services-block__card-num">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                @if ($itemTitle)
                                    <h3 class="services-block__card-title">
                                        {{ $itemTitle }}
                                    </h3>
                                @endif

                                @if ($itemDescription)
                                    <p class="services-block__card-desc">
                                        {{ strip_tags($itemDescription) }}
                                    </p>
                                @endif
                            </div>

                        </a>
                    @endforeach

                </div>
            </div>

            <div class="services-block__controls">
                <div class="services-block__nav">

                    <button class="services-block__nav-btn" data-showcase-prev aria-label="Previous service">
                        ←
                    </button>

                    <button class="services-block__nav-btn" data-showcase-next aria-label="Next service">
                        →
                    </button>

                    <span class="services-block__counter" data-showcase-counter aria-live="polite">
                        01 / {{ $limit }}
                    </span>

                </div>

                <div class="services-block__progress" aria-hidden="true">
                    <div class="services-block__progress-fill" data-showcase-progress></div>
                </div>
            </div>

        </div>
    @endif

</section>
