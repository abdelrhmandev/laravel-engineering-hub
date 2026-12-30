<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0 flex-1">
            <flux:heading size="xl">{{ $module }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }} ({{ $row->total() }})
            </flux:subheading>
        </div>
        @if (auth('admin')->user()?->can($permissionPrefix.'.create'))
            <flux:button href="{{ route('admin.'.$route.'.create') }}" wire:navigate variant="primary" icon="plus" class="w-full sm:w-auto">
                {{ __('Add New FAQ Category') }}
            </flux:button>
        @endif
    </div>

    <flux:field class="w-full min-w-0">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
            icon="magnifying-glass" clearable />
    </flux:field>

    <div class="min-w-0" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <div class="min-w-0 overflow-x-auto">
        <table class="w-full min-w-[48rem] table-fixed text-sm">
            <thead>
                <tr class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('Title') }}</th>
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('FAQs') }}</th>
                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</th>
                    <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400 w-40 whitespace-nowrap">{{ __('Actions') }}</th>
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
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                @if ($canEdit)
                                    <a href="{{ route('admin.'.$route.'.edit', $faqCategory) }}" wire:navigate
                                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 whitespace-nowrap shrink-0">{{ __('Edit') }}</a>
                                @endif
                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $faqCategory->id }})"
                                        class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 whitespace-nowrap shrink-0">{{ __('Delete') }}</button>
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
    </div>
    </flux:card>
    </div>


    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
</div>
