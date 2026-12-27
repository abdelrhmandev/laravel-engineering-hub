<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="w-full min-w-0 lg:flex-1">
            <flux:heading size="xl">{{ ucfirst($module) }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }} ({{ $row->total() }})
            </flux:subheading>
        </div>
        @if (auth('admin')->user()
                ?->can($permissionPrefix . '.create'))
            <flux:button href="{{ route('admin.' . $route . '.create') }}" wire:navigate variant="primary" icon="plus" class="w-full max-w-full lg:w-auto">
                {{ __('Add New ' . ucfirst(\Str::singular($module))) }}
            </flux:button>
        @endif
    </div>

    {{-- Search --}}





    <div class="flex flex-wrap gap-4">
        <flux:field class="min-w-0 flex-1 max-xl:basis-full">
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
                icon="magnifying-glass" clearable />
        </flux:field>
    </div>









    {{-- Table --}}
    <div class="hidden min-w-0 xl:block" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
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
                        data-testimonial-sortable-item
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
                            <div class="flex flex-wrap items-center justify-end gap-3">


                                @if ($canEdit)
                                    <a href="{{ route('admin.' . $route . '.edit', $testimonial) }}" wire:navigate
                                        class="font-medium text-zinc-700 hover:underline dark:text-zinc-300">{{ __('Edit') }}</a>
                                @endif

                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $testimonial->id }})"
                                        class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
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

    <div class="space-y-3 xl:hidden" wire:loading.class="opacity-50 pointer-events-none"
        data-testimonials-sortable>
        @forelse ($row as $testimonial)
            <div wire:key="testimonial-card-{{ $testimonial->id }}" data-id="{{ $testimonial->id }}"
                data-testimonial-sortable-item>
            <flux:card class="min-w-0 space-y-3">
                <div class="break-words border-b border-zinc-200 pb-3 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">
                    {{ $testimonial->translate->title ?? '' }}
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Position') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $testimonial->translate->position ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Company') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $testimonial->translate->company ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Order') }}</span>
                    <div class="flex min-w-0 items-center justify-end gap-3">
                        <button type="button"
                            class="drag-handle cursor-grab rounded-md px-2 py-1 text-xs font-medium text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700 active:cursor-grabbing dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                            title="{{ __('Drag to reorder') }}">
                            {{ __('Reorder') }}
                        </button>
                        <span class="text-zinc-700 dark:text-zinc-200">{{ $testimonial->order }}</span>
                    </div>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-500 dark:text-zinc-400">
                        {{ $testimonial->created_at->diffForHumans() }}<br>
                        {{ $testimonial->created_at->format('d M, Y - h:i A') }}
                    </span>
                </div>

                @if ($canEdit || $canDelete)
                    <div class="flex flex-wrap items-center gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        @if ($canEdit)
                            <a href="{{ route('admin.' . $route . '.edit', $testimonial) }}" wire:navigate
                                class="font-medium text-zinc-700 hover:underline dark:text-zinc-300">{{ __('Edit') }}</a>
                        @endif

                        @if ($canDelete)
                            <button type="button" wire:click="confirmDelete({{ $testimonial->id }})"
                                class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
                        @endif
                    </div>
                @endif
            </flux:card>
            </div>
        @empty
            <flux:card class="py-12 text-center text-zinc-400">
                {{ $search ? __('No ' . $module . ' found.') : __('No ' . $module . ' yet.') }}
            </flux:card>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    {{-- Delete Confirm Modal --}}
</div>
@assets
    @vite(['resources/js/components/testimonials.js'])
@endassets
