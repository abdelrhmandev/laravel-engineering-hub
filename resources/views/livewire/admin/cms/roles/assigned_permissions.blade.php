<flux:error name="selectedPermissions" :deep="false" />

@php
    $groupedPermissions = $permissions->groupBy(fn($permission) => explode('.', $permission->name)[0]);

    $allPermissionNames = $permissions->pluck('name')->values()->all();
@endphp

{{-- Desktop Permissions Table --}}
<div class="hidden min-w-0 lg:block">
    <flux:table>
        <flux:table.rows>
            {{-- Select All --}}
            <flux:table.row>
                <flux:table.cell class="w-1/4 font-bold text-zinc-900 dark:text-zinc-100">
                    Administrator Access
                </flux:table.cell>

                <flux:table.cell>
                    <div x-data
                        x-on:change="
                            $wire.set(
                                'selectedPermissions',
                                $event.target.checked ? @js($allPermissionNames) : []
                            )
                        ">
                        <div class="flex items-center gap-2">
                            <flux:checkbox />

                            <span class="text-sm font-semibold text-blue-600">
                                Select All Permissions
                            </span>
                        </div>
                    </div>
                </flux:table.cell>
            </flux:table.row>

            @forelse ($groupedPermissions as $group => $groupPermissions)
                <flux:table.row :key="'permission-group-'.$group">
                    <flux:table.cell class="w-1/4 font-bold uppercase text-zinc-700 dark:text-zinc-300">
                        {{ $group }}
                    </flux:table.cell>

                    <flux:table.cell>
                        <div class="flex flex-wrap gap-x-4 gap-y-3">
                            @foreach ($groupPermissions as $permission)
                                @php
                                    [$module, $action] = explode('.', $permission->name);
                                @endphp

                                <div wire:key="permission-{{ $permission->id }}" x-data
                                    x-on:change="
                                        let checked = $event.target.checked;
                                        let module = '{{ $module }}';
                                        let action = '{{ $action }}';

                                        if (action !== 'index' && checked) {
                                            let indexPermission = module + '.index';

                                            if (!$wire.selectedPermissions.includes(indexPermission)) {
                                                $wire.selectedPermissions.push(indexPermission);
                                            }
                                        }

                                        if (action === 'index' && !checked) {
                                            let updated = $wire.selectedPermissions
                                                .filter(permission => !permission.startsWith(module + '.'));

                                            $wire.set('selectedPermissions', updated);
                                        }
                                    ">
                                    <div class="flex items-center gap-2">
                                        <flux:checkbox wire:model.live="selectedPermissions"
                                            value="{{ $permission->name }}" />

                                        <span class="text-sm capitalize text-zinc-700 dark:text-zinc-300">
                                            {{ ucfirst($action) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="2" class="py-6 text-center text-zinc-500">
                        <div class="flex flex-col items-center gap-3 py-4 text-center">
                            <flux:icon name="shield-check" class="size-10 text-zinc-300" />

                            <span>
                                No permissions configured. Please sync permissions first.
                            </span>

                            <flux:button variant="primary" icon="arrow-path"
                                href="{{ route('admin.permissions.index') }}">
                                Sync Now
                            </flux:button>
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>

{{-- Responsive Permissions Cards --}}
<div class="space-y-3 lg:hidden">

    {{-- Select All --}}
    <div x-data
        x-on:change="
            $wire.set(
                'selectedPermissions',
                $event.target.checked ? @js($allPermissionNames) : []
            )
        "
        class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
        <div class="flex items-center gap-2">
            <flux:checkbox />

            <span class="text-sm font-semibold text-blue-600">
                Select All Permissions
            </span>
        </div>
    </div>

    @forelse ($groupedPermissions as $group => $groupPermissions)
        <flux:card wire:key="permission-group-card-{{ $group }}" class="min-w-0 space-y-3">
            <flux:heading size="sm" class="break-words uppercase">
                {{ $group }}
            </flux:heading>

            <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($groupPermissions as $permission)
                    @php
                        [$module, $action] = explode('.', $permission->name);
                    @endphp

                    <div wire:key="permission-card-{{ $permission->id }}" x-data
                        x-on:change="
                            let checked = $event.target.checked;
                            let module = '{{ $module }}';
                            let action = '{{ $action }}';

                            if (action !== 'index' && checked) {
                                let indexPermission = module + '.index';

                                if (!$wire.selectedPermissions.includes(indexPermission)) {
                                    $wire.selectedPermissions.push(indexPermission);
                                }
                            }

                            if (action === 'index' && !checked) {
                                let updated = $wire.selectedPermissions
                                    .filter(permission => !permission.startsWith(module + '.'));

                                $wire.set('selectedPermissions', updated);
                            }
                        "
                        class="min-w-0 rounded-md border border-zinc-200 p-3 dark:border-zinc-700">
                        <div class="flex items-center gap-2">
                            <flux:checkbox wire:model.live="selectedPermissions" value="{{ $permission->name }}" />

                            <span class="text-sm capitalize text-zinc-700 dark:text-zinc-300">
                                {{ ucfirst($action) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </flux:card>
    @empty
        <flux:card class="flex flex-col items-center gap-3 py-6 text-center text-zinc-500">
            <flux:icon name="shield-check" class="size-10 text-zinc-300" />

            <span>
                No permissions configured. Please sync permissions first.
            </span>

            <flux:button variant="primary" icon="arrow-path" href="{{ route('admin.permissions.index') }}">
                Sync Now
            </flux:button>
        </flux:card>
    @endforelse
</div>
