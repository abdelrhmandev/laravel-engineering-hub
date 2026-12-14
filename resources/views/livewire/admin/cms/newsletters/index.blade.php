<div class="space-y-6">
    <div class="flex items-center justify-between">

        <div>
            <flux:heading size="xl">{{ __('Newsletters') }}</flux:heading>
            <flux:subheading>{{ __('Manage Newsletters') }} ({{ $newsletters->total() }})</flux:subheading>
        </div>
    </div>

<div class="flex gap-4">
    <flux:field class="flex-1">
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="{{ __('Search by Name or Email...') }}"
            icon="magnifying-glass"
            clearable
        />
    </flux:field>

    <flux:field>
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
    <flux:card class="p-0 overflow-hidden" wire:loading.class="opacity-50 pointer-events-none">
        <table class="w-full text-sm">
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

                                                <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $newsletter->name }}
                        </td>




                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $newsletter->phone }}
                        </td>


                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $newsletter->email }}
                        </td>

                        <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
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
                        <td colspan="7" class="py-12 text-center text-zinc-400">
                            No Newsletters Added Yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </flux:card>

    {{-- Pagination --}}
    <div>{{ $newsletters->links() }}</div>


</div>
