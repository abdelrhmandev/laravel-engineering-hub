<?php

namespace App\Livewire\Admin\CMS\ActivityLogSettings;

use App\Models\ActivityLogSetting;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin.app')]
#[Title('Activity Log Settings')]
class Manager extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['index', 'edit'];

    public array $enabled = [];

    public function mount(): void
    {
        $this->authorizeAction('index');
        $models = ActivityLogSetting::registerDiscoveredModels();
        $this->loadSettings(array_keys($models));
    }

    public function save(): void
    {
        $this->authorizeAction('edit');
        $this->validate([
            'enabled' => ['required', 'array'],
            'enabled.*' => ['required', 'boolean'],
        ]);

        $settings = ActivityLogSetting::query()
            ->whereIn('id', array_keys($this->enabled))
            ->get()
            ->keyBy('id');

        if ($settings->count() !== count($this->enabled)) {
            throw ValidationException::withMessages([
                'enabled' => __('The selected activity log settings are invalid.'),
            ]);
        }

        foreach ($settings as $id => $setting) {
            $setting->update([
                'is_enabled' => $this->enabled[$id],
            ]);
        }

        $this->loadSettings(array_keys(ActivityLogSetting::discoverModels()));

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Activity log settings saved successfully.');
    }

    /**
     * @param  array<class-string<Model>>  $modelClasses
     */
    private function loadSettings(array $modelClasses): void
    {
        $this->enabled = ActivityLogSetting::query()
            ->whereIn('model_class', $modelClasses)
            ->orderBy('table_name')
            ->pluck('is_enabled', 'id')
            ->all();
    }

    public function render(): View
    {
        $discoveredModels = ActivityLogSetting::discoverModels();
        $settings = ActivityLogSetting::query()
            ->whereIn('model_class', array_keys($discoveredModels))
            ->get()
            ->keyBy('model_class');

        $modules = collect($discoveredModels)
            ->map(function (array $model, string $modelClass) use ($settings): array {
                return [
                    ...$model,
                    'model_class' => $modelClass,
                    'setting' => $settings->get($modelClass),
                ];
            })
            ->filter(fn (array $model): bool => $model['setting'] instanceof ActivityLogSetting)
            ->sortBy('table_name')
            ->values();

        return view('livewire.admin.cms.activity_log_settings.index', [
            'modules' => $modules,
        ]);
    }
}
