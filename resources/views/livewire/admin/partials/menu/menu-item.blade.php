    @php
        $isPage = !empty($node->page_id);
        $pageTrashed = $isPage && $node->page && $node->page->trashed();

        $currentLang = app()->getLocale();
        $displayTitle = $isPage
            ? $node->page->translate->title ?? ($node->page->slug ?? 'Untitled Page')
            : (is_array($node->title)
                ? $node->title[$currentLang] ?? 'Untitled'
                : $node->title);
        $modalName = 'confirm-delete-menu-item-' . $node->id;
    @endphp

    <li class="dd-item" data-id="{{ $node->id }}">
        <div class="dd-item-row">

            <div class="dd-handle drag-handle" title="Drag to reorder">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="5" cy="5" r="1.5" />
                    <circle cx="12" cy="5" r="1.5" />
                    <circle cx="19" cy="5" r="1.5" />

                    <circle cx="5" cy="12" r="1.5" />
                    <circle cx="12" cy="12" r="1.5" />
                    <circle cx="19" cy="12" r="1.5" />

                    <circle cx="5" cy="19" r="1.5" />
                    <circle cx="12" cy="19" r="1.5" />
                    <circle cx="19" cy="19" r="1.5" />
                </svg>
            </div>

            <div class="dd-content-bar">

                <div class="dd-title-block">
                    <span class="fw-bold text-gray-800 menu-item-title" data-menu-item-title="{{ $node->id }}">
                        {{ $displayTitle }}
                    </span>

                    @if ($node->parent_id)
                        <flux:badge size="sm" color="zinc" class="ms-2">Sub item</flux:badge>
                    @endif

                    @if ($pageTrashed)
                        <flux:badge size="sm" color="red" class="ms-2">Page deleted</flux:badge>
                    @endif

                </div>

                <div class="dd-meta flex flex-wrap items-center gap-3" x-data="{ open: false }"
                    x-on:menu-item-updated.window="
            if ($event.detail.id === {{ $node->id }}) {
                open = false
            }
        ">

                    <span class="dd-type">


                        <flux:badge size="sm" color="{{ $isPage ? 'blue' : 'orange' }}"
                            icon="{{ $isPage ? 'document-text' : 'link' }}" class="me-4">
                            {{ $isPage ? 'Page' : 'Custom Link' }}
                        </flux:badge>


                    </span>

                    <div class="dd-actions flex items-center gap-3 text-sm">
                        <flux:modal.trigger name="edit-menu-item-{{ $node->id }}" class="w-full max-w-xl"
                            wire:key="edit-modal-{{ $node->id }}">
                            <button type="button"
                                class="font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                {{ __('Edit') }}
                            </button>
                        </flux:modal.trigger>

                        <flux:modal.trigger name="{{ $modalName }}">
                            <button type="button"
                                class="font-medium text-red-600 hover:underline dark:text-red-400">
                                {{ __('Delete') }}
                            </button>
                        </flux:modal.trigger>
                    </div>

                    @include('livewire.admin.partials.menu.menu-item-modal')



                </div>
            </div>
        </div>

        {{-- Delete confirmation modal --}}
        <flux:modal name="{{ $modalName }}" class="min-w-[22rem]">
            <div class="space-y-4">
                <div>
                    <flux:heading size="lg">Delete menu item?</flux:heading>
                    <flux:subheading>
                        "{{ $displayTitle }}" will be permanently removed from the menu. This can't be undone.
                    </flux:subheading>
                </div>

                <div class="flex gap-2 justify-end">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancel</flux:button>
                    </flux:modal.close>

                    <flux:button type="button" variant="danger" data-menu-delete-confirm="{{ $node->id }}">
                        Delete
                    </flux:button>
                </div>
            </div>
        </flux:modal>


        @if (isset($byParent[$node->id]))
            <ol class="dd-list" data-parent-id="{{ $node->id }}">
                @foreach ($byParent[$node->id] as $child)
                    @include('livewire.admin.partials.menu.menu-item', [
                        'node' => $child,
                        'byParent' => $byParent,
                    ])
                @endforeach
            </ol>
        @endif

    </li>
