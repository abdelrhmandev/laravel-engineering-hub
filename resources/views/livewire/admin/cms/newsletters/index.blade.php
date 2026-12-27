<div class="space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-4">

        <div class="min-w-0 flex-1">
            <flux:heading size="xl">{{ __('Newsletters') }}</flux:heading>
            <flux:subheading>{{ __('Manage Newsletters') }} ({{ $newsletters->total() }})</flux:subheading>
        </div>
    </div>

<div class="flex flex-wrap gap-4">
    <flux:field class="min-w-0 flex-1 max-xl:basis-full">
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="{{ __('Search by Name or Email...') }}"
            icon="magnifying-glass"
            clearable
        />
    </flux:field>

    <flux:field class="min-w-0 max-w-full max-xl:basis-full">
        <flux:select
            wire:model.live="subscriptionStatus"
            title="{{ __('Filter by Subscription Status') }}"
            placeholder="{{ __('Filter by Status') }}"
            clearable
        >
            <flux:select.option value="">{{ __('All Subscribers') }}</flux:select.option>
            <flux:select.option value="subscribed">{{ __('Subscribed') }}</flux:select.option>
            <flux:select.option value="unsubscribed">{{ __('Unsubscribed') }}</flux:select.option>
        </flux:select>
    </flux:field>
</div>

    {{-- Table --}}
    <div class="hidden min-w-0 xl:block" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <table class="w-full table-fixed text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">




                    <th class="px-4 py-3 text-start">
                        {{ __('Name') }}
                    </th>

                      <th class="px-4 py-3 text-start">
                        {{ __('Phone') }}
                    </th>

                      <th class="px-4 py-3 text-start">
                        {{ __('Email') }}
                    </th>

                      <th class="px-4 py-3 text-start">
                          {{ __('Subscription status') }}
                      </th>


                    <th class="px-4 py-3 text-start">
                        {{ __('Created at') }}
                    </th> 
                    
                    <th class="px-4 py-3 text-start">
                          {{ __('Actions') }}
                      </th>

                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                @forelse ($newsletters as $newsletter)
                    <tr wire:key="newsletter-{{ $newsletter->id }}"
                        class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">

                        <td class="break-words px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $newsletter->name }}
                        </td>




                        <td class="break-all px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $newsletter->phone }}
                        </td>


                        <td class="break-all px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $newsletter->email }}
                        </td>

                        <td class="break-words px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            <span class="{{ $newsletter->unsubscribed_at ? 'text-zinc-500' : 'text-green-600 dark:text-green-400' }}">
                                {{ $newsletter->unsubscribed_at ? __('Unsubscribed') : __('Subscribed') }}
                            </span>
                            @if ($newsletter->unsubscribed_at)
                                <span class="block text-xs text-zinc-400">
                                    {{ $newsletter->unsubscribed_at->format('d M, Y - h:i A') }}
                                </span>
                            @endif
                        </td>


                          {{-- Date --}}
                        <td class="px-4 py-3 text-xs text-zinc-400">
                             <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $newsletter->created_at->diffForHumans() }}
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    {{ $newsletter->created_at->format('d M, Y - h:i A') }}
                                </span>
                            </div>
                        </td>


                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                        @if ($newsletter->subscribed_at && ! $newsletter->unsubscribed_at)
                            <flux:button
                                variant="danger"
                                size="sm"
                                wire:click="unsubscribe({{ $newsletter->id }})"
                                wire:confirm="{{ __('Are you sure you want to unsubscribe this user?') }}"
                            >
                                {{ __('Unsubscribe') }}
                            </flux:button>
                        @else
                            <flux:button
                                variant="primary"
                                size="sm"
                                wire:click="subscribe({{ $newsletter->id }})"
                                wire:confirm="{{ __('Are you sure you want to subscribe this user?') }}"
                            >
                                {{ __('Subscribe') }}
                            </flux:button>
                        @endif
                        </td>



                      





                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-zinc-400">
                            No Newsletters Added Yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </flux:card>
    </div>

    <div class="space-y-3 xl:hidden" wire:loading.class="opacity-50 pointer-events-none">
        @forelse ($newsletters as $newsletter)
            <flux:card wire:key="newsletter-card-{{ $newsletter->id }}" class="min-w-0 space-y-3">
                <div class="break-words border-b border-zinc-200 pb-3 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">
                    {{ __('Name') }}: {{ $newsletter->name }}
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Phone') }}</span>
                    <span class="min-w-0 break-all text-end text-zinc-700 dark:text-zinc-200">
                        {{ $newsletter->phone }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Email') }}</span>
                    <span class="min-w-0 break-all text-end text-zinc-700 dark:text-zinc-200">
                        {{ $newsletter->email }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Subscription status') }}</span>
                    <span class="min-w-0 break-words text-end {{ $newsletter->unsubscribed_at ? 'text-zinc-500' : 'text-green-600 dark:text-green-400' }}">
                        {{ $newsletter->unsubscribed_at ? __('Unsubscribed') : __('Subscribed') }}
                        @if ($newsletter->unsubscribed_at)
                            <br>{{ $newsletter->unsubscribed_at->format('d M, Y - h:i A') }}
                        @endif
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-500 dark:text-zinc-400">
                        {{ $newsletter->created_at->diffForHumans() }}<br>
                        {{ $newsletter->created_at->format('d M, Y - h:i A') }}
                    </span>
                </div>

                <div class="flex justify-end border-t border-zinc-200 pt-3 dark:border-zinc-700">
                    @if ($newsletter->subscribed_at && ! $newsletter->unsubscribed_at)
                        <flux:button variant="danger" size="sm" wire:click="unsubscribe({{ $newsletter->id }})"
                            wire:confirm="{{ __('Are you sure you want to unsubscribe this user?') }}">
                            {{ __('Unsubscribe') }}
                        </flux:button>
                    @else
                        <flux:button variant="primary" size="sm" wire:click="subscribe({{ $newsletter->id }})"
                            wire:confirm="{{ __('Are you sure you want to subscribe this user?') }}">
                            {{ __('Subscribe') }}
                        </flux:button>
                    @endif
                </div>
            </flux:card>
        @empty
            <flux:card class="py-12 text-center text-zinc-400">
                No Newsletters Added Yet.
            </flux:card>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div>{{ $newsletters->links() }}</div>


</div>
