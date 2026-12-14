@php
    $parentId = $pageBlock->getValueForKey('pages');

    $pages = \App\Models\Page::where('parent_id', $parentId)
        ->orderBy('created_at')
        ->get();
@endphp

<div class="about-solutions">

    <h3 class="about-values__label">
        {{ $block->title[app()->getLocale()] }}
    </h3>

    <div class="about-solutions__grid">

        @foreach ($pages as $index => $page)
            <a href="{{ route('pages.show',$page->translate->slug) }}" class="tb-sol-row about-sol-row">

                <span class="about-sol-row__num">
                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                </span>

                <span class="about-sol-row__title">
                    {{ $page->translate->title }}
                </span>

                <span class="tb-sol-arrow about-sol-row__arrow" aria-hidden="true">
                    →
                </span>

            </a>
        @endforeach

    </div>

</div>
