@props(['label', 'model', 'placeholder' => '', 'type' => 'text', 'properties', 'required' => false])
@php
    $dir = in_array($properties['script'] ?? '', ['Arab']) ? 'rtl' : 'ltr';
    $editorId = 'quill-' . str($model)->slug();
@endphp

<flux:field class="w-full min-w-0">
    <flux:label for="{{ $editorId }}">
        {{ $label }}

        @if ($required)
            <span class="text-red-500 ms-1">*</span>
        @endif
    </flux:label>

    <div wire:ignore x-data="quillField({
        editorId: '{{ $editorId }}',
        wireModel: '{{ $model }}',
        dir: '{{ $dir }}'
    })"
        class="w-full min-w-0 max-w-full rounded-lg border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <div id="{{ $editorId }}" class="min-h-[120px] w-full min-w-0 max-w-full" dir="{{ $dir }}"></div>
    </div>

    <flux:error name="{{ $model }}" />
</flux:field>
