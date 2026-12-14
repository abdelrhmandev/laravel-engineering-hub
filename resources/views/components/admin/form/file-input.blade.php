@props([
    'model',
    'value',
    'existingValue' => null,
    'label' => null,
    'disk' => 'public',
    'accept' => 'application/pdf',
    'hint' => null,
    'fallbackInitials' => null,
    'shape' => 'rounded-lg',
])

<flux:field class="mb-6">

    <div x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
        x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress" class="flex items-center gap-6 relative">

        <div wire:key="preview-{{ $model }}-{{ $value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile ? $value->hashName() : 'static' }}"
            class="size-16 min-w-[64px] {{ $shape }} bg-zinc-100 border border-zinc-200 flex items-center justify-center overflow-hidden relative">

            <div x-show="uploading" class="absolute inset-0 bg-white/70 flex flex-col items-center justify-center z-10">
                <svg class="animate-spin h-5 w-5 text-blue-600 mb-1" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                        fill="none" />
                </svg>
                <span class="text-[10px]" x-text="progress + '%'"></span>
            </div>

            @if ($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                @php $ext = strtolower($value->getClientOriginalExtension()); @endphp
                @if ($ext === 'pdf')
                    <div class="flex flex-col items-center justify-center gap-1 p-1">
                        <flux:icon name="document-text" class="size-6 text-red-500" />
                        <span
                            class="text-[9px] text-zinc-600 truncate max-w-full px-1">{{ $value->getClientOriginalName() }}</span>
                    </div>
                @else
                    <span class="text-[10px] text-danger-400">PDF only</span>
                @endif
            @elseif ($existingValue)
                <flux:icon name="document-text" class="size-6 text-red-500" />
            @elseif ($fallbackInitials)
                <span class="text-zinc-500 font-semibold text-lg">{{ $fallbackInitials }}</span>
            @else
                <span class="text-zinc-400 text-xs">No file</span>
            @endif
        </div>

        <div class="flex flex-col gap-2 w-full">

            <flux:input type="file" wire:model="{{ $model }}" :accept="$accept"
                wire:loading.attr="disabled" wire:target="{{ $model }}" x-bind:disabled="uploading" />

            <div x-show="uploading" class="w-full">
                <div class="w-full bg-gray-200 rounded h-2 overflow-hidden">
                    <div class="bg-blue-500 h-2 transition-all duration-200" :style="'width: ' + progress + '%'"></div>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    Uploading... <span x-text="progress"></span>%
                </div>
            </div>

            @if ($hint)
                <p class="text-xs text-zinc-500">{{ $hint }}</p>
            @endif

            @if ($existingValue)
                <flux:tooltip content="{{ __('Click to open file') }}">
                    <a href="{{ Storage::disk($disk)->url($existingValue) }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                        <flux:icon name="document-text" class="size-4" />
                        <span>{{ __('Open File') }}</span>
                    </a>
                </flux:tooltip>
            @endif

        </div>
    </div>

    <flux:error name="{{ $model }}" />
</flux:field>
