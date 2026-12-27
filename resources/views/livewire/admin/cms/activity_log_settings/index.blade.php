<div class="space-y-6">
    <div class="min-w-0">
        <flux:heading size="xl">{{ __('Activity Log Settings') }}</flux:heading>
        <flux:subheading>{{ __('Choose which modules generate activity logs.') }}</flux:subheading>
    </div>

    @php
        $admin = auth('admin')->user();
    @endphp

    @if (!$admin || !$admin->can('activity_log_settings.edit'))
        @include('livewire.admin.partials.permissions.403_message')
    @else
        <form wire:submit="save" class="space-y-6">
            @php
                $orderedModules = collect();

                foreach ($modules->whereNull('translation_parent') as $module) {
                    $orderedModules->push($module);
                    $orderedModules = $orderedModules->concat(
                        $modules->where('translation_parent', $module['model_class']),
                    );
                }
            @endphp

            @if ($orderedModules->isEmpty())
                <flux:card>
                    <flux:text>{{ __('No activity log modules are registered.') }}</flux:text>
                </flux:card>
            @else
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($orderedModules as $module)
                        <flux:card
                            wire:key="activity-log-model-{{ $module['model_class'] }}"
                            class="h-full min-w-0 border border-zinc-200 bg-white transition-all duration-200 ease-in-out hover:border-primary-300 hover:shadow-sm has-[[data-checked]]:border-primary-400 has-[[data-checked]]:bg-primary-50 has-[[data-checked]]:shadow-sm dark:border-zinc-700 dark:bg-zinc-800 dark:hover:border-primary-600 dark:has-[[data-checked]]:border-primary-500 dark:has-[[data-checked]]:bg-primary-900/20"
                        >
                            <flux:field variant="inline" class="min-w-0 items-center gap-3">
                                <flux:checkbox
                                    wire:model="enabled.{{ $module['setting']->id }}"
                                    class="transition-colors duration-200"
                                />
                                <flux:label class="min-w-0 flex-1">
                                    <span class="block break-words text-sm font-normal">{{ class_basename($module['model_class']) }}</span>
                                </flux:label>
                            </flux:field>
                        </flux:card>
                    @endforeach
                </div>
            @endif

            @error('enabled')
                <flux:error name="enabled" />
            @enderror

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    @endif
</div>
