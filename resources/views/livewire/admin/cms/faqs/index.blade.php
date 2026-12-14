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
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by auestion Or answer...') }}"
                icon="magnifying-glass" clearable />
        </flux:field>

        <flux:field>
            <flux:select wire:model.live="pageFilter" title="{{ __('Filter by Page') }}"
                placeholder="{{ __('Filter by Page') }}" clearable>
                <flux:select.option value="">{{ __('All Pages') }}</flux:select.option>
                @foreach ($pages as $page)
                    <flux:select.option value="{{ $page->id }}">{{ $page->translate->title }}</flux:select.option>
                @endforeach

            </flux:select>
        </flux:field>

        <flux:field>
            <flux:select wire:model.live="categoryFilter" title="{{ __('Filter by FAQ Category') }}"
                placeholder="{{ __('All Categories') }}" clearable>
                <flux:select.option value="">{{ __('All Categories') }}</flux:select.option>
                @foreach ($categories as $category)
                    <flux:select.option value="{{ $category->id }}">
                        {{ $category->translate->title ?? '' }}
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
                        {{ __('Question') }}


                    </th>


                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Answer') }}
                    </th>

                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('Page') }}
                    </th>

                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">
                        {{ __('FAQ Category') }}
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
                @forelse ($row as $faq)
                    <tr wire:key="faq-{{ $faq->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3">
                                {{ $faq->translate->question ?? '' }}
                            </div>
                        </td>




                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3"> {{ $faq->translate->answer ?? '' }}
                            </div>
                        </td>




                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3">
                                {{ $faq->page->translate->title ?? '' }}
                            </div>
                        </td>

                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-3">
                                {{ $faq->faqCategory?->translate?->title ?? '' }}
                            </div>
                        </td>






                        <td class="px-4 py-3 text-zinc-400 text-xs">

                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $faq->created_at->diffForHumans() }}
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    {{ $faq->created_at->format('d M, Y - h:i A') }}
                                </span>
                            </div>

                        </td>

















                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">

                                @if ($canEdit)
                                    <flux:tooltip content="Edit">
                                        <flux:button href="{{ route('admin.' . $route . '.edit', $faq) }}"
                                            wire:navigate size="sm" variant="ghost" icon="pencil" />
                                    </flux:tooltip>
                                @endif

                                @if ($canDelete)
                                    <flux:tooltip content="Delete">
                                        <flux:button wire:click="confirmDelete({{ $faq->id }})" size="sm"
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
