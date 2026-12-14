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

    {{-- Search --}}





    <div class="flex gap-4">
        <flux:field class="flex-1">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
                icon="magnifying-glass" clearable />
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
                        {{ __('Position') }}
                    </th>

                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Company') }}
                    </th>

                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Order') }}
                    </th>









                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Created at') }}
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

            <tbody data-testimonials-sortable class="divide-y divide-zinc-100 dark:divide-zinc-700">



                @forelse ($row as $testimonial)
                    <tr wire:key="testimonial-{{ $testimonial->id }}" data-id="{{ $testimonial->id }}"
                        class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3">
                                {{ $testimonial->translate->title ?? '' }}
                            </div>
                        </td>



                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            {{ $testimonial->translate->position ?? '' }}
                        </td>

                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            {{ $testimonial->translate->company ?? '' }}
                        </td>

                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3">
                                <flux:tooltip content="{{ __('Drag to reorder') }}">
                                    <button type="button"
                                        class="drag-handle cursor-grab active:cursor-grabbing
           rounded-md px-2 py-1
           text-xs font-medium
           text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700
           dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                        title="{{ __('Drag to reorder') }}">
                                        {{ __('Reorder') }}
                                    </button>
                                </flux:tooltip>

                                <span class="text-zinc-500 dark:text-zinc-400">
                                    {{ $testimonial->order }}
                                </span>
                            </div>
                        </td>




                        <td class="px-4 py-3 text-zinc-400 text-xs">

                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $testimonial->created_at->diffForHumans() }}
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    {{ $testimonial->created_at->format('d M, Y - h:i A') }}
                                </span>
                            </div>

                        </td>

















                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">


                                @if ($canEdit)
                                    <flux:tooltip content="Edit">
                                        <flux:button href="{{ route('admin.' . $route . '.edit', $testimonial) }}"
                                            wire:navigate size="sm" variant="ghost" icon="pencil" />
                                    </flux:tooltip>
                                @endif

                                @if ($canDelete)
                                    <flux:tooltip content="Delete">
                                        <flux:button wire:click="confirmDelete({{ $testimonial->id }})" size="sm"
                                            variant="ghost" icon="trash" class="text-red-500" />
                                    </flux:tooltip>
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

    {{-- Pagination --}}
    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    {{-- Delete Confirm Modal --}}
</div>
@assets
    @vite(['resources/js/components/testimonials.js'])
@endassets
