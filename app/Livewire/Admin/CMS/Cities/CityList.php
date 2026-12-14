<?php

namespace App\Livewire\Admin\CMS\Cities;

use App\Models\City;
use App\Models\Country;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Cities')]
class CityList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Cities';

    public string $module = 'cities';

    public string $route = 'cities';

    public string $permissionPrefix = 'cities';

    public string $statusFilter = 'all';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

    public $countries = null;

    public ?int $countryFilter = null;

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }
    }

    public ?int $deletingId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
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

        $this->deletingId = null;
    }

    public function setFilter(string $filter): void
    {
        $this->statusFilter = $filter;
        $this->resetPage();
    }

    public function render()
    {
        $this->authorizeAction('index');

        $this->countries = Country::select('title_en', 'id')->get();

        $row = City::query()
            ->with('country:id,title_en', 'translate')
            ->when(
                $this->search,
                fn ($q) => $q->whereHas('translate', function ($q) {
                    $q->where('title', 'like', '%'.addcslashes(mb_strtolower(mb_substr(trim($this->search), 0, 100)), '%_\\').'%');
                }),
            )
            ->when($this->countryFilter !== null, fn ($q) => $q->where('country_id', (int) $this->countryFilter))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);

        return view('livewire.admin.cms.cities.index', compact('row'));
    }

    public function rendering($view, $data)
    {
        $view->layoutData([
            'title' => $this->pagetitle,
            'module' => $this->module,
            'route' => $this->route,
            'permissionPrefix' => $this->permissionPrefix,
        ]);
    }
}
