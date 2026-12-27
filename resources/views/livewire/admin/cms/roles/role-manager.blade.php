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

            <flux:card class="min-w-0">
                <flux:heading size="md" class="mb-4">Existing Roles ({{ $roles->total() }})</flux:heading>

                <div class="hidden min-w-0 lg:block">
                    <flux:table>
                        <flux:table.columns class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800">
                            <flux:table.column class="font-semibold text-zinc-700 dark:text-zinc-200">Role</flux:table.column>
                            <flux:table.column align="end" class="font-semibold text-zinc-700 dark:text-zinc-200">Actions</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @forelse ($roles as $role)
                                <flux:table.row :key="$role->id" :class="$selectedRoleId === $role->id ? '!bg-zinc-100 dark:!bg-zinc-800' : ''">
                                    <flux:table.cell variant="strong" class="max-w-0 whitespace-normal break-words">
                                        {{ Str::title(str_replace('-', ' ', $role->name)) }}
                                    </flux:table.cell>
                                    <flux:table.cell align="end">
                                        <div class="flex flex-wrap items-center justify-end gap-3">
                                            @if ($role->name === 'super-admin')
                                                <flux:badge color="zinc" icon="lock-closed">Locked</flux:badge>
                                            @else
                                                @if (auth('admin')->user()?->can('roles.edit'))
                                                    <button type="button" wire:click="editRole({{ $role->id }})"
                                                        class="font-medium text-primary-600 hover:underline dark:text-primary-400">
                                                        Update
                                                    </button>
                                                @endif

                                                @if (auth('admin')->user()?->can('roles.delete'))
                                                    <button type="button" wire:click="confirmDelete({{ $role->id }})"
                                                        class="font-medium text-red-600 hover:underline dark:text-red-400">
                                                        Delete
                                                    </button>
                                                @endif
                                            @endif
                                        </div>
                                    </flux:table.cell>
                                </flux:table.row>
                            @empty
                                <flux:table.row>
                                    <flux:table.cell colspan="2" class="py-8 text-center text-zinc-500">
                                        No roles have been created yet.
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforelse
                        </flux:table.rows>
                    </flux:table>
                </div>

                <div class="space-y-3 lg:hidden">
                    @forelse ($roles as $role)
                        <div wire:key="role-card-{{ $role->id }}"
                            @class([
                                'min-w-0 rounded-lg border p-3',
                                'border-blue-300 bg-blue-50 dark:border-blue-700 dark:bg-blue-950/30' => $selectedRoleId === $role->id,
                                'border-zinc-200 dark:border-zinc-700' => $selectedRoleId !== $role->id,
                            ])>
                            <div class="break-words font-medium text-zinc-800 dark:text-zinc-100">
                                {{ Str::title(str_replace('-', ' ', $role->name)) }}
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-3 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                                @if ($role->name === 'super-admin')
                                    <flux:badge color="zinc" icon="lock-closed">Locked</flux:badge>
                                @else
                                    @if (auth('admin')->user()?->can('roles.edit'))
                                        <button type="button" wire:click="editRole({{ $role->id }})"
                                            class="font-medium text-primary-600 hover:underline dark:text-primary-400">
                                            Update
                                        </button>
                                    @endif

                                    @if (auth('admin')->user()?->can('roles.delete'))
                                        <button type="button" wire:click="confirmDelete({{ $role->id }})"
                                            class="font-medium text-red-600 hover:underline dark:text-red-400">
                                            Delete
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center text-zinc-500 dark:border-zinc-700">
                            No roles have been created yet.
                        </div>
                    @endforelse
                </div>

                @if ($roles->hasPages())
                    <div class="mt-4">{{ $roles->links() }}</div>
                @endif
            </flux:card>

            <flux:modal name="confirm-delete-role" title="Are you sure?">
                <p>You are about to delete <strong>{{ $roleNameBeingDeleted }}</strong>. This action cannot be undone.</p>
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
