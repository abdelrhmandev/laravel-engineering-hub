<div class="space-y-6">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">
            {{ $Id ? __('Edit FAQ Category') : __('Add New FAQ Category') }}
        </flux:heading>
    </div>

    <flux:card>
        @if ($errors->any())
            <div wire:key="validation-toast-{{ md5(json_encode($errors->getMessages())) }}" x-data x-init="Flux.toast({
                variant: 'danger',
                heading: '{{ __('Error!') }}',
                text: '{{ __('Please check the highlighted fields') }}'
            })" class="hidden"></div>
        @endif

        <form wire:submit.prevent="save">
            <div x-data="{ activeLang: '{{ LaravelLocalization::getCurrentLocale() }}' }" class="space-y-4">
                <div class="inline-flex gap-1 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        @php
                            $hasError = collect($errors->getMessages())
                                ->keys()
                                ->contains(fn ($key) => str_starts_with($key, "translations.$localeCode."));
                            $flagUrl = config("project.locale_flags.{$localeCode}");
                        @endphp

                        <button
                            type="button"
                            wire:key="faq-category-locale-{{ $localeCode }}"
                            @click="activeLang = '{{ $localeCode }}'"
                            :class="activeLang === '{{ $localeCode }}'
                                ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm'
                                : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
                            class="relative flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition"
                        >
                            <span class="flex items-center gap-1">
                                {{ $properties['name'] }}
                                @if ($flagUrl)
                                    <img src="{{ $flagUrl }}" class="h-3 w-4 rounded-sm object-cover" alt="">
                                @endif
                            </span>
                            @if ($hasError)
                                <span class="text-xs text-red-500" aria-label="{{ __('Has validation errors') }}">!</span>
                            @endif
                        </button>
                    @endforeach
                </div>

                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <div wire:key="faq-category-translation-{{ $localeCode }}"
                        x-show="activeLang === '{{ $localeCode }}'" x-cloak>
                        <flux:card>
                            <x-admin.form.text-input
                                label="{{ __('Title') }} ({{ $localeCode }})"
                                model="translations.{{ $localeCode }}.title"
                                :required="true"
                            />
                        </flux:card>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <flux:button href="{{ route('admin.'.$route.'.index') }}" variant="ghost" wire:navigate>
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button variant="primary" type="submit" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">{{ $Id ? __('Update') : __('Save') }}</span>
                    <span wire:loading wire:target="save">{{ __('Saving...') }}</span>
                </flux:button>
                @if ($Id)
                    <x-admin.delete-button :id="$Id" :permission="$permissionPrefix" />
                @endif
            </div>
        </form>
    </flux:card>

    @if ($Id)
        <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    @endif
</div>
