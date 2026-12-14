<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ ucfirst($module) }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }} ({{ $row->total() }})
            </flux:subheading>
        </div>
        @if (auth('admin')->user()
                ?->can($permissionPrefix . '.create'))
            <flux:button href="{{ route('admin.' . $route . '.create') }}" wire:navigate variant="primary" icon="plus">
                {{ __('Add New ' . ucfirst(\Str::singular($module))) }}
            </flux:button>
        @endif
    </div>



    <div class="flex gap-4">
        <flux:field class="flex-1">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
                icon="magnifying-glass" clearable />
        </flux:field>



        <flux:field>
            <flux:select wire:model.live="categoryFilter" title="{{ __('Filter by Category') }}"
                placeholder="{{ __('Filter by Category') }}" clearable>
                <flux:select.option value="">{{ __('All Categories') }}</flux:select.option>
                @foreach ($categories as $category)
                    <flux:select.option value="{{ $category->id }}">{{ $category->translate->title }}
                    </flux:select.option>
                @endforeach

            </flux:select>
        </flux:field>



        <flux:field>
            <flux:select wire:model.live="pageFilter" title="{{ __('Filter by Page') }}"
                placeholder="{{ __('Filter by Page') }}" clearable>
                <flux:select.option value="">{{ __('All Pages') }}</flux:select.option>
                @foreach ($pages as $page)
                    <flux:select.option value="{{ $page->id }}">{{ $page->translate->title }}
                    </flux:select.option>
                @endforeach
            </flux:select>
        </flux:field>
    </div>









    {{-- Table --}}
    <flux:card class="p-0 overflow-hidden" wire:loading.class="opacity-50 pointer-events-none">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Title') }}
                    </th>


                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Category') }}
                    </th>



                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Page') }}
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


                    <th class="px-4 py-3 text-start">
                        <button wire:click="sort('updated_at')"
                            class="flex items-center gap-1 font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200">
                            {{ __('Last Update') }}


                            @if ($sortBy === 'updated_at')
                                <flux:icon name="{{ $sortDir === 'asc' ? 'chevron-up' : 'chevron-down' }}"
                                    class="size-4 text-primary-500" />
                            @else
                                <flux:icon name="chevrons-up-down" class="size-4 opacity-40" />
                            @endif

                        </button>
                    </th>






                    <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400">{{ __('Actions') }}
                    </th>
                </tr>
            </thead>

            @php
                $auth = auth('admin')->user();
                $canEdit = $auth->can($permissionPrefix . '.edit');
                $canDelete = $auth->can($permissionPrefix . '.delete');
            @endphp



            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                @forelse ($row as $client)
                    <tr wire:key="client-{{ $client->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                        <td class="px-4 py-3">
                            <div class="flex min-w-0 items-center gap-3">

                                @if ($client->image)
                                    <div
                                        class="flex size-14 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-white p-1.5 dark:border-zinc-700 dark:bg-zinc-800">
                                        <img src="{{ Storage::disk('public')->url($client->image) }}"
                                            alt="{{ $client->title }}" class="max-h-full max-w-full object-contain" />
                                    </div>
                                @else
                                    <div
                                        class="flex size-14 shrink-0 items-center justify-center rounded-lg bg-zinc-200 text-lg font-semibold text-zinc-600 dark:bg-zinc-700 dark:text-zinc-200">
                                        {{ strtoupper(substr($client->title ?? '?', 0, 1)) }}
                                    </div>
                                @endif

                                <span class="truncate font-medium text-zinc-700 dark:text-zinc-200">
                                    {{ $client->title ?? __('N/A') }}
                                </span>

                            </div>
                        </td>





                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3"> {{ $client->category->translate->title ?? '' }}</div>
                        </td>




                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3"> {{ $client->page->translate->title ?? '' }}</div>
                        </td>










                        <td class="px-4 py-3 text-zinc-400 text-xs">

                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $client->created_at->diffForHumans() }}
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    {{ $client->created_at->format('d M, Y - h:i A') }}
                                </span>
                            </div>

                        </td>



                        <td class="px-4 py-3 text-zinc-400 text-xs">

                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    @if ($client->updated_at)
                                        {{ $client->updated_at->diffForHumans() }}
                                    @endif
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    @if ($client->updated_at)
                                        {{ $client->updated_at->format('d M, Y - h:i A') }}
                                    @endif
                                </span>
                            </div>

                        </td>





                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">

                                @if ($canEdit)
                                    <flux:tooltip content="Edit">
                                        <flux:button href="{{ route('admin.' . $route . '.edit', $client) }}"
                                            wire:navigate size="sm" variant="ghost" icon="pencil" />
                                    </flux:tooltip>
                                @endif

                                @if ($canDelete)
                                    <flux:tooltip content="Delete">
                                        <flux:button wire:click="confirmDelete({{ $client->id }})" size="sm"
                                            variant="ghost" icon="trash" class="text-red-500" />
                                    </flux:tooltip>
                                @endif


                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-zinc-400">
                            {{ $search ? __('No ' . $module . ' found.') : __('No ' . $module . ' yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </flux:card>

    {{-- Pagination --}}
    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    {{-- Delete Confirm Modal --}}
</div>
