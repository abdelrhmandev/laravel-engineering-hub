@php
    $mode = $mode ?? 'page';
    $row = $row ?? 0;
@endphp
<flux:field wire:key="field-{{ $mode }}-{{ $pivotId ?? 'block' }}-{{ $row }}-{{ $field->id }}">
    <flux:label>

        @if (!$field->translatable)
            {{ $field->label }}
            @if ($field->required)
                <span class="text-red-400">*</span>
            @endif
        @endif

    </flux:label>
    @includeIf('livewire.admin.cms.blocks.fields._' . $field->type, [
        'field' => $field,
        'pivotId' => $pivotId ?? null,
        'blockId' => $blockId ?? null,
        'row' => $row,
        'mode' => $mode,
        'values' => $values ?? [],
        'formValues' => $formValues ?? [],
    ])
</flux:field>
