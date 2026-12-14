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

                <div class="dd-meta" x-data="{ open: false }"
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

                    <flux:modal.trigger name="{{ $modalName }}">
                        <flux:tooltip content="Delete">
                            <flux:button wire:click="confirmDelete({{ $node->id }})" size="sm" variant="ghost"
                                icon="trash" class="text-red-500" />
                        </flux:tooltip>
                    </flux:modal.trigger>




                    <flux:modal.trigger name="edit-menu-item-{{ $node->id }}" class="w-full max-w-xl"
                        wire:key="edit-modal-{{ $node->id }}">
                        <flux:tooltip content="{{ __('Edit') }}">
                            <flux:button type="button" icon="pencil" variant="ghost" size="sm" inset
                                class="me-2 text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10" />
                        </flux:tooltip>
                    </flux:modal.trigger>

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

                    <flux:button wire:click="deleteItem" variant="danger">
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
