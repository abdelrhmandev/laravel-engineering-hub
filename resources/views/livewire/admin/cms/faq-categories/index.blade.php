<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ $module }}</flux:heading>
            <flux:subheading>
                {{ __('Manage system :module', ['module' => Str::lower($module)]) }} ({{ $row->total() }})
            </flux:subheading>
        </div>
        @if (auth('admin')->user()?->can($permissionPrefix.'.create'))
            <flux:button href="{{ route('admin.'.$route.'.create') }}" wire:navigate variant="primary" icon="plus">
                {{ __('Add New FAQ Category') }}
            </flux:button>
        @endif
    </div>

    <flux:field>
        <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search by title...') }}"
            icon="magnifying-glass" clearable />
    </flux:field>

    <flux:card class="overflow-hidden p-0" wire:loading.class="opacity-50 pointer-events-none">
        <table class="w-full text-sm">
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
                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                            {{ $faqCategory->translate?->title ?? '' }}
                        </td>
                        <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">{{ $faqCategory->faqs_count }}</td>
                        <td class="px-4 py-3 text-zinc-400">
                            {{ $faqCategory->created_at?->diffForHumans() }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                @if ($canEdit)
                                    <flux:tooltip content="{{ __('Edit') }}">
                                        <flux:button href="{{ route('admin.'.$route.'.edit', $faqCategory) }}"
                                            wire:navigate size="sm" variant="ghost" icon="pencil" />
                                    </flux:tooltip>
                                @endif
                                @if ($canDelete)
                                    <flux:tooltip content="{{ __('Delete') }}">
                                        <flux:button wire:click="confirmDelete({{ $faqCategory->id }})" size="sm"
                                            variant="ghost" icon="trash" class="text-red-500" />
                                    </flux:tooltip>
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

    <div>{{ $row->links() }}</div>
    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />
</div>
