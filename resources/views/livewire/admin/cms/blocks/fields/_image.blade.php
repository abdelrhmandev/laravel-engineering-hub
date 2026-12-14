@php
    use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

    $locales = LaravelLocalization::getSupportedLocales();
@endphp

@if (!$field->translatable)

    @php
        $currentImage = data_get($values, $field->key);

        $isTemp = $currentImage instanceof TemporaryUploadedFile;

        $isPreviewableImage =
            $isTemp &&
            str_starts_with(
                $currentImage->getMimeType() ?? '',
                'image/'
            );

        $imageUrl =
            !$isTemp && $currentImage
                ? $this->fileUrl(
                    $currentImage,
                    $field->getDisk()
                )
                : null;
    @endphp

    <div
        class="space-y-2"
        wire:key="block-image-{{ $field->id }}"
        x-data="{
            error: null,
            showLightbox: false,

            checkImage(event) {
                const file = event.target.files[0];

                this.error = null;

                if (!file) {
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp',
                    'image/gif'
                ];

                const maxSize = 2 * 1024 * 1024;

                if (!allowedTypes.includes(file.type)) {
                    this.error =
                        'Only JPG, PNG, WEBP and GIF formats are allowed.';

                    event.target.value = '';
                    return;
                }

                if (file.size > maxSize) {
                    this.error =
                        'File size must not exceed 2MB.';

                    event.target.value = '';
                }
            }
        }"
    >

        {{-- LABEL --}}
        <flux:label>
            {{ $field->label }}

            @if ($field->required)
                <span class="text-red-500">*</span>
            @endif
        </flux:label>

        {{-- PREVIEW --}}
        <div
            wire:loading.remove
            wire:target="values.{{ $field->key }}"
        >

            @if ($isPreviewableImage || $imageUrl)

                <div class="mb-2">

                    <div
                        class="relative inline-block cursor-zoom-in group"
                        x-on:click="showLightbox = true"
                    >

                        @if ($isPreviewableImage)
                            <img
                                src="{{ $currentImage->temporaryUrl() }}"
                                class="h-20 w-20 rounded-lg border object-cover"
                                alt="{{ $field->label }}"
                            >
                        @else
                            <img
                                src="{{ $imageUrl }}"
                                class="h-20 w-20 rounded-lg border object-cover"
                                alt="{{ $field->label }}"
                            >
                        @endif

                        <div
                            class="absolute inset-0 flex items-center justify-center rounded-lg bg-black/0 transition group-hover:bg-black/30"
                        >
                            <flux:icon
                                name="magnifying-glass-plus"
                                class="size-5 text-white opacity-0 transition group-hover:opacity-100"
                            />
                        </div>

                    </div>

                    {{-- REMOVE --}}
                    @if (!$isTemp && $currentImage)

                        <div class="mt-1">

                            <button
                                type="button"
                                wire:click="removeBlockFile('{{ $field->key }}')"
                                wire:loading.attr="disabled"
                                wire:target="removeBlockFile"
                                class="text-xs text-red-500 hover:underline"
                            >
                                {{ __('Remove') }}
                            </button>

                        </div>

                    @endif

                </div>

            @elseif ($isTemp)

                <span class="text-xs text-red-500">
                    {{ __('Invalid file type selected.') }}
                </span>

            @endif

        </div>

        {{-- LIGHTBOX --}}
        <div
            x-show="showLightbox"
            x-cloak
            x-on:keydown.escape.window="showLightbox = false"
            x-on:click.self="showLightbox = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
            style="display: none;"
        >

            <button
                type="button"
                x-on:click="showLightbox = false"
                class="absolute right-4 top-4 text-2xl leading-none text-white"
            >
                &times;
            </button>

            @if ($isPreviewableImage)
                <img
                    src="{{ $currentImage->temporaryUrl() }}"
                    class="max-h-full max-w-full rounded-lg"
                    alt="{{ $field->label }}"
                >
            @elseif ($imageUrl)
                <img
                    src="{{ $imageUrl }}"
                    class="max-h-full max-w-full rounded-lg"
                    alt="{{ $field->label }}"
                >
            @endif

        </div>

        {{-- UPLOADING --}}
        <div
            wire:loading
            wire:target="values.{{ $field->key }}"
            class="text-xs text-gray-500"
        >
            {{ __('Uploading...') }}
        </div>

        {{-- INPUT --}}
        <flux:input
            type="file"
            id="image-input-{{ $field->id }}"
            wire:model="values.{{ $field->key }}"
            accept="image/jpeg,image/png,image/webp,image/gif"
            x-on:change="checkImage($event)"
        />

        {{-- HELP --}}
        <small class="block text-xs leading-tight text-gray-500">
            @if ($currentImage && !$isTemp)
                {{ __('Choose a new image to replace the one above') }}
                • JPG, PNG, WEBP, GIF • Max 2MB
            @else
                {{ __('Only: JPG, PNG, WEBP, GIF • Max size: 2MB') }}
            @endif
        </small>

        {{-- CLIENT ERROR --}}
        <div
            x-show="error"
            x-text="error"
            class="mt-1 text-xs text-red-500"
        ></div>

        {{-- SERVER VALIDATION --}}
        <flux:error name="values.{{ $field->key }}" />

    </div>

@else

    <div
        class="grid grid-cols-1 gap-6 md:grid-cols-{{ count($locales) }}"
    >

        @foreach ($locales as $localeCode => $properties)

            @php
                $currentImage = data_get(
                    $values,
                    "{$field->key}.{$localeCode}"
                );

                $isTemp =
                    $currentImage instanceof TemporaryUploadedFile;

                $isPreviewableImage =
                    $isTemp &&
                    str_starts_with(
                        $currentImage->getMimeType() ?? '',
                        'image/'
                    );

                $imageUrl =
                    !$isTemp && $currentImage
                        ? $this->fileUrl(
                            $currentImage,
                            $field->getDisk()
                        )
                        : null;

                $flagUrl =
                    config("project.locale_flags.{$localeCode}");

                $localeName =
                    $properties['native']
                    ?? strtoupper($localeCode);
            @endphp

            <div
                class="space-y-2"
                wire:key="block-image-{{ $field->id }}-{{ $localeCode }}"
                x-data="{
                    error: null,
                    showLightbox: false,

                    checkImage(event) {
                        const file = event.target.files[0];

                        this.error = null;

                        if (!file) {
                            return;
                        }

                        const allowedTypes = [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif'
                        ];

                        const maxSize = 2 * 1024 * 1024;

                        if (!allowedTypes.includes(file.type)) {
                            this.error =
                                'Only JPG, PNG, WEBP and GIF formats are allowed.';

                            event.target.value = '';
                            return;
                        }

                        if (file.size > maxSize) {
                            this.error =
                                'File size must not exceed 2MB.';

                            event.target.value = '';
                        }
                    }
                }"
            >

                {{-- LABEL --}}
                <flux:label>
                    <span class="inline-flex items-center gap-2">

                        @if ($flagUrl)
                            <img
                                src="{{ $flagUrl }}"
                                alt="{{ $localeCode }}"
                                class="h-3 w-4 rounded-sm object-cover"
                            >
                        @endif

                        <span>
                            {{ $field->label }}
                            ({{ $localeName }})
                        </span>

                        @if ($field->required)
                            <span class="text-red-500">*</span>
                        @endif

                    </span>
                </flux:label>

                {{-- PREVIEW --}}
                <div
                    wire:loading.remove
                    wire:target="values.{{ $field->key }}.{{ $localeCode }}"
                >

                    @if ($isPreviewableImage || $imageUrl)

                        <div class="mb-2">

                            <div
                                class="relative inline-block cursor-zoom-in group"
                                x-on:click="showLightbox = true"
                            >

                                @if ($isPreviewableImage)
                                    <img
                                        src="{{ $currentImage->temporaryUrl() }}"
                                        class="h-20 w-20 rounded-lg border object-cover"
                                        alt="{{ $field->label }}"
                                    >
                                @else
                                    <img
                                        src="{{ $imageUrl }}"
                                        class="h-20 w-20 rounded-lg border object-cover"
                                        alt="{{ $field->label }}"
                                    >
                                @endif

                                <div
                                    class="absolute inset-0 flex items-center justify-center rounded-lg bg-black/0 transition group-hover:bg-black/30"
                                >
                                    <flux:icon
                                        name="magnifying-glass-plus"
                                        class="size-5 text-white opacity-0 transition group-hover:opacity-100"
                                    />
                                </div>

                            </div>

                            {{-- REMOVE --}}
                            @if (!$isTemp && $currentImage)

                                <div class="mt-1">

                                    <button
                                        type="button"
                                        wire:click="removeBlockFile('{{ $field->key }}', '{{ $localeCode }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="removeBlockFile"
                                        class="text-xs text-red-500 hover:underline"
                                    >
                                        {{ __('Remove') }}
                                    </button>

                                </div>

                            @endif

                        </div>

                    @elseif ($isTemp)

                        <span class="text-xs text-red-500">
                            {{ __('Invalid file type selected.') }}
                        </span>

                    @endif

                </div>

                {{-- LIGHTBOX --}}
                <div
                    x-show="showLightbox"
                    x-cloak
                    x-on:keydown.escape.window="showLightbox = false"
                    x-on:click.self="showLightbox = false"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
                    style="display: none;"
                >

                    <button
                        type="button"
                        x-on:click="showLightbox = false"
                        class="absolute right-4 top-4 text-2xl leading-none text-white"
                    >
                        &times;
                    </button>

                    @if ($isPreviewableImage)
                        <img
                            src="{{ $currentImage->temporaryUrl() }}"
                            class="max-h-full max-w-full rounded-lg"
                            alt="{{ $field->label }}"
                        >
                    @elseif ($imageUrl)
                        <img
                            src="{{ $imageUrl }}"
                            class="max-h-full max-w-full rounded-lg"
                            alt="{{ $field->label }}"
                        >
                    @endif

                </div>

                {{-- UPLOADING --}}
                <div
                    wire:loading
                    wire:target="values.{{ $field->key }}.{{ $localeCode }}"
                    class="text-xs text-gray-500"
                >
                    {{ __('Uploading...') }}
                </div>

                {{-- INPUT --}}
                <flux:input
                    type="file"
                    id="image-input-{{ $field->id }}-{{ $localeCode }}"
                    wire:model="values.{{ $field->key }}.{{ $localeCode }}"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    x-on:change="checkImage($event)"
                />

                {{-- HELP --}}
                <small class="block text-xs leading-tight text-gray-500">
                    @if ($currentImage && !$isTemp)
                        {{ __('Choose a new image to replace the one above') }}
                        • JPG, PNG, WEBP, GIF • Max 2MB
                    @else
                        {{ __('Only: JPG, PNG, WEBP, GIF • Max size: 2MB') }}
                    @endif
                </small>

                {{-- CLIENT ERROR --}}
                <div
                    x-show="error"
                    x-text="error"
                    class="mt-1 text-xs text-red-500"
                ></div>

                {{-- SERVER VALIDATION --}}
                <flux:error
                    name="values.{{ $field->key }}.{{ $localeCode }}"
                />

            </div>

        @endforeach

    </div>

@endif
