@php
    $locale = app()->getLocale();

    $image = $pageBlock->getValueForKey('image') ?? '';

    $yearValue = $pageBlock->getValueForKey('year') ?? '';
    $year = $yearValue['number'] ?? '';

    $yearText = $pageBlock->getValueForKey('year_text') ?? '';

    $introTitle = $pageBlock->getValueForKey('intro_title') ?? '';
    $introHeading = $pageBlock->getValueForKey('intro_heading') ?? '';
    $introDescription = $pageBlock->getValueForKey('intro_description') ?? '';

    $introLink = $pageBlock->getValueForKey('intro_link') ?? [];
    $linkUrl = $introLink['url'][$locale] ?? '';
    $linkText = $introLink['text'][$locale] ?? '';
    $linkTarget = $introLink['target'] ?? '_self';

    $badge = $pageBlock->getValueForKey('badge') ?? [];
    $badges = $badge[$locale] ?? [];
@endphp


<section class="about-intro" aria-label="{{ $block->title[$locale] ?? '' }}">
    <div class="about-intro__inner">

        <div class="about-intro__visual" data-reveal>

            <div class="about-intro__photo-wrap">
                <img src="{{ Storage::url($image) }}" alt="{{ $block->title[$locale] ?? '' }}" class="about-intro__photo">
            </div>

            <div class="about-intro__badge about-intro__badge--a about-intro__badge--light">
                <div class="about-intro__badge-value about-intro__badge-value--serif">
                    {{ $year }}
                </div>

                <div class="about-intro__badge-label">
                    {{ $yearText[$locale] ?? '' }}
                </div>
            </div>

            @foreach ($badges as $badgeItem)
                <div class="about-intro__badge about-intro__badge--b about-intro__badge--dark">
                    <div class="about-intro__badge-value">
                        {{ $badgeItem['number'] ?? '' }} {{ $badgeItem['prefix'] ?? '' }}
                    </div>

                    <div class="about-intro__badge-label">
                        {{ $badgeItem['suffix'] ?? '' }}
                    </div>
                </div>
            @endforeach

        </div>

        <div class="about-intro__text">

            <div class="about-intro__eyebrow" data-reveal>
                {{ $introTitle[$locale] ?? '' }}
            </div>

            <h2 class="about-intro__heading" data-reveal>
                {!! $introHeading[$locale] ?? '' !!}
            </h2>

            {!! $introDescription[$locale] ?? '' !!}

            @if ($linkText)
                <a href="{{ $linkUrl }}" target="{{ $linkTarget }}" class="about-intro__cta" data-reveal>
                    {{ $linkText }}
                    <span class="about-intro__cta-arrow" aria-hidden="true">→</span>
                </a>
            @endif

        </div>

    </div>
</section>
