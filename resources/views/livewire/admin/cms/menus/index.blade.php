<div class="p-4 sm:p-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="mb-6 flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <flux:heading size="xl">
                Menus
            </flux:heading>

            <flux:text variant="muted" class="mt-1">
                Manage your menu structure and menu items.
            </flux:text>
        </div>

        <flux:button wire:click="$set('editingMenuId', 'new')" variant="primary" icon="plus" class="w-full sm:w-auto">
            Add New Menu
        </flux:button>

    </div>


    {{-- =========================================================
        CREATE MENU
    ========================================================== --}}
    @if ($editingMenuId === 'new')

        <flux:card class="mb-6">

            <div class="flex items-center justify-between mb-5">

                <div>
                    <flux:heading size="sm">
                        Add New Menu
                    </flux:heading>

                    <flux:text variant="muted" size="sm" class="mt-1">
                        Create a new menu and assign it to a location.
                    </flux:text>
                </div>

                <flux:button wire:click="cancelEdit" icon="x-mark" variant="ghost" />

            </div>


            <div class="space-y-4">

                {{-- MENU NAME --}}
                @foreach (\LaravelLocalization::getSupportedLocales() as $langCode => $langName)
                    @php
                        $flagUrl = config("project.locale_flags.{$langCode}");
                    @endphp

                    <div class="rounded-lg border border-zinc-200 p-3 space-y-2 dark:border-zinc-700">

                        <div>
                            <flux:badge size="sm" color="zinc" class="inline-flex items-center gap-1.5">

                                @if ($flagUrl)
                                    <img src="{{ $flagUrl }}" class="w-4 h-3 object-cover rounded-sm">
                                @endif

                                {{ $langName['native'] }}

                            </flux:badge>

                            <span class="text-red-500 ms-1">*</span>
                        </div>


                        <flux:field>

                            <flux:input wire:model="name.{{ $langCode }}" placeholder="Menu Name" />

                            <flux:error name="name.{{ $langCode }}" />

                        </flux:field>

                    </div>
                @endforeach


                {{-- LOCATION --}}
                <flux:field>

                    <flux:select wire:model="location" label="Menu Location">

                        @foreach (config('project.admin.menu_locations', []) as $key => $label)
                            <flux:select.option value="{{ $key }}">
                                {{ $label }}
                            </flux:select.option>
                        @endforeach

                    </flux:select>

                    <flux:error name="location" />

                </flux:field>


                {{-- ACTIONS --}}
                <div class="flex gap-2">

                    <flux:button wire:click="createMenu" variant="primary" wire:loading.attr="disabled"
                        wire:target="createMenu">

                        <span wire:loading.remove wire:target="createMenu">
                            Create Menu
                        </span>

                        <span wire:loading wire:target="createMenu">
                            Creating...
                        </span>

                    </flux:button>


                    <flux:button wire:click="cancelEdit" variant="ghost">
                        Cancel
                    </flux:button>

                </div>

            </div>

        </flux:card>

    @endif



    {{-- =========================================================
        SELECT MENU
    ========================================================== --}}
    @if ($editingMenuId !== 'new')

        <flux:card class="mb-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end">

                {{-- SELECT --}}
                <div class="flex-1">

                    <flux:field>

                        <flux:label>
                            Select Menu
                        </flux:label>

                        <flux:select wire:model.live="selectedMenuId">

                            @forelse ($menus as $menu)
                                @php
                                    $menuName = is_array($menu->name)
                                        ? $menu->name[app()->getLocale()] ??
                                            ($menu->name['en'] ?? ($menu->name['ar'] ?? ''))
                                        : $menu->name;

                                    $locationLabel = config(
                                        "project.admin.menu_locations.{$menu->location}",
                                        $menu->location,
                                    );
                                @endphp

                                <flux:select.option value="{{ $menu->id }}">
                                    {{ $menuName }} — {{ $locationLabel }}
                                </flux:select.option>

                            @empty

                                <flux:select.option value="">
                                    No menus available
                                </flux:select.option>
                            @endforelse

                        </flux:select>

                    </flux:field>

                </div>


                {{-- MENU ACTIONS --}}
                @if ($selectedMenuId)
                    <div class="flex flex-wrap items-center gap-2">

                        <button type="button" wire:click="editMenu({{ $selectedMenuId }})"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 whitespace-nowrap">
                            Edit
                        </button>


                        <flux:modal.trigger name="delete-menu">

                            <button type="button"
                                class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 whitespace-nowrap">
                                Delete
                            </button>

                        </flux:modal.trigger>

                    </div>
                @endif

            </div>


            {{-- =====================================================
                EDIT MENU
            ====================================================== --}}
            @if ($editingMenuId && $editingMenuId !== 'new')

                <flux:separator class="my-5" />

                <div class="space-y-4">

                    <flux:heading size="sm">
                        Edit Menu
                    </flux:heading>


                    {{-- MENU NAME --}}
                    @foreach (\LaravelLocalization::getSupportedLocales() as $langCode => $langName)
                        @php
                            $flagUrl = config("project.locale_flags.{$langCode}");
                        @endphp

                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">

                            <div class="mb-2">

                                <flux:badge size="sm" color="zinc" class="inline-flex items-center gap-1.5">

                                    @if ($flagUrl)
                                        <img src="{{ $flagUrl }}" class="w-4 h-3 object-cover rounded-sm">
                                    @endif

                                    {{ $langName['native'] }}

                                </flux:badge>

                                <span class="text-red-500 ms-1">*</span>

                            </div>


                            <flux:field>

                                <flux:input wire:model="name.{{ $langCode }}" placeholder="Menu Name" />

                                <flux:error name="name.{{ $langCode }}" />

                            </flux:field>

                        </div>
                    @endforeach


                    {{-- LOCATION --}}
                    <flux:field>

                        <flux:select wire:model="location" label="Menu Location">

                            @foreach (config('project.admin.menu_locations', []) as $key => $label)
                                <flux:select.option value="{{ $key }}">
                                    {{ $label }}
                                </flux:select.option>
                            @endforeach

                        </flux:select>

                        <flux:error name="location" />

                    </flux:field>


                    {{-- ACTIONS --}}
                    <div class="flex gap-2">

                        <flux:button wire:click="updateMenu" variant="primary" wire:loading.attr="disabled"
                            wire:target="updateMenu">

                            <span wire:loading.remove wire:target="updateMenu">
                                Update Menu
                            </span>

                            <span wire:loading wire:target="updateMenu">
                                Updating...
                            </span>

                        </flux:button>


                        <flux:button wire:click="cancelEdit" variant="ghost">
                            Cancel
                        </flux:button>

                    </div>

                </div>

            @endif

        </flux:card>

    @endif



    {{-- =========================================================
        ADD MENU ITEMS + MENU STRUCTURE
    ========================================================== --}}
    @if ($selectedMenuId && $editingMenuId !== 'new')

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


            {{-- =====================================================
                LEFT: ADD MENU ITEMS
            ====================================================== --}}
            <div class="xl:col-span-1">

                <flux:card class="p-0 overflow-hidden">

                    {{-- PANEL HEADER --}}
                    <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700">

                        <flux:heading size="sm">
                            Add Menu Items
                        </flux:heading>

                        <flux:text variant="muted" size="xs" class="mt-1">
                            Choose items to add to this menu.
                        </flux:text>

                    </div>


                    {{-- =================================================
                        PAGES
                    ================================================== --}}
                    <div x-data="{ open: true }" class="border-b border-zinc-200 dark:border-zinc-700">

                        <button type="button" x-on:click="open = !open"
                            class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                            <div class="flex items-center gap-2">

                                <flux:icon.document-text class="size-4" />

                                <flux:text class="font-medium">
                                    Pages
                                </flux:text>

                            </div>


                            <flux:icon.chevron-down class="size-4 transition-transform"
                                x-bind:class="{ 'rotate-180': open }" />

                        </button>


                        <div x-show="open" x-collapse class="px-5 pb-5">

                            @if (count($availablePages))

                                <flux:error name="selectedPages" />


                                <div class="max-h-64 overflow-y-auto space-y-1">

                                    @foreach ($availablePages as $page)
                                        <label wire:key="page-{{ $page->id }}"
                                            class="flex items-center gap-2 rounded-lg px-2 py-2 cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-800">

                                            <flux:checkbox value="{{ $page->id }}" wire:model="selectedPages" />

                                            <flux:text size="sm">
                                                {{ $page->translate->title ?? $page->slug }}
                                            </flux:text>

                                        </label>
                                    @endforeach

                                </div>


                                <flux:button wire:click="addSelectedPagesToMenu" wire:loading.attr="disabled"
                                    wire:target="addSelectedPagesToMenu,addItem" variant="filled" class="w-full mt-4"
                                    :disabled="$menuStructureUpdating">

                                    @if ($menuStructureUpdating)
                                        <span class="inline-flex items-center justify-center gap-2">
                                            <span aria-hidden="true" class="size-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
                                            Updating menu structure...
                                        </span>
                                    @else
                                        <span wire:loading.remove wire:target="addSelectedPagesToMenu">
                                            Add to Menu
                                        </span>

                                        <span wire:loading wire:target="addSelectedPagesToMenu">
                                            <span class="inline-flex items-center justify-center gap-2">
                                                <span aria-hidden="true" class="size-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
                                                Adding...
                                            </span>
                                        </span>
                                    @endif

                                </flux:button>
                            @else
                                <flux:text variant="muted" size="sm">
                                    No pages available.
                                </flux:text>

                            @endif

                        </div>

                    </div>



                    {{-- =================================================
                        CUSTOM LINKS
                    ================================================== --}}
                    <div x-data="{ open: false }" class="border-b border-zinc-200 dark:border-zinc-700">

                        <button type="button" x-on:click="open = !open"
                            class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                            <div class="flex items-center gap-2">

                                <flux:icon.link class="size-4" />

                                <flux:text class="font-medium">
                                    Custom Links
                                </flux:text>

                            </div>


                            <flux:icon.chevron-down class="size-4 transition-transform"
                                x-bind:class="{ 'rotate-180': open }" />

                        </button>


                        <div x-show="open" x-collapse class="px-5 pb-5">

                            <form wire:submit.prevent="addItem" class="space-y-4">

                                @foreach (\LaravelLocalization::getSupportedLocales() as $langCode => $langName)
                                    @php
                                        $flagUrl = config("project.locale_flags.{$langCode}");
                                    @endphp

                                    <div class="rounded-lg border border-zinc-200 p-3 space-y-3 dark:border-zinc-700">

                                        <flux:badge size="sm" color="zinc"
                                            class="inline-flex items-center gap-1.5">

                                            @if ($flagUrl)
                                                <img src="{{ $flagUrl }}"
                                                    class="w-4 h-3 object-cover rounded-sm">
                                            @endif

                                            {{ $langName['native'] }}

                                        </flux:badge>


                                        <flux:field>

                                            <flux:input wire:model="title.{{ $langCode }}"
                                                placeholder="Link Text" />

                                            <flux:error name="title.{{ $langCode }}" />

                                        </flux:field>


                                        <flux:field>

                                            <flux:input wire:model="url.{{ $langCode }}"
                                                placeholder="URL (e.g. /contact)" />

                                            <flux:error name="url.{{ $langCode }}" />

                                        </flux:field>

                                    </div>
                                @endforeach


                                <flux:button type="submit" variant="primary" class="w-full"
                                    wire:loading.attr="disabled" wire:target="addSelectedPagesToMenu,addItem"
                                    :disabled="$menuStructureUpdating">

                                    @if ($menuStructureUpdating)
                                        <span class="inline-flex items-center justify-center gap-2">
                                            <span aria-hidden="true" class="size-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
                                            Updating menu structure...
                                        </span>
                                    @else
                                        <span wire:loading.remove wire:target="addItem">
                                            Add to Menu
                                        </span>

                                        <span wire:loading wire:target="addItem">
                                            Adding...
                                        </span>
                                    @endif

                                </flux:button>

                            </form>

                        </div>

                    </div>

                </flux:card>

            </div>



            {{-- =====================================================
                RIGHT: MENU STRUCTURE
            ====================================================== --}}
            <div class="xl:col-span-2">

                <flux:card class="p-3 sm:p-4 lg:p-6">

                    <livewire:admin.cms.menus.builder :menuId="$selectedMenuId" :key="'builder-' . $selectedMenuId" />

                </flux:card>

            </div>

        </div>
    @else
        {{-- =========================================================
            NO MENU SELECTED
        ========================================================== --}}
        @if ($editingMenuId !== 'new')
            <flux:card>

                <div class="py-16 text-center">

                    <flux:icon.bars-3 class="mx-auto size-12 text-zinc-300 dark:text-zinc-600 mb-4" />

                    <flux:heading size="sm">
                        Select a menu
                    </flux:heading>

                    <flux:text variant="muted" size="sm" class="mt-1">
                        Select a menu above to start adding and arranging items.
                    </flux:text>

                </div>

            </flux:card>
        @endif

    @endif


    <flux:modal name="delete-menu" class="md:w-[420px]">

    <div class="space-y-5">

        <div class="flex items-start gap-3">

            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">

                <flux:icon.trash class="size-5 text-red-600 dark:text-red-400" />

            </div>

            <div>

                <flux:heading size="lg">
                    Delete Menu?
                </flux:heading>

                <flux:text variant="muted" class="mt-1">
                    Are you sure you want to delete this menu?
                    This action cannot be undone.
                </flux:text>

            </div>

        </div>


        <div class="flex justify-end gap-2">

            <flux:modal.close>

                <flux:button variant="ghost">
                    Cancel
                </flux:button>

            </flux:modal.close>


            <flux:button wire:click="deleteMenu({{ $selectedMenuId }})" wire:loading.attr="disabled"
                wire:target="deleteMenu" variant="danger">

                <span wire:loading.remove wire:target="deleteMenu">
                    Delete Menu
                </span>

                <span wire:loading wire:target="deleteMenu">
                    Deleting...
                </span>

            </flux:button>

        </div>

    </div>

</flux:modal>



</div>






{{-- =============================================================
    MENU BUILDER ASSETS
============================================================= --}}
@assets
    @vite(['resources/js/components/menu-builder-wp.js'])
@endassets



{{-- =============================================================
    BUILDER EVENTS
============================================================= --}}
@script
    <script>
        window.addEventListener('menu-item-updated', function(event) {

            const id = event.detail.id;
            const title = event.detail.title;

            const element = document.querySelector(
                `[data-menu-item-title="${id}"]`
            );

            if (element) {
                element.textContent = title;
            }

        });


        window.addEventListener('menu-builder-deleted', function(event) {

            const builder = document.querySelector('#menu-builder');

            if (!builder) {
                return;
            }

            const html = event.detail.html ?? '';

            builder.innerHTML = html;

            setTimeout(() => {

                if (typeof window.initMenuBuilder === 'function') {
                    window.initMenuBuilder();
                }

            }, 100);

        });


        window.addEventListener('menu-reordered', function(event) {

            const builder = document.querySelector('#menu-builder');

            if (!builder || !event.detail.html) {
                return;
            }

            window.destroyMenuBuilder?.();

            builder.innerHTML = event.detail.html;

            requestAnimationFrame(() => {
                window.initMenuBuilder?.();
            });

        });


        window.addEventListener('menu-tree-refresh', function(event) {

            const builder = document.querySelector('#menu-builder');

            if (!builder) {
                return;
            }

            const html = event.detail?.html;

            if (!html) {
                return;
            }

            window.destroyMenuBuilder?.();

            builder.innerHTML = html;

            Promise.resolve(window.initMenuBuilder?.()).then(() => {
                const operationId = event.detail?.operationId;

                if (operationId) {
                    window.Livewire?.dispatch('menu-structure-rendered', { operationId });
                }
            }).catch(error => {
                const operationId = event.detail?.operationId;

                if (operationId) {
                    window.Livewire?.dispatch('menu-structure-refresh-failed', { operationId });
                }

                console.error('Menu structure initialization failed.', error);
            });

        });
    </script>
@endscript
