<?php

namespace App\Livewire\Admin\CMS\Cities;

use App\Http\Requests\Admin\CMS\CityRequest;
use App\Models\City;
use App\Models\Country;
use App\Services\TranslationService;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin.app')]
class CityForm extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['create', 'edit'];

    public City $city;

    public string $module = 'Cities';

    public string $route = 'cities';

    public string $permissionPrefix = 'cities';

    public ?string $citytitle = null;

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    public $countries = null;

    public $country_id;

    public array $translations = [];

    protected $translationService = [];

    protected function rules()
    {
        return (new CityRequest)->rules($this->Id, 'city_translations', 'city_id');
    }

    protected function messages()
    {
        return (new CityRequest)->messages();
    }

    // //////////////////

    public function save(TranslationService $translationService)
    {
        $data = $this->validate();
        if ($this->Id) {
            $city = City::where('id', $this->Id)->firstOrFail();
            $city->update([
                'country_id' => $data['country_id'],
            ]);
            $translationService->saveTrans($city, $data['translations']);

        } else {
            $city = City::create([
                'country_id' => $data['country_id'],
            ]);
            $translationService->saveTrans($city, $data['translations']);
        }

        Flux::toast(variant: 'success', heading: 'Success!', text: $this->Id ? ucfirst(Str::singular($this->module)).' updated successfully' : ucfirst(Str::singular($this->module)).' created successfully');
        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);

    }

    public function mount(TranslationService $translationService, ?City $city = null): void
    {

        $this->authorizeAction($city ? 'edit' : 'create');

        $this->pagetitle = $this->module;
        $this->module = $this->module;

        $this->countries = Country::pluck('title_en', 'id')->toArray();

        if ($city?->exists) {
            $this->city = $city;
            $this->Id = $city->id;
            $this->country_id = $city->country_id;
            $this->pagetitle = "{$this->module} | Edit {$city->translate->title}";
            $this->translations = $translationService->mountTrans($city);

        } else {
            $this->city = new City;
            $this->pagetitle .= ' | Add';
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        Flux::modal('confirm-delete')->show();
    }

    public function delete(): void
    {
        if (! $this->deletingId) {
            return;
        }
        $this->authorizeAction('delete');

        $city = City::find($this->deletingId);

        if (! $city) {
            $this->deletingId = null;

            return;
        }

        $city->delete();

        Cache::forget('admin_dashboard_data');

        Flux::toast(variant: 'success', heading: 'Success!', text: ucfirst(Str::singular($this->module)).' deleted successfully.');
        Flux::modal('confirm-delete')->close();
        $this->redirect(route('admin.'.$this->route.'.index'), navigate: true);

        $this->deletingId = null;
    }

    public function rendering($view, $data): void
    {
        $view->layoutData([
            'title' => $this->pagetitle,
            'module' => $this->module,
            'route' => $this->route,
            'permissionPrefix' => $this->permissionPrefix,
        ]);
    }

    public function render()
    {
        return view('livewire.admin.cms.cities.form');
    }
}
