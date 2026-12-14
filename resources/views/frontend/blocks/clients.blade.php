@php
    $locale = app()->getLocale();

    $title = $pageBlock->getValueForKey('title') ?? '';
    $subtitle = $pageBlock->getValueForKey('sub_title') ?? '';

    $relationField = $block->fields->firstWhere('type', 'relation');

    $items = $relationField ? $pageBlock->resolveRelationField($relationField) ?? [] : [];
@endphp

<section class="clients-block" aria-label="{{ $block->title[$locale] ?? '' }}">
    <div class="clients-block__header">

        @if ($title[$locale] ?? false)
            <div class="clients-block__eyebrow" data-reveal>
                {{ $title[$locale] }}
            </div>
        @endif

        @if ($subtitle[$locale] ?? false)
            <h2 class="clients-block__heading" data-reveal>
                {!! $subtitle[$locale] !!}
            </h2>
        @endif

    </div>

    @if (count($items))
        <div class="tb-logo-wrap clients-block__marquee-wrap">

            <div class="clients-block__row-overflow">
                <div class="tb-marquee-track">


                    @foreach ($items as $item)
                        @php
                            $image = $item->image ?? '';
                            $itemTitle = $item->title ?? ($item->translate?->title ?? '');
                        @endphp

                        <div class="tb-logo-card">
                            @if ($image)
                                <img src="{{ Storage::url($image) }}" alt="{{ $itemTitle }}"
                                    title="{{ $itemTitle }}" loading="lazy">
                            @else
                                <span class="tb-logo-name">{{ $itemTitle }}</span>
                            @endif
                        </div>
                    @endforeach


                </div>
            </div>

        </div>
    @endif
</section>
