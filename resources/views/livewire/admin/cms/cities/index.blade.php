<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 flex-1">
            <flux:heading size="xl">{{ ucfirst($module) }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }} ({{ $row->total() }})
            </flux:subheading>
        </div>
        @if (auth('admin')->user()
                ?->can($permissionPrefix . '.create'))
            <flux:button href="{{ route('admin.' . $route . '.create') }}" wire:navigate variant="primary" icon="plus" class="w-full sm:w-auto">
                {{ __('Add New ' . ucfirst(\Str::singular($module))) }}
            </flux:button>
        @endif
    </div>

    {{-- Search --}}





    <div class="flex flex-wrap items-center gap-4">
        <flux:field class="min-w-0 flex-1 max-xl:basis-full">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
                icon="magnifying-glass" clearable />
        </flux:field>

        <flux:field class="min-w-0 max-w-full max-xl:basis-full">
            <flux:select wire:model.live="countryFilter" title="{{ __('Filter by Country') }}"
                placeholder="{{ __('Filter by Country') }}" clearable>
                <flux:select.option value="">{{ __('All Countries') }}</flux:select.option>
                @foreach ($countries as $country)
                    <flux:select.option value="{{ $country->id }}">{{ $country->title_en }}</flux:select.option>
                @endforeach

            </flux:select>
        </flux:field>

        <button type="button" wire:click="sort('updated_at')"
            class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">
            {{ __('Updated') }}
            @if ($sortBy === 'updated_at')
                <flux:icon name="{{ $sortDir === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="size-4" />
            @else
                <flux:icon name="chevrons-up-down" class="size-4 opacity-40" />
            @endif
        </button>
    </div>









    {{-- Table --}}
    <div class="min-w-0" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <div class="min-w-0 overflow-x-auto">
        <table class="w-full min-w-[56rem] table-fixed text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Title') }}


                    </th>

                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Slug') }}


                    </th>


                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Country') }}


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


                    <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400 w-40 whitespace-nowrap">{{ __('Actions') }}
                    </th>
                </tr>
            </thead>


             @php
                                    $auth = auth('admin')->user();
                                    $canEdit = $auth->can($permissionPrefix . '.edit');
                                    $canDelete = $auth->can($permissionPrefix . '.delete');
                                @endphp


            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                @forelse ($row as $city)
                    <tr wire:key="city-{{ $city->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-words">
                                {{ $city->translate->title ?? '' }}
                            </div>
                        </td>




                        <td class="break-all px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-all"> {{ $city->translate->slug ?? '' }}
                            </div>
                        </td>




                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-words">
                                {{ $city->country->title_en ?? '' }}
                            </div>

                        </td>






                        <td class="px-4 py-3 text-zinc-400 text-xs">

                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $city->created_at->diffForHumans() }}
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    {{ $city->created_at->format('d M, Y - h:i A') }}
                                </span>
                            </div>

                        </td>


















                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center justify-end gap-2">


                                @if ($canEdit)
                                    <a href="{{ route('admin.' . $route . '.edit', $city) }}" wire:navigate
                                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 whitespace-nowrap shrink-0">{{ __('Edit') }}</a>
                                @endif

                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $city->id }})"
                                        class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 whitespace-nowrap shrink-0">{{ __('Delete') }}</button>
                                @endif


                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-zinc-400">
                            {{ $search ? __('No ' . $module . ' found.') : __('No ' . $module . ' yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </flux:card>
    </div>


    {{-- Pagination --}}
    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    {{-- Delete Confirm Modal --}}
</div>
