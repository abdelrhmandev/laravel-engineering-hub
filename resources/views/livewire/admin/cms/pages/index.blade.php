<div class="space-y-6 min-w-0">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <flux:heading size="xl">{{ ucfirst($module) }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }}
                ({{ $row->count() }})
            </flux:subheading>
        </div>

        @if (auth('admin')->user()
                ?->can($permissionPrefix . '.create'))
            <flux:button href="{{ route('admin.' . $route . '.create') }}" wire:navigate variant="primary" icon="plus"
                class="w-full sm:w-auto">
                {{ __('Add New ' . ucfirst(\Str::singular($module))) }}
            </flux:button>
        @endif
    </div>

    {{-- Search and Status Filter --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
        <flux:field class="min-w-0">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
                icon="magnifying-glass" clearable />
        </flux:field>

        <flux:field class="w-full sm:w-48">
            <flux:select wire:model.live="activeFilter" title="{{ __('Filter by status') }}"
                placeholder="{{ __('Filter by status') }}" clearable>
                <flux:select.option value="">{{ __('All Status') }}</flux:select.option>
                <flux:select.option value="1">{{ __('Active') }}</flux:select.option>
                <flux:select.option value="0">{{ __('Inactive') }}</flux:select.option>
            </flux:select>
        </flux:field>
    </div>

    {{-- All / Trash Filters --}}
    @if ($this->counts['trash'] > 0)
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-zinc-200 dark:border-zinc-700">
            <button wire:click="setFilter('all')"
                class="pb-2 text-sm font-medium border-b-2 transition
                {{ $statusFilter === 'all'
                    ? 'border-zinc-900 text-zinc-900 dark:text-white dark:border-white'
                    : 'border-transparent text-zinc-500 hover:text-zinc-700' }}">
                {{ __('All') }} ({{ $this->counts['all'] }})
            </button>

            <button wire:click="setFilter('trash')"
                class="pb-2 text-sm font-medium border-b-2 transition
                {{ $statusFilter === 'trash'
                    ? 'border-red-600 text-red-600'
                    : 'border-transparent text-zinc-500 hover:text-red-500' }}">
                {{ __('Trash') }} ({{ $this->counts['trash'] }})
            </button>
        </div>
    @endif

    @php
        $auth = auth('admin')->user();
        $canEdit = $auth->can($permissionPrefix . '.edit');
        $canDelete = $auth->can($permissionPrefix . '.delete');
    @endphp

    {{-- Desktop Table --}}
    <div class="hidden lg:block">
        <flux:card class="p-0 overflow-hidden" wire:loading.class="opacity-50 pointer-events-none">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                        <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Title') }}
                        </th>
                        <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Sub Title') }}
                        </th>
                        <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Status') }}
                        </th>
                        <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Show In Home') }}
                        </th>
                        <th class="px-4 py-3 text-start">
                            <button wire:click="sort('created_at')"
                                class="flex items-center gap-1 font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200">
                                {{ __('Created at') }}

                                @if ($sortBy === 'created_at')
                                    <flux:icon name="{{ $sortDir === 'asc' ? 'chevron-up' : 'chevron-down' }}"
                                        class="size-4 text-primary-500" />
                                @else
                                    <flux:icon name="chevrons-up-down" class="size-4 opacity-40" />
                                @endif
                            </button>
                        </th>
                        <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Actions') }}
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                    @forelse ($row as $page)
                        <tr wire:key="page-desktop-{{ $page->id }}"
                            class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if ($page->image)
                                        <img src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->name }}"
                                            class="size-9 rounded-full object-cover shadow-sm shrink-0" />
                                    @endif
                                    <span class="min-w-0 break-words">
                                        {{ $page->translate->title }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                <span class="break-words">
                                    {{ $page->translate->sub_title ?? __('N/A') }}
                                </span>
                            </td>

                            <td class="px-4 py-3">

                                @if ($page->is_active)
                                    <flux:badge color="green" size="sm">
                                        {{ __('Active') }}
                                    </flux:badge>
                                @else
                                    <flux:badge color="red" size="sm">
                                        {{ __('Inactive') }}
                                    </flux:badge>
                                @endif

                            </td>

                            <td class="px-4 py-3">
                                @if ($page->id != 1)
                                    <div class="flex items-center gap-2">
                                        <flux:switch wire:click="toggleisHomePage({{ $page->id }})"
                                            :checked="$page->show_in_home" />
                                        <span
                                            class="text-sm {{ $page->show_in_home ? 'text-green-600' : 'text-zinc-500' }}">
                                            {{ $page->show_in_home ? 'Yes' : 'No' }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-zinc-400">{{ __('N/A') }}</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-xs text-zinc-400">
                                <div class="flex flex-col">
                                    <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                        {{ $page->created_at->diffForHumans() }}
                                    </span>
                                    <span class="text-zinc-400">
                                        {{ $page->created_at->format('d M, Y - h:i A') }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                    @if ($statusFilter === 'trash')
                                        @if ($canDelete)
                                            <flux:tooltip content="Restore">
                                                <flux:button wire:click="restore({{ $page->id }})" size="sm"
                                                    variant="ghost" icon="arrow-uturn-left" class="text-green-600" />
                                            </flux:tooltip>

                                            <flux:tooltip content="Delete Permanently">
                                                <flux:button wire:click="forceDelete({{ $page->id }})"
                                                    wire:confirm="{{ __('Delete permanently? This cannot be undone.') }}"
                                                    size="sm" variant="ghost" icon="trash"
                                                    class="text-red-500" />
                                            </flux:tooltip>
                                        @endif
                                    @else
                                        @if ($canEdit)
                                            <a href="{{ route('admin.' . $route . '.edit', $page) }}" wire:navigate
                                                class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                                                {{ __('Edit') }}
                                            </a>
                                        @endif

                                        @if ($canDelete)
                                            <button type="button" wire:click="confirmDelete({{ $page->id }})"
                                                class="text-sm font-medium text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                                {{ __('Delete') }}
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-zinc-400">
                                {{ $search ? __('No ' . $module . ' found.') : __('No ' . $module . ' yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </flux:card>
    </div>

    {{-- Mobile and Tablet Cards --}}
    <div class="grid grid-cols-1 gap-4 lg:hidden" wire:loading.class="opacity-50 pointer-events-none">
        @forelse ($row as $page)
            <flux:card wire:key="page-mobile-{{ $page->id }}" class="min-w-0 space-y-4">
                {{-- Card Header --}}
                <div class="flex items-start gap-3 min-w-0">
                    @if ($page->image)
                        <img src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->name }}"
                            class="size-12 rounded-lg object-cover shrink-0" />
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-zinc-900 dark:text-white break-words">
                            {{ $page->translate->title }}
                        </div>

                        <div class="mt-1 text-sm text-zinc-500 dark:text-zinc-400 break-words">
                            {{ $page->translate->sub_title ?? __('N/A') }}
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($page->is_active)
                        <flux:badge color="green" size="sm" icon="check-circle">
                            {{ __('Active') }}
                        </flux:badge>
                    @else
                        <flux:badge color="red" size="sm" icon="x-circle">
                            {{ __('Inactive') }}
                        </flux:badge>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700 sm:grid-cols-2">
                    {{-- Show In Home --}}
                    <div class="min-w-0">
                        <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Show In Home') }}
                        </div>

                        <div class="mt-2">
                            @if ($page->id != 1)
                                <div class="flex items-center gap-2">
                                    <flux:switch wire:click="toggleisHomePage({{ $page->id }})"
                                        :checked="$page->show_in_home" />
                                    <span
                                        class="text-sm {{ $page->show_in_home ? 'text-green-600' : 'text-zinc-500' }}">
                                        {{ $page->show_in_home ? 'Yes' : 'No' }}
                                    </span>
                                </div>
                            @else
                                <span class="text-sm text-zinc-400">{{ __('N/A') }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Created At --}}
                    <div class="min-w-0">
                        <div class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
                            {{ __('Created at') }}
                        </div>
                        <div class="mt-1 text-sm font-medium text-zinc-800 dark:text-zinc-100">
                            {{ $page->created_at->diffForHumans() }}
                        </div>
                        <div class="text-xs text-zinc-400">
                            {{ $page->created_at->format('d M, Y - h:i A') }}
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                @if (($statusFilter === 'trash' && $canDelete) || ($statusFilter !== 'trash' && ($canEdit || $canDelete)))
                    <div
                        class="flex flex-wrap items-center justify-end gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        @if ($statusFilter === 'trash')
                            @if ($canDelete)
                                <flux:button wire:click="restore({{ $page->id }})" size="sm"
                                    variant="ghost" icon="arrow-uturn-left" class="text-green-600">
                                    {{ __('Restore') }}
                                </flux:button>

                                <flux:button wire:click="forceDelete({{ $page->id }})"
                                    wire:confirm="{{ __('Delete permanently? This cannot be undone.') }}"
                                    size="sm" variant="ghost" icon="trash" class="text-red-500">
                                    {{ __('Delete Permanently') }}
                                </flux:button>
                            @endif
                        @else
                            @if ($canEdit)
                                <a href="{{ route('admin.' . $route . '.edit', $page) }}" wire:navigate
                                    class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                                    {{ __('Edit') }}
                                </a>
                            @endif

                            @if ($canDelete)
                                <button type="button" wire:click="confirmDelete({{ $page->id }})"
                                    class="text-sm font-medium text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                    {{ __('Delete') }}
                                </button>
                            @endif
                        @endif
                    </div>
                @endif
            </flux:card>
        @empty
            <flux:card class="py-12 text-center text-zinc-400">
                {{ $search ? __('No ' . $module . ' found.') : __('No ' . $module . ' yet.') }}
            </flux:card>
        @endforelse
    </div>

    {{-- Pagination: unchanged in this round --}}
    <div>
        {{ $row->links() }}
    </div>

    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />

</div>
