<div class="space-y-6">

    <div class="flex items-center justify-between">
        @if ($Id)
            <flux:heading size="xl">
                {{ __('Edit ' . ucfirst(\Str::singular($module))) }}
            </flux:heading>
        @else
            <flux:heading size="xl">
                {{ __('Add New ' . ucfirst(\Str::singular($module))) }}
            </flux:heading>
        @endif
    </div>

    <flux:card>

        @if ($errors->any())
            <div
                wire:key="validation-toast-{{ md5(json_encode($errors->getMessages())) }}"
                x-data
                x-init="Flux.toast({
                    variant: 'danger',
                    heading: '{{ __('Error!') }}',
                    text: '{{ __('Please check the highlighted fields') }}'
                })"
                class="hidden"
            ></div>
        @endif

        <form wire:submit.prevent="save">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Main content --}}
                <div class="min-w-0 space-y-6 lg:col-span-2">

                    {{-- Translatable fields --}}
                    <div
                        x-data="{ activeLang: '{{ LaravelLocalization::getCurrentLocale() }}' }"
                        class="space-y-4"
                    >

                        {{-- Language tabs --}}
                        <div class="inline-flex gap-1 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">

                            @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)

                                @php
                                    $hasError = collect($errors->getMessages())
                                        ->keys()
                                        ->contains(
                                            fn ($key) =>
                                                str_starts_with(
                                                    $key,
                                                    "translations.$localeCode."
                                                )
                                        );

                                    $flagUrl = config(
                                        "project.locale_flags.{$localeCode}"
                                    );
                                @endphp

                                <button
                                    type="button"
                                    @click="activeLang = '{{ $localeCode }}'"
                                    :class="
                                        activeLang === '{{ $localeCode }}'
                                            ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm'
                                            : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'
                                    "
                                    class="relative flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition"
                                >

                                    <span class="flex items-center gap-1">
                                        {{ $properties['name'] }}

                                        @if ($flagUrl)
                                            <img
                                                src="{{ $flagUrl }}"
                                                class="h-3 w-4 rounded-sm object-cover"
                                            >
                                        @endif
                                    </span>

                                    @if ($hasError)
                                        <div class="mt-1 flex items-center gap-1 text-xs text-red-500">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-3.5 w-3.5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 9v2m0 4h.01M10.29 3.86l-7.4 12.8A1 1 0 003.76 18h16.48a1 1 0 00.87-1.54l-7.4-12.8a1 1 0 00-1.74 0z"
                                                />
                                            </svg>
                                        </div>
                                    @endif

                                </button>

                            @endforeach

                        </div>

                        {{-- Language panels --}}
                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)

                            <div
                                x-show="activeLang === '{{ $localeCode }}'"
                                x-cloak
                                class="space-y-4"
                            >

                                <flux:card>
                                    <div class="space-y-4">

                                        <x-admin.form.text-input
                                            label="{{ __('Title') }} ({{ $localeCode }})"
                                            model="translations.{{ $localeCode }}.title"
                                            :required="true"
                                        />

                                        <x-admin.form.text-input
                                            label="{{ __('Sub Title') }} ({{ $localeCode }})"
                                            model="translations.{{ $localeCode }}.sub_title"
                                        />

                                        <x-admin.form.text-input
                                            label="{{ __('Slug') }} ({{ $localeCode }})"
                                            model="translations.{{ $localeCode }}.slug"
                                            :required="true"
                                        />

                                        <x-admin.form.richtext-input
                                            label="{{ __('Description') }} ({{ $localeCode }})"
                                            model="translations.{{ $localeCode }}.description"
                                            :properties="$properties"
                                        />

                                    </div>
                                </flux:card>

                            </div>

                        @endforeach

                    </div>

                    {{-- SEO --}}
                    <x-admin.form.seo-section
                        :ogImage="$ogImage"
                        :existingOgImage="$existingOgImage"
                        :twitterImage="$twitterImage"
                        :existingTwitterImage="$existingTwitterImage"
                    />

                    {{-- ===================================================== --}}
                    {{-- Blocks --}}
                    {{-- ===================================================== --}}

                    <flux:card>

                       @include('livewire.admin.cms.pages.blocks')
                    </flux:card>

                </div>

                {{-- Sidebar --}}
                <div class="space-y-6 lg:col-span-1">

                    {{-- Status --}}
                    <flux:card>
                        <div class="space-y-4">

                            <x-admin.form.checkbox-input
                                label="{{ __('Status') }}"
                                model="is_active"
                                placeholder="{{ __('Active') }}"
                            />

                        </div>
                    </flux:card>

                    {{-- Show in home --}}
                    <flux:card>
                        <div class="space-y-4">

                            <x-admin.form.checkbox-input
                                label="{{ __('Show In Home Page') }}"
                                model="show_in_home"
                                placeholder="{{ __('Show In Home Page') }}"
                            />

                        </div>
                    </flux:card>

                    {{-- Featured image --}}
                    <flux:card>

                        <flux:heading size="sm" class="mb-4">
                            {{ __('Featured Image') }}
                        </flux:heading>

                        <div class="space-y-4">

                            <x-admin.form.image-field
                                model="image"
                                :value="$image"
                                :existingValue="$existingImage"
                                hint="PNG, JPG, WEBP (Max 2MB)"
                                shape="rounded-full"
                            />

                        </div>

                    </flux:card>

                    {{-- Template --}}
                    <flux:card>

                        <div class="space-y-4">

                            <x-admin.form.select-input
                                label="{{ __('Template') }}"
                                model="template"
                                :options="config('project.app.page_templates')"
                                placeholder="{{ __('Select template') }}"
                            />

                        </div>

                    </flux:card>

                    {{-- Parent --}}
                    <flux:card>

                        <div class="space-y-4">

                            <flux:field>

                                <flux:label>
                                    {{ __('Parent') }}
                                </flux:label>

                                <flux:select
                                    wire:model.live="parent_id"
                                    clearable
                                >

                                    <flux:select.option value="">
                                        {{ __('Select Page') }}
                                    </flux:select.option>

                                    @foreach ($pages as $pageOption)

                                        <flux:select.option
                                            value="{{ $pageOption['id'] }}"
                                        >
                                            {{ $pageOption['title'] }}
                                        </flux:select.option>

                                    @endforeach

                                </flux:select>

                                <flux:error name="parent_id" />

                            </flux:field>

                        </div>

                    </flux:card>

                </div>

            </div>

            {{-- Footer --}}
            <div class="mt-6 flex justify-end gap-3">

                <flux:button
                    href="{{ route('admin.' . $route . '.index') }}"
                    variant="ghost"
                    wire:navigate
                >
                    {{ __('Cancel') }}
                </flux:button>

                <flux:button
                    variant="primary"
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >

                    <span wire:loading.remove wire:target="save">
                        {{ $Id ? __('Update') : __('Save') }}
                    </span>

                    <span wire:loading wire:target="save">
                        {{ __('Saving...') }}
                    </span>

                </flux:button>

                @if ($Id)

                    <x-admin.delete-button
                        :id="$Id"
                        :permission="$permissionPrefix"
                    />

                @endif

            </div>

        </form>

    </flux:card>

</div>

@assets
    @vite('resources/js/components/quill.js')
@endassets
