<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="w-full min-w-0 lg:flex-1">
            <flux:heading size="xl">{{ $module }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }} ({{ $row->total() }})
            </flux:subheading>
        </div>
        @if (auth('admin')->user()?->can($permissionPrefix.'.create'))
            <flux:button href="{{ route('admin.'.$route.'.create') }}" wire:navigate variant="primary" icon="plus" class="w-full max-w-full lg:w-auto">
                {{ __('Add New FAQ Category') }}
            </flux:button>
        @endif
    </div>

    <flux:field class="w-full min-w-0">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
            icon="magnifying-glass" clearable />
    </flux:field>

    <div class="hidden min-w-0 xl:block" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <table class="w-full table-fixed text-sm">
            <thead>
                <tr class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('Title') }}</th>
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('FAQs') }}</th>
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</th>
                    <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400">{{ __('Actions') }}</th>
                </tr>
            </thead>
            @php
                $auth = auth('admin')->user();
                $canEdit = $auth->can($permissionPrefix.'.edit');
                $canDelete = $auth->can($permissionPrefix.'.delete');
            @endphp
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                @forelse ($row as $faqCategory)
                    <tr wire:key="faq-category-{{ $faqCategory->id }}"
                        class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                        <td class="break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            {{ $faqCategory->translate?->title ?? '' }}
                        </td>
                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">{{ $faqCategory->faqs_count }}</td>
                        <td class="px-4 py-3 text-zinc-400">
                            {{ $faqCategory->created_at?->diffForHumans() }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center justify-end gap-3">
                                @if ($canEdit)
                                    <a href="{{ route('admin.'.$route.'.edit', $faqCategory) }}" wire:navigate
                                        class="font-medium text-zinc-700 hover:underline dark:text-zinc-300">{{ __('Edit') }}</a>
                                @endif
                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $faqCategory->id }})"
                                        class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-zinc-400">
                            {{ $search ? __('No FAQ Categories found.') : __('No FAQ Categories yet.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </flux:card>
    </div>

    <div class="space-y-3 xl:hidden" wire:loading.class="opacity-50 pointer-events-none">
        @forelse ($row as $faqCategory)
            <flux:card wire:key="faq-category-card-{{ $faqCategory->id }}" class="min-w-0 space-y-3">
                <div class="break-words border-b border-zinc-200 pb-3 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">
                    {{ __('Title') }}: {{ $faqCategory->translate?->title ?? '' }}
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('FAQs') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $faqCategory->faqs_count }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-500 dark:text-zinc-400">
                        {{ $faqCategory->created_at?->diffForHumans() }}
                    </span>
                </div>

                @if ($canEdit || $canDelete)
                    <div class="flex flex-wrap items-center gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        @if ($canEdit)
                            <a href="{{ route('admin.'.$route.'.edit', $faqCategory) }}" wire:navigate
                                class="font-medium text-zinc-700 hover:underline dark:text-zinc-300">{{ __('Edit') }}</a>
                        @endif

                        @if ($canDelete)
                            <button type="button" wire:click="confirmDelete({{ $faqCategory->id }})"
                                class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
                        @endif
                    </div>
                @endif
            </flux:card>
        @empty
            <flux:card class="py-12 text-center text-zinc-400">
                {{ $search ? __('No FAQ Categories found.') : __('No FAQ Categories yet.') }}
            </flux:card>
        @endforelse
    </div>

    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
</div>
