@php
    $locale = app()->getLocale();

    $title = $pageBlock->getValueForKey('title') ?? '';
    $subtitle = $pageBlock->getValueForKey('sub_title') ?? '';

    $relationField = $block->fields->firstWhere('type', 'relation');

    $items = $relationField ? $pageBlock->resolveRelationField($relationField) ?? [] : [];




@endphp

<section class="industries-block">
    <div class="industries-block__inner">

        <div class="industries-block__header revealed" data-reveal="">
            <div class="industries-block__eyebrow" data-alpine-devtools-right-click="">{{ $title[$locale] ?? '' }}</div>
            <h2 class="industries-block__heading">{!! $subtitle[$locale] !!}</h2>
        </div>

        <div class="industries-block__tags revealed" data-reveal="" style="transition-delay: 120ms;">
            @if (count($items))
                @foreach ($items as $item)
                    @php
                        $itemTitle = $item->title ?? ($item->translate?->title ?? '');
                    @endphp

                    <span class="tb-ind">{{ $itemTitle ?? '' }}</span>
                @endforeach
            @endif
        </div>

    </div>
</section>
