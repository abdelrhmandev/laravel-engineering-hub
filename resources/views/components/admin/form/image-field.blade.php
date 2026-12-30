@props([
    'model',
    'value',
    'existingValue' => null,
    'label' => null,
    'disk' => 'public',
    'accept' => 'image/*',
    'hint' => null,
    'fallbackInitials' => null,
    'shape' => 'rounded-lg',
    'allowRemove' => false,
    'removeAction' => 'removeImage',
])

<flux:field class="mb-6">

    <div x-data="{
        uploading: false,
        progress: 0,
        inputKey: 0
    }" x-on:livewire-upload-start="uploading = true"
        x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
        class="relative flex min-w-0 flex-col items-start gap-3 xl:flex-row xl:items-center xl:gap-6">

        {{-- Image Preview --}}
        <div wire:key="preview-{{ $model }}-{{ $value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile ? $value->hashName() : 'static' }}"
            class="relative flex size-20 min-w-[80px] items-center justify-center overflow-hidden border border-zinc-200 bg-zinc-100 {{ $shape }}">

            {{-- Upload Overlay --}}
            <div x-show="uploading" class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-white/70">
                <svg class="mb-1 size-5 animate-spin text-blue-600" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                        fill="none" />
                </svg>

                <span class="text-[10px]" x-text="progress + '%'"></span>
            </div>

            @if ($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                @if (in_array(strtolower($value->getClientOriginalExtension()), ['png', 'jpg', 'jpeg', 'webp', 'gif']))
                    <img src="{{ $value->temporaryUrl() }}" class="size-full object-cover" alt="Preview">
                @else
                    <span class="text-xs text-danger-400">Invalid File</span>
                @endif
            @elseif ($existingValue)
                <img src="{{ Storage::disk($disk)->url($existingValue) }}" class="size-full object-cover"
                    alt="Current image">
            @elseif ($fallbackInitials)
                <span class="text-lg font-semibold text-zinc-500">
                    {{ $fallbackInitials }}
                </span>
            @else
                <span class="text-xs text-zinc-400">No image</span>
            @endif

        </div>

        {{-- Upload Controls --}}
        <div class="flex w-full min-w-0 flex-col items-start gap-2 xl:flex-1">

            {{-- File Input --}}
            <div class="w-full min-w-0">
                <div
                    wire:key="file-input-wrapper-{{ $model }}-{{ $value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile ? $value->hashName() : 'empty' }}-{{ $model }}">
                    <flux:input type="file" wire:model="{{ $model }}" :accept="$accept"
                        wire:loading.attr="disabled" wire:target="{{ $model }}" x-bind:disabled="uploading" />
                </div>
            </div>

            {{-- Clear Selection --}}
            @if ($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                <flux:button type="button" variant="ghost" size="xs" class="!inline-flex !w-fit !min-w-0 shrink-0"
                    wire:click="$set('{{ $model }}', null)"
                    x-on:click="$nextTick(() => {
                        inputKey++;
                    })">
                    {{ __('Clear Selection') }}
                </flux:button>
            @endif

            {{-- Remove Existing Image --}}
            @if ($allowRemove && $existingValue && !$value)
                <flux:modal.trigger name="confirm-remove-image-{{ $model }}">
                    <flux:button type="button" variant="danger" size="xs"
                        class="!inline-flex !w-fit !min-w-0 shrink-0 rounded-none px-3">
                        {{ __('Remove Image') }}
                    </flux:button>
                </flux:modal.trigger>
            @endif

            {{-- Upload Progress --}}
            <div x-show="uploading" class="w-full">
                <div class="h-2 w-full overflow-hidden rounded bg-gray-200">
                    <div class="h-2 bg-blue-500 transition-all duration-200" :style="'width: ' + progress + '%'"></div>
                </div>

                <div class="mt-1 text-xs text-zinc-500">
                    {{ __('Uploading...') }}
                    <span x-text="progress"></span>%
                </div>
            </div>

            {{-- Hint --}}
            @if ($hint)
                <p class="text-xs leading-relaxed text-zinc-500">
                    {{ $hint }}
                </p>
            @endif

        </div>

    </div>

    {{-- Validation Error --}}
    <flux:error name="{{ $model }}" />

    {{-- Remove Image Confirmation --}}
    @if ($allowRemove)
        <flux:modal name="confirm-remove-image-{{ $model }}" class="min-w-[22rem]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">
                        {{ __('Remove Image') }}
                    </flux:heading>

                    <flux:subheading>
                        {{ __('Are you sure you want to remove this image?') }}
                    </flux:subheading>
                </div>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">
                            {{ __('Cancel') }}
                        </flux:button>
                    </flux:modal.close>

                    <flux:button type="button" variant="danger" wire:click="{{ $removeAction }}"
                        wire:loading.attr="disabled" wire:target="{{ $removeAction }}">
                        {{ __('Remove Image') }}
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    @endif

</flux:field>
