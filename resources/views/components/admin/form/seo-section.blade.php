@props([
    'ogImage' => null,
    'existingOgImage' => null,
    'twitterImage' => null,
    'existingTwitterImage' => null,
])

@php
    $seoHasAnyError = collect($errors->getMessages())
        ->keys()
        ->contains(fn($key) => str_starts_with($key, 'seoTranslations.'));
@endphp

<flux:card>
    <div x-data="{ open: {{ $seoHasAnyError ? 'true' : 'false' }}, activeSection: 'seo', activeLang: '{{ LaravelLocalization::getCurrentLocale() }}' }">

        {{-- Collapsible header --}}
        <button type="button" @click="open = !open" class="w-full flex items-center justify-between text-left">
            <flux:heading size="sm">
                {{ __('SEO & Social Media') }}
                @if ($seoHasAnyError)
                    <flux:icon.exclamation-circle class="inline size-3.5 text-red-500 ms-1" />
                @endif
            </flux:heading>
            <flux:icon.chevron-down class="size-4 transition-transform" x-bind:class="open ? 'rotate-180' : ''" />
        </button>

        <div x-show="open" x-cloak class="mt-4 space-y-4">

            {{-- SEO / Social Images switch --}}
            <div class="inline-flex gap-1 p-1 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                <button type="button" @click="activeSection = 'seo'"
                    :class="activeSection === 'seo'
                        ?
                        'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm' :
                        'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
                    class="px-3 py-1.5 text-sm font-medium rounded-md transition">
                    {{ __('SEO') }}
                </button>
                <button type="button" @click="activeSection = 'social'"
                    :class="activeSection === 'social'
                        ?
                        'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm' :
                        'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
                    class="px-3 py-1.5 text-sm font-medium rounded-md transition">
                    {{ __('Social Images') }}
                </button>
            </div>



            <div x-show="activeSection === 'seo'" x-cloak
                class="flex items-start gap-2 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 p-3 text-sm text-zinc-600 dark:text-zinc-300">
                <flux:icon.information-circle class="size-5 shrink-0" />

                <p>
                    {{ __('SEO titles and descriptions are generated automatically from the page title and description. You can edit them manually. Meta Keywords are entered manually.') }}
                </p>
            </div>




            {{-- SEO panel --}}
            <div x-show="activeSection === 'seo'" x-cloak class="space-y-4">

                {{-- Language pills, same style as main tabs --}}
                <div class="inline-flex gap-1 p-1 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        @php
                            $hasError = collect($errors->getMessages())
                                ->keys()
                                ->contains(fn($key) => str_starts_with($key, "seoTranslations.$localeCode."));
                            $flagUrl = config("project.locale_flags.{$localeCode}");
                        @endphp

                        <button type="button" @click="activeLang = '{{ $localeCode }}'"
                            :class="activeLang === '{{ $localeCode }}'
                                ?
                                'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-sm' :
                                'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300'"
                            class="relative flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-md transition">
                            <span class="flex items-center gap-1">
                                {{ $properties['name'] }}
                                @if ($flagUrl)
                                    <img src="{{ $flagUrl }}" class="w-4 h-3 object-cover rounded-sm">
                                @endif
                            </span>

                            @if ($hasError)
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-red-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01M10.29 3.86l-7.4 12.8A1 1 0 003.76 18h16.48a1 1 0 00.87-1.54l-7.4-12.8a1 1 0 00-1.74 0z" />
                                </svg>
                            @endif
                        </button>
                    @endforeach
                </div>

                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <div x-show="activeLang === '{{ $localeCode }}'" x-cloak>
                        <x-admin.form.seo-fields :localeCode="$localeCode" />
                    </div>
                @endforeach
            </div>

            {{-- Social Images panel --}}
            <div x-show="activeSection === 'social'" x-cloak>
                <x-admin.form.seo-media :ogImage="$ogImage" :existingOgImage="$existingOgImage" :twitterImage="$twitterImage" :existingTwitterImage="$existingTwitterImage" />
            </div>
        </div>
    </div>
</flux:card>
