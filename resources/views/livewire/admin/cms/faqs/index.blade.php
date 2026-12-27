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
            <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by auestion Or answer...') }}"
                icon="magnifying-glass" clearable />
        </flux:field>

        <flux:field class="min-w-0 max-w-full max-xl:basis-full">
            <flux:select wire:model.live="pageFilter" title="{{ __('Filter by Page') }}"
                placeholder="{{ __('Filter by Page') }}" clearable>
                <flux:select.option value="">{{ __('All Pages') }}</flux:select.option>
                @foreach ($pages as $page)
                    <flux:select.option value="{{ $page->id }}">{{ $page->translate->title }}</flux:select.option>
                @endforeach

            </flux:select>
        </flux:field>

        <flux:field class="min-w-0 max-w-full max-xl:basis-full">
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
    <div class="hidden min-w-0 xl:block" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <table class="w-full table-fixed text-sm">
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

                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-words">
                                {{ $faq->translate->question ?? '' }}
                            </div>
                        </td>




                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-words"> {{ $faq->translate->answer ?? '' }}
                            </div>
                        </td>




                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-words">
                                {{ $faq->page->translate->title ?? '' }}
                            </div>
                        </td>

                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            <div class="min-w-0 break-words">
                                {{ $faq->faqCategory?->translate?->title ?? '' }}
                            </div>
                        </td>






                        <td class="px-4 py-3 text-xs text-zinc-400">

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
                            <div class="flex flex-wrap items-center justify-end gap-3">

                                @if ($canEdit)
                                    <a href="{{ route('admin.' . $route . '.edit', $faq) }}" wire:navigate
                                        class="font-medium text-zinc-700 hover:underline dark:text-zinc-300">{{ __('Edit') }}</a>
                                @endif

                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $faq->id }})"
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

    <div class="space-y-3 xl:hidden" wire:loading.class="opacity-50 pointer-events-none">
        <div class="flex flex-wrap justify-end gap-2">
            <button type="button" wire:click="sort('created_at')"
                class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">
                {{ __('Created at') }}
                @if ($sortBy === 'created_at')
                    <flux:icon name="{{ $sortDir === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="size-4" />
                @else
                    <flux:icon name="chevrons-up-down" class="size-4 opacity-40" />
                @endif
            </button>
        </div>

        @forelse ($row as $faq)
            <flux:card wire:key="faq-card-{{ $faq->id }}" class="min-w-0 space-y-3">
                <div class="break-words border-b border-zinc-200 pb-3 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">
                    {{ __('Question') }}: {{ $faq->translate->question ?? '' }}
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Answer') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $faq->translate->answer ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Page') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $faq->page->translate->title ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('FAQ Category') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $faq->faqCategory?->translate?->title ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-500 dark:text-zinc-400">
                        {{ $faq->created_at->diffForHumans() }}<br>
                        {{ $faq->created_at->format('d M, Y - h:i A') }}
                    </span>
                </div>

                @if ($canEdit || $canDelete)
                    <div class="flex flex-wrap items-center gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        @if ($canEdit)
                            <a href="{{ route('admin.' . $route . '.edit', $faq) }}" wire:navigate
                                class="font-medium text-zinc-700 hover:underline dark:text-zinc-300">{{ __('Edit') }}</a>
                        @endif

                        @if ($canDelete)
                            <button type="button" wire:click="confirmDelete({{ $faq->id }})"
                                class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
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

    {{-- Pagination --}}
    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
    {{-- Delete Confirm Modal --}}
</div>
