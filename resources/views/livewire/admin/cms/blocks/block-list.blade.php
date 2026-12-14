<div class="space-y-6">

    {{-- ================================================================ --}}
    {{-- HEADER                                                           --}}
    {{-- ================================================================ --}}

    <div class="flex items-start justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">
                {{ __('Block Lists') }}
            </flux:heading>
        </div>

        @if (auth('admin')->user()?->can('blocks.create'))
            <flux:button type="button" variant="ghost" icon="cube" href="{{ route('admin.blocks.index') }}">
                {{ __('Add Block') }}
            </flux:button>
        @endif
    </div>



    <flux:field>

        <flux:input wire:model.live.debounce.300ms="search" placeholder="{{ __('Search blocks titles...') }}"
            icon="magnifying-glass" clearable />

    </flux:field>


    <flux:card class="overflow-hidden p-0">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">

                        <th class="px-4 py-3 text-start font-medium">
                            {{ __('Title') }}
                        </th>

                        <th class="px-4 py-3 text-start font-medium">
                            {{ __('Type') }}
                        </th>

                        <th class="px-4 py-3 text-start font-medium">
                            {{ __('Fields') }}
                        </th>

                        <th class="px-4 py-3 text-start font-medium">
                            {{ __('Status') }}
                        </th>

                        <th class="px-4 py-3 text-start font-medium">
                            {{ __('Created at') }}
                        </th>

                        <th class="px-4 py-3 text-end font-medium">
                            {{ __('Actions') }}
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">

                    @forelse ($blocks as $block)
                        <tr wire:key="block-{{ $block->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                            {{-- ================================================= --}}
                            {{-- TITLE                                             --}}
                            {{-- ================================================= --}}

                            <td class="px-4 py-3">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="font-medium">
                                        {{ $block->getTranslatedTitle('en') }}
                                    </span>


                                    @if (!$block->is_active)
                                        <flux:badge color="zinc">
                                            {{ __('Inactive') }}
                                        </flux:badge>
                                    @endif


                                    @if ($block->is_repeatable)
                                        <flux:badge color="purple">
                                            {{ __('Repeatable') }}
                                        </flux:badge>
                                    @endif

                                </div>

                            </td>


                            {{-- ================================================= --}}
                            {{-- TYPE                                              --}}
                            {{-- ================================================= --}}

                            <td class="px-4 py-3">

                                <flux:badge color="yellow">
                                    {{ $block->type }}
                                </flux:badge>

                            </td>


                            {{-- ================================================= --}}
                            {{-- FIELDS                                            --}}
                            {{-- ================================================= --}}

                            <td class="px-4 py-3">

                                <flux:badge color="blue">
                                    {{ $block->fields_count }}
                                    {{ __('fields') }}
                                </flux:badge>

                            </td>


                            {{-- ================================================= --}}
                            {{-- STATUS                                            --}}
                            {{-- ================================================= --}}

                            <td class="px-4 py-3">

                                <flux:switch wire:click="toggleActive({{ $block->id }})"
                                    :checked="$block->is_active" />

                            </td>


                            {{-- ================================================= --}}
                            {{-- CREATED                                           --}}
                            {{-- ================================================= --}}

                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">

                                @if ($block->created_at)
                                    <span title="{{ $block->created_at->format('Y-m-d H:i:s') }}">
                                        {{ $block->created_at->diffForHumans() }}
                                    </span>
                                @else
                                    —
                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- ACTIONS                                           --}}
                            {{-- ================================================= --}}

                            <td class="px-4 py-3">

                                <div class="flex items-center justify-end gap-1">

                                    {{-- Edit --}}
                                    @if (auth('admin')->user()?->can('blocks.edit'))
                                        <flux:button href="{{ route('admin.blocks.index', $block->id) }}"
                                            variant="ghost" size="sm" icon="pencil"
                                            tooltip="{{ __('Edit') }}" />
                                    @endif

                                    {{-- Fields --}}
                                    {{-- <flux:button href="{{ route('admin.blocks.fields', $block) }}" variant="ghost"
                                        size="sm" icon="list-bullet" tooltip="{{ __('Fields') }}" /> --}}


                                    @if (auth('admin')->user()?->can('blocks.delete'))
                                        {{-- Delete --}}
                                        <flux:button wire:click="confirmDelete({{ $block->id }})" variant="ghost"
                                            size="sm" icon="trash" class="text-red-500 hover:text-red-600"
                                            tooltip="{{ __('Delete') }}" />
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-4 py-12 text-center">

                                <div class="space-y-2">

                                    <flux:heading size="sm">
                                        {{ __('No blocks found') }}
                                    </flux:heading>

                                    <flux:text variant="muted">
                                        {{ __('Create your first reusable content block.') }}
                                    </flux:text>

                                </div>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </flux:card>

    <div>
        {{ $blocks->links() }}
    </div>


    <x-admin.confirm-delete-js :module="$module" delete-action="delete" />

</div>
