<div class="space-y-6">
    <div>
        <flux:heading size="xl">Role Management</flux:heading>
        <flux:subheading>Manage system access levels and role-based permissions.</flux:subheading>
    </div>

    <div class="grid min-w-0 grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6">
            <flux:card class="min-w-0 space-y-4">
                <flux:heading size="md">
                    {{ $selectedRoleId ? 'Update Role' : 'Create New Role' }}
                    <span class="ms-1 text-red-500">*</span>
                </flux:heading>

                <flux:input wire:model="name" label="Role Title" placeholder="e.g. Content Editor" />

                <div class="flex flex-wrap gap-2">
                    @if ($selectedRoleId)
                        @if (auth('admin')->user()?->can('roles.edit'))
                            <flux:button wire:click="updateRole" variant="primary">Update Role</flux:button>
                        @endif

                        <flux:button wire:click="resetForm" variant="ghost">Cancel</flux:button>
                    @elseif (auth('admin')->user()?->can('roles.create'))
                        <flux:button wire:click="createRole" variant="primary">Create Role</flux:button>
                    @endif
                </div>
            </flux:card>

            <flux:card class="min-w-0 border border-zinc-200 dark:border-zinc-700">
                <flux:heading size="md" class="mb-4">Existing Roles ({{ $roles->total() }})</flux:heading>

                <flux:table class="w-full table-fixed">
                    <flux:table.columns
                        class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                        <flux:table.column class="min-w-0 font-semibold text-zinc-700 dark:text-zinc-200">Role
                        </flux:table.column>
                        <flux:table.column align="end"
                            class="w-28 whitespace-nowrap font-semibold text-zinc-700 dark:text-zinc-200">
                            Actions</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows class="divide-y divide-zinc-100 dark:divide-zinc-700">
                        @forelse ($roles as $role)
                            <flux:table.row :key="$role->id"
                                :class="$selectedRoleId === $role->id
                                    ? '!bg-zinc-100 hover:!bg-zinc-100 dark:!bg-zinc-800 dark:hover:!bg-zinc-800'
                                    : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/50'">
                                <flux:table.cell variant="strong" class="min-w-0 whitespace-normal break-words">
                                    {{ Str::title(str_replace('-', ' ', $role->name)) }}
                                </flux:table.cell>
                                <flux:table.cell align="end" class="min-w-0">
                                    <div class="flex min-w-0 flex-wrap items-center justify-end gap-2">
                                        @if ($role->name === 'super-admin')
                                            <flux:badge color="zinc" icon="lock-closed">Locked</flux:badge>
                                        @else
                                            @if (auth('admin')->user()?->can('roles.edit'))
                                                <button type="button" wire:click="editRole({{ $role->id }})"
                                                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 whitespace-nowrap">
                                                    Edit
                                                </button>
                                            @endif

                                            @if (auth('admin')->user()?->can('roles.delete'))
                                                <button type="button"
                                                    wire:click="confirmDelete({{ $role->id }})"
                                                    class="inline-flex items-center justify-center rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 whitespace-nowrap">
                                                    Delete
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            <flux:table.row>
                                <flux:table.cell colspan="2" class="py-12 text-center text-zinc-500">
                                    No roles have been created yet.
                                </flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>

                @if ($roles->hasPages())
                    <div class="mt-4">{{ $roles->links() }}</div>
                @endif
            </flux:card>

            <flux:modal name="confirm-delete-role" title="Are you sure?">
                <p>You are about to delete <strong>{{ $roleNameBeingDeleted }}</strong>. This action cannot be undone.
                </p>
                <div class="mt-4 flex flex-wrap justify-end gap-2">
                    <flux:button variant="ghost" x-on:click="$flux.modal('confirm-delete-role').close()">
                        Cancel
                    </flux:button>
                    <flux:button variant="danger" wire:click="deleteRoleConfirmed({{ $roleIdBeingDeleted }})">
                        Confirm Delete
                    </flux:button>
                </div>
            </flux:modal>
        </div>

        <div class="min-w-0 lg:col-span-2">
            <flux:card class="min-w-0 h-full">
                <flux:heading size="md" class="mb-4">Assigned Permissions</flux:heading>
                @include('livewire.admin.cms.roles.assigned_permissions')
            </flux:card>
        </div>
    </div>
</div>
