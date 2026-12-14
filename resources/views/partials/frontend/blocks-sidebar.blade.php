@foreach ($page->blocks as $block)
    @php
        $view = "frontend.blocks.{$block->type}";
    @endphp

    @if (view()->exists($view))
        @if ($block->is_sidebar == 1)
            @include($view, [
                'pageBlock' => $block->pivot,
                'block' => $block,
                'page' => $page,
            ])
        @endif
    @endif
@endforeach
