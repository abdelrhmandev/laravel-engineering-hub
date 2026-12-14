@foreach ($page->blocks as $block)
    @php
        $view = "frontend.blocks.{$block->type}";
    @endphp

    @if (view()->exists($view))
        @include($view, [
            'pageBlock' => $block->pivot,
            'block' => $block,
            'page' => $page,
        ])
    @endif
@endforeach
