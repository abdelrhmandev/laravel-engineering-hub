<div class="space-y-5 sm:space-y-6">

    {{-- Permission Manager Header --}}
    <flux:card class="p-4 sm:p-6">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 sm:h-14 sm:w-14">
                    <flux:icon name="shield-check" class="h-6 w-6 text-zinc-600 dark:text-zinc-300 sm:h-7 sm:w-7" />
                </div>

                <div class="min-w-0 space-y-1">
                    <flux:heading size="xl" class="font-bold">
                        Permission Manager
                    </flux:heading>

                    <flux:subheading>
                        Code-First Module Synchronization & Access Control
                    </flux:subheading>
                </div>
            </div>

            <div class="w-full shrink-0 sm:w-auto">
                <flux:button wire:click="syncAll" wire:loading.attr="disabled" variant="primary" icon="arrow-path"
                    class="w-full sm:w-auto">
                    <span wire:loading.remove>Sync All Permissions</span>
                    <span wire:loading>Syncing...</span>
                </flux:button>
            </div>

        </div>
    </flux:card>

    {{-- Prepare Modules --}}
    @php
        $modules = collect(array_keys($componentsList))
            ->merge(array_keys($generatedPermissions))
            ->unique()
            ->sort()
            ->values();

        $pendingModules = $modules->filter(fn($module) => !empty($generatedPermissions[$module]));

        $syncedModules = $modules->filter(fn($module) => empty($generatedPermissions[$module]));
    @endphp

    {{-- Overview --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

        <div class="rounded-xl border border-blue-200 bg-blue-50/70 p-4 dark:border-blue-900 dark:bg-blue-950/30">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/50">
                    <flux:icon name="arrow-path" class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                </div>

                <div class="min-w-0">
                    <div class="text-2xl font-bold tabular-nums text-blue-700 dark:text-blue-400">
                        {{ $pendingModules->count() }}
                    </div>
                    <div class="text-sm font-medium text-blue-700 dark:text-blue-400">
                        Modules Need Sync
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-green-200 bg-green-50/70 p-4 dark:border-green-900 dark:bg-green-950/30">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/50">
                    <flux:icon name="check-circle" class="h-5 w-5 text-green-600 dark:text-green-400" />
                </div>

                <div class="min-w-0">
                    <div class="text-2xl font-bold tabular-nums text-green-700 dark:text-green-400">
                        {{ $syncedModules->count() }}
                    </div>
                    <div class="text-sm font-medium text-green-700 dark:text-green-400">
                        Fully Synced Modules
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- New Detected Modules --}}
    <section class="space-y-4">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <flux:heading size="lg" class="font-bold">
                    New Detected Modules
                </flux:heading>

                <flux:text class="text-sm text-zinc-500">
                    Newly discovered methods waiting to be synchronized.
                </flux:text>
            </div>

            <flux:badge color="blue" variant="subtle">
                {{ $pendingModules->count() }} Modules
            </flux:badge>
        </div>

        @if ($pendingModules->isNotEmpty())

            <div class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                @foreach ($pendingModules as $module)
                    <flux:card class="flex min-w-0 flex-col gap-4 p-4 sm:p-5">

                        <div class="flex min-w-0 flex-col gap-2">
                            <div class="flex min-w-0 items-center gap-2">
                                <flux:icon name="folder-open" class="h-5 w-5 shrink-0 text-blue-500" />

                                <flux:heading size="md" class="min-w-0 break-words font-bold">
                                    {{ $module }}
                                </flux:heading>
                            </div>

                            @include('livewire.admin.partials.permissions.sync-status', [
                                'module' => $module,
                            ])
                        </div>

                        <div class="min-w-0 border-t border-zinc-200 pt-3 dark:border-zinc-700">
                            @include('livewire.admin.partials.permissions.badges', ['module' => $module])
                        </div>

                    </flux:card>
                @endforeach

            </div>
        @else
            <flux:callout variant="success" icon="check-circle">
                <flux:callout.heading>
                    All Modules Are Synced
                </flux:callout.heading>

                <flux:callout.text>
                    No new permission methods have been detected.
                </flux:callout.text>
            </flux:callout>

        @endif

    </section>

    {{-- Fully Synced Modules --}}
    <section class="space-y-4">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <flux:heading size="lg" class="font-bold">
                    Fully Synced Modules
                </flux:heading>

                <flux:text class="text-sm text-zinc-500">
                    All discovered methods are already registered.
                </flux:text>
            </div>

            <flux:badge color="green" variant="subtle">
                {{ $syncedModules->count() }} Modules
            </flux:badge>
        </div>

        @if ($syncedModules->isNotEmpty())

            <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                @foreach ($syncedModules as $module)
                    <flux:card class="flex min-w-0 items-center justify-between gap-3 p-3 sm:p-4">

                        <div class="flex min-w-0 items-center gap-2">
                            <flux:icon name="folder" class="h-5 w-5 shrink-0 text-zinc-400" />

                            <span class="min-w-0 break-words text-sm font-semibold text-zinc-700 dark:text-zinc-200">
                                {{ $module }}
                            </span>
                        </div>

                        <flux:icon name="check-circle" class="h-5 w-5 shrink-0 text-green-500" />

                    </flux:card>
                @endforeach

            </div>
        @else
            <flux:text class="text-sm text-zinc-500">
                No fully synchronized modules yet.
            </flux:text>

        @endif

    </section>

</div>
