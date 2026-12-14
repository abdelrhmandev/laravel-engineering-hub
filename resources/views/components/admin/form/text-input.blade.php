@props(['label', 'model', 'placeholder' => '', 'type' => 'text', 'required' => false])

@php
    $isTitle = $model === 'title' || str_ends_with($model, '.title');
    $slugModel = $isTitle ? preg_replace('/title$/', 'slug', $model) : null;
@endphp

<flux:field>
    <flux:label>
        {{ $label }}

        @if ($required)
            <span class="text-red-500 ms-1">*</span>
        @endif
    </flux:label>

    @if ($isTitle)
        <div x-data="{
            slugModel: @js($slugModel),
            titleModel: @js($model),
            auto: true,
            lastAuto: '',
            slugify(value) {
                return (value ?? '')
                    .toString()
                    .normalize('NFKC')
                    .toLowerCase()
                    .trim()
                    .replace(/[^\p{L}\p{M}\p{N}\s-]/gu, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .replace(/^-|-$/g, '');
            },
            init() {
                const slug = $wire.get(this.slugModel) ?? '';
                const title = $wire.get(this.titleModel) ?? '';
        
                // Auto mode only if slug is empty (create) or was generated from the title (edit)
                this.auto = slug === '' || slug === this.slugify(title);
                this.lastAuto = slug;
            },
            syncSlug(event) {
                const current = $wire.get(this.slugModel) ?? '';
        
                // User edited the slug manually -> stop auto-syncing
                if (current !== this.lastAuto) {
                    this.auto = false;
                }
        
                if (!this.auto) return;
        
                this.lastAuto = this.slugify(event.target.value);
                $wire.$set(this.slugModel, this.lastAuto, false);
            },
        }" x-on:input="syncSlug($event)">
            {{-- No request per keystroke: nothing can overwrite what you type --}}
            <flux:input type="{{ $type }}" wire:model="{{ $model }}" placeholder="{{ $placeholder }}" />
        </div>
    @else
        <flux:input type="{{ $type }}" wire:model.live="{{ $model }}" placeholder="{{ $placeholder }}" />
    @endif

    <flux:error name="{{ $model }}" />
</flux:field>
