<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

        <div class="min-w-0 flex-1">
            <flux:heading size="xl">{{ __('Contacts') }}</flux:heading>
            <flux:subheading>{{ __('Manage Contacts') }} ({{ $contacts->total() }})</flux:subheading>
        </div>
    </div>

    {{-- Table --}}
    @php
        $auth = auth('admin')->user();
        $canDelete = $auth->can('contacts.delete');
    @endphp

    <div class="min-w-0" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <div class="min-w-0 overflow-x-auto">
        <table class="w-full min-w-[72rem] table-fixed text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                    <th class="px-4 py-3 text-start">
                        {{ __('Name') }}
                    </th>
                    <th class="px-4 py-3 text-start">
                        {{ __('Email') }}
                    </th>

                    <th class="px-4 py-3 text-start">
                        {{ __('Phone') }}
                    </th>

                    <th class="px-4 py-3 text-start font-medium text-zinc-500 dark:text-zinc-400">{{ __('Subject') }}
                    </th>
                    <th class="px-4 py-3 text-start">
                        {{ __('Message') }}
                    </th>
                    <th class="px-4 py-3 text-start">
                        {{ __('Created at') }}
                    </th>
                    <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400 w-40 whitespace-nowrap">{{ __('Actions') }}
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700">
                @forelse ($contacts as $contact)
                    <tr wire:key="contact-{{ $contact->id }}"
                        class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">

                        {{-- Name + Email --}}
                        <td class="break-words px-4 py-3">
                            <div class="min-w-0 break-words">
                                {{ $contact->name ?? '' }}
                            </div>
                        </td>



                        <td class="break-all px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $contact->email ?? '' }}
                        </td>

                        <td class="break-all px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $contact->phone ?? '' }}
                        </td>


                        <td class="break-words px-4 py-3 text-zinc-600 dark:text-zinc-300">
                            {{ $contact->subject ?? '' }}
                        </td>


                        <td class="max-w-xs break-words px-4 py-3 text-zinc-500 dark:text-zinc-400">

                            @if (strlen($contact->message) > 80)
                                <div class="flex items-center justify-between gap-2">


                                    <span class="min-w-0 break-words line-clamp-1">
                                        {{ Str::limit($contact->message, 60) }}
                                    </span>

                                    <flux:button wire:click="viewMessage({{ $contact->id }})" size="sm"
                                        variant="ghost" class="shrink-0">
                                        <flux:icon name="eye" class="w-4 h-4" />
                                    </flux:button>

                                </div>
                            @else
                                {{ $contact->message }}
                            @endif

                        </td>

                        {{-- Date --}}
                        <td class="px-4 py-3 text-xs text-zinc-400">
                            <div class="flex flex-col">
                                <span class="font-medium text-zinc-800 dark:text-zinc-100">
                                    {{ $contact->created_at->diffForHumans() }}
                                </span>
                                <span class="text-zinc-400 text-[11px]">
                                    {{ $contact->created_at->format('d M, Y - h:i A') }}
                                </span>
                            </div>
                        </td>



                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center justify-end gap-2">

                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $contact->id }})"
                                        class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 whitespace-nowrap shrink-0">{{ __('Delete') }}</button>
                                @endif

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-zinc-400">
                            No Contacts Added Yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </flux:card>
    </div>


    {{-- Pagination --}}
    <div>{{ $contacts->links() }}</div>

    {{-- Delete Confirm Modal --}}
    <flux:modal name="confirm-delete-contact" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete Contact') }}</flux:heading>
                <flux:subheading>
                    {{ __('Are you sure you want to delete this contact? This action cannot be undone.') }}
                </flux:subheading>
            </div>
            <div class="flex gap-2 justify-end">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button wire:click="deleteContact" variant="danger">
                    {{ __('Delete') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>
    <flux:modal wire:model="showMessageModal" maxWidth="lg">

        <div class="p-6 space-y-4">

            {{-- Header --}}
            <div>
                <h2 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">
                    Message Details
                </h2>
            </div>

            {{-- Info --}}
            @if ($selectedMessage)
                <div class="space-y-2 text-sm">

                    <div>
                        <span class="font-medium">Name:</span>
                        {{ $selectedMessage->name }}
                    </div>

                    <div>
                        <span class="font-medium">Email:</span>
                        {{ $selectedMessage->email }}
                    </div>

                    <div>
                        <span class="font-medium">Subject:</span>
                        {{ $selectedMessage->subject }}
                    </div>

                </div>

                {{-- Message --}}
                <div
                    class="mt-4 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm text-zinc-600 dark:text-zinc-300 whitespace-pre-line">
                    {{ $selectedMessage->message }}
                </div>
            @endif

            {{-- Footer --}}
            <div class="flex justify-end">
                <flux:button wire:click="closeModal" variant="primary">
                    Close
                </flux:button>
            </div>

        </div>

    </flux:modal>

</div>
