@php
    $locale = app()->getLocale();
    $content = $pageBlock->getValueForKey('content') ?? '';
@endphp

@if ($content[$locale] ?? false)
        {!! $content[$locale] !!}
@endif
