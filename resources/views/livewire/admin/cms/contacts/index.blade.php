<div class="space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-4">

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

    <div class="hidden min-w-0 xl:block" wire:loading.class="opacity-50 pointer-events-none">
    <flux:card class="min-w-0 overflow-hidden p-0">
        <table class="w-full table-fixed text-sm">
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
                    <th class="px-4 py-3 text-end font-medium text-zinc-500 dark:text-zinc-400">{{ __('Actions') }}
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
                            <div class="flex flex-wrap items-center justify-end gap-3">

                                @if ($canDelete)
                                    <button type="button" wire:click="confirmDelete({{ $contact->id }})"
                                        class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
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
    </flux:card>
    </div>

    <div class="space-y-3 xl:hidden" wire:loading.class="opacity-50 pointer-events-none">
        @forelse ($contacts as $contact)
            <flux:card wire:key="contact-card-{{ $contact->id }}" class="min-w-0 space-y-3">
                <div class="break-words border-b border-zinc-200 pb-3 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">
                    {{ __('Name') }}: {{ $contact->name ?? '' }}
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Email') }}</span>
                    <span class="min-w-0 break-all text-end text-zinc-700 dark:text-zinc-200">
                        {{ $contact->email ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Phone') }}</span>
                    <span class="min-w-0 break-all text-end text-zinc-700 dark:text-zinc-200">
                        {{ $contact->phone ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Subject') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-700 dark:text-zinc-200">
                        {{ $contact->subject ?? '' }}
                    </span>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Message') }}</span>
                    <div class="min-w-0 text-end text-zinc-600 dark:text-zinc-300">
                        @if (strlen($contact->message) > 80)
                            <span class="break-words">{{ Str::limit($contact->message, 60) }}</span>
                            <flux:button wire:click="viewMessage({{ $contact->id }})" size="sm" variant="ghost"
                                class="ms-1 shrink-0">
                                <flux:icon name="eye" class="size-4" />
                            </flux:button>
                        @else
                            <span class="break-words">{{ $contact->message }}</span>
                        @endif
                    </div>
                </div>

                <div class="grid min-w-0 grid-cols-[5rem_minmax(0,1fr)] gap-3 text-sm">
                    <span class="text-zinc-500 dark:text-zinc-400">{{ __('Created at') }}</span>
                    <span class="min-w-0 break-words text-end text-zinc-500 dark:text-zinc-400">
                        {{ $contact->created_at->diffForHumans() }}<br>
                        {{ $contact->created_at->format('d M, Y - h:i A') }}
                    </span>
                </div>

                @if ($canDelete)
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        <button type="button" wire:click="confirmDelete({{ $contact->id }})"
                            class="font-medium text-red-600 hover:underline dark:text-red-400">{{ __('Delete') }}</button>
                    </div>
                @endif
            </flux:card>
        @empty
            <flux:card class="py-12 text-center text-zinc-400">
                No Contacts Added Yet.
            </flux:card>
        @endforelse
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
