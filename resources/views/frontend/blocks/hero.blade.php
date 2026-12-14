@php
    $locale = app()->getLocale();

    $title = $pageBlock->getValueForKey('title') ?? [];
    $sub_title = $pageBlock->getValueForKey('sub_title') ?? [];
    $description = $pageBlock->getValueForKey('description') ?? [];

    $first_link = $pageBlock->getValueForKey('first_link') ?? [];
    $first_link_url = $first_link['url'][$locale] ?? '';
    $first_link_text = $first_link['text'][$locale] ?? '';
    $first_link_target = $first_link['target'] ?? '_self';

    $secondary_link = $pageBlock->getValueForKey('secondary_link') ?? [];
    $secondary_link_url = $secondary_link['url'][$locale] ?? '';
    $secondary_link_text = $secondary_link['text'][$locale] ?? '';
    $secondary_link_target = $secondary_link['target'] ?? '_self';

    $verticaltext = $pageBlock->getValueForKey('vertical_text') ?? [];
@endphp


<section id="top" class="hero hero--home" aria-label="{{ $block->title[$locale] ?? '' }}">
    <div class="tb-mesh hero__mesh hero__mesh--a" aria-hidden="true"></div>
    <div class="tb-mesh2 hero__mesh hero__mesh--b" aria-hidden="true"></div>
    <div class="hero__grid-overlay" aria-hidden="true"></div>

    @if ($verticaltext[$locale] ?? false)
        <div class="hero__rotated-tag" aria-hidden="true">
            {{ $verticaltext[$locale] }}
        </div>
    @endif

    <div class="hero__inner">
        <div class="hero__content">

            @if ($title[$locale] ?? false)
                <div class="hero__badge" data-hero-reveal>
                    <span class="hero__badge-dot" aria-hidden="true"></span>
                    {{ $title[$locale] }}
                </div>
            @endif




            @php
                $subtitle = $sub_title[$locale] ?? '';

                // Text before <em>
                $plain = strip_tags(preg_replace('/<em\b[^>]*>.*?<\/em>/is', '', $subtitle));

                // Text inside <em>
                preg_match('/<em\b[^>]*>(.*?)<\/em>/is', $subtitle, $matches);

                $accent = strip_tags($matches[1] ?? '');

                // Full text without HTML
                $fullText = trim(strip_tags($subtitle));
            @endphp

            <h1 class="hero__heading hero__heading--page" style="max-width:700px" id="hero-heading">

                <span class="hero__heading-plain" data-tw-plain="{{ $plain }}"
                    data-tw-accent="{{ $accent }}" aria-label="{{ $fullText }}">
                    <span class="hero__tw-plain">{{ $plain }}</span>
                    <em class="hero__tw-accent">{{ $accent }}</em>
                </span>

                <noscript>
                    <span>{{ $plain }}</span>
                    <em class="hero__heading-accent"> {{ $accent }}</em>
                </noscript>

                <span class="hero__caret" aria-hidden="true"></span>

            </h1>




            @if ($description[$locale] ?? false)
                <p class="hero__subtext" data-hero-reveal>
                    {{ $description[$locale] }}
                </p>
            @endif

            <div class="hero__cta-row" data-hero-reveal>
                <div class="hero__ctas">



                </div>

                <div class="hero__stats" aria-label="Key statistics">

                    @foreach ($block->fields as $field)
                        @if ($field->type === 'number' && $field->repeatable)
                            @foreach ($field->values->sortBy('index') as $fieldValue)
                                @php
                                    $value = is_string($fieldValue->value)
                                        ? json_decode($fieldValue->value, true)
                                        : $fieldValue->value;

                                    $statistics = $value[$locale] ?? [];
                                @endphp

                                @foreach ($statistics as $index => $statistic)
                                    @php
                                        $cardClass = $index % 2 === 0 ? 'light' : 'blue';
                                    @endphp

                                    <div class="hero__stat-card hero__stat-card--{{ $cardClass }}">

                                        <div class="hero__stat-value">
                                            <span data-counter="{{ $statistic['number'] ?? '' }}"
                                                data-counter-suffix="{{ $statistic['suffix'] ?? '' }}+">
                                                {{ $statistic['number'] ?? '' }}
                                            </span>
                                        </div>

                                        <div class="hero__stat-label">
                                            {{ $statistic['prefix'] ?? '' }}
                                        </div>

                                    </div>
                                @endforeach
                            @endforeach
                        @endif
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>

<div class="hero__accent-strip" aria-hidden="true"></div>
