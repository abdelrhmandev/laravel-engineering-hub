{{-- resources/views/components/frontend/footer-menu-column.blade.php --}}
@props(['menu'])

<div class="space-y-4">
    @if ($menu)
        <h4 class="text-sm font-semibold uppercase tracking-wide text-white">
            {{ $menu->translated_name }}
        </h4>

        @if ($menu->items->count())
            <ul class="space-y-2">
                @foreach ($menu->items as $item)
                    @php
                        $isPage = !empty($item->page_id);
                        $currentLang = app()->getLocale();

                        $label = is_array($item->title)
                            ? ($item->title[$currentLang] ?? '')
                            : $item->title;

                        $url = $isPage
                            ? route('pages.show', $item->page->translate->slug ?? '#')
                            : (is_array($item->url) ? ($item->url[$currentLang] ?? '#') : $item->url);
                    @endphp

                    <li>
                        <a href="{{ $url }}" class="text-sm text-zinc-400 hover:text-white transition-colors">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</div>
