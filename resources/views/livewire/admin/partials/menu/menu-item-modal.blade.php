<flux:modal name="edit-menu-item-{{ $node->id }}" class="w-full max-w-xl" wire:key="edit-modal-{{ $node->id }}"
    x-data="{ formErrors: {} }"
    x-on:menu-item-validation-failed.window="
        if ($event.detail.id === {{ $node->id }}) {
            formErrors = $event.detail.errors;
        }
    "
    x-on:menu-item-updated.window="
        if ($event.detail.id === {{ $node->id }}) {
            formErrors = {};
        }
    ">
    <div class="space-y-5">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-4">



            <div>
                <flux:heading size="lg">Edit Menu Item</flux:heading>
                <flux:text variant="muted" class="mt-1">Customize this menu item.</flux:text>
            </div>

            @if ($isPage)
                <flux:badge size="sm" color="blue" icon="document-text">Page</flux:badge>
            @else
                <flux:badge size="sm" color="orange" icon="link">Custom Link</flux:badge>
            @endif

        </div>

        <flux:separator />

        {{-- Languages --}}
        <div class="space-y-3">
            @foreach (\LaravelLocalization::getSupportedLocales() as $langCode => $langName)
                @php
                    $flagUrl = config("project.locale_flags.{$langCode}");

                    $displayTitle = $isPage
                        ? $node->page?->translations?->firstWhere('locale', $langCode)?->title ??
                            ($node->page?->slug ?? 'Untitled Page')
                        : (is_array($node->title)
                            ? $node->title[$langCode] ?? 'Untitled'
                            : $node->title);

                    $displaySlug = $isPage
                        ? $node->page?->translations?->firstWhere('locale', $langCode)?->slug
                        : (is_array($node->slug)
                            ? $node->slug[$langCode] ?? null
                            : $node->slug);
                @endphp

                <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
                    <div
                        class="flex items-center gap-2 border-b border-zinc-200 bg-zinc-50 px-4 py-3 dark:border-zinc-700 dark:bg-zinc-800/50">
                        @if ($flagUrl)
                            <img src="{{ $flagUrl }}" alt="{{ $langCode }}"
                                class="h-4 w-6 rounded-sm object-cover">
                        @endif
                        <span
                            class="text-sm font-semibold text-zinc-700 dark:text-zinc-200">{{ $langName['native'] }}</span>
                        <span class="text-xs text-zinc-400">{{ strtoupper($langCode) }}</span>
                    </div>

                    <div class="space-y-4 p-4">
                        <flux:field>
                            <flux:label>Link Text</flux:label>
                            <flux:input wire:model="title.{{ $node->id }}.{{ $langCode }}"
                                placeholder="Link Text" />

                            <template x-if="formErrors['title.{{ $langCode }}']">
                                <div class="mt-1 text-sm font-medium text-red-600 dark:text-red-400"
                                    x-text="formErrors['title.{{ $langCode }}']?.[0]"></div>
                            </template>
                        </flux:field>

                        @if ($isPage)
                            <div
                                class="rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-3 dark:border-zinc-700 dark:bg-zinc-800/50">
                                <div class="text-xs font-medium uppercase tracking-wide text-zinc-400">Original</div>
                                <div class="mt-1 text-sm text-zinc-700 dark:text-zinc-300">{{ $displayTitle }}</div>
                            </div>

                            @if ($displaySlug)
                                <flux:field>
                                    <flux:label>Original Link URL</flux:label>
                                    <div
                                        class="rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-800/50">
                                        <a href="{{ route('pages.show', $displaySlug) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300">
                                            {{ route('pages.show', $displaySlug) }}
                                            <flux:icon name="arrow-top-right-on-square" class="size-4" />
                                        </a>
                                    </div>
                                </flux:field>
                            @endif

                            <div
                                class="flex items-start gap-2 rounded-lg bg-blue-50 px-3 py-2.5 text-sm text-blue-700 dark:bg-blue-500/10 dark:text-blue-300">
                                <flux:icon name="information-circle" class="mt-0.5 size-4 shrink-0" />
                                <span>The URL is automatically controlled by the linked page and cannot be changed from
                                    the menu.</span>
                            </div>
                        @else
                            <flux:field>
                                <flux:label>Link URL</flux:label>
                                <flux:input wire:model="url.{{ $node->id }}.{{ $langCode }}"
                                    placeholder="https://example.com" />

                                <template x-if="formErrors['url.{{ $langCode }}']">
                                    <div class="mt-1 text-sm font-medium text-red-600 dark:text-red-400"
                                        x-text="formErrors['url.{{ $langCode }}']?.[0]"></div>
                                </template>
                            </flux:field>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <flux:separator />

        <div class="flex items-center justify-end gap-2">
            <flux:modal.close>
                <flux:button type="button" variant="ghost">Cancel</flux:button>
            </flux:modal.close>

            <flux:button type="button" variant="primary" wire:click="updateItem({{ $node->id }})"
                wire:loading.attr="disabled" wire:target="updateItem">
                <span wire:loading.remove wire:target="updateItem">Save Changes</span>
                <span wire:loading wire:target="updateItem">Saving...</span>
            </flux:button>
        </div>
    </div>
</flux:modal>
