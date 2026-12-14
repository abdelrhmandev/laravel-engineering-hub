@props(['label', 'model', 'options' => [], 'placeholder' => null, 'required' => false])





<flux:field>
    <flux:label>{{ $label }}

        @if ($required)
            <span class="text-red-500 ms-1">*</span>
        @endif
    </flux:label>
    <flux:select wire:model.live="{{ $model }}" clearable>
        <flux:select.option value="0">Select {{ $label }}</flux:select.option>
        @foreach ($options as $value => $label)
            <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
        @endforeach
    </flux:select>

    <flux:error name="{{ $model }}" />
</flux:field>
