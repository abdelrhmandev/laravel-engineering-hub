<?php

namespace App\Livewire\Admin\CMS\ClientCategories;

use App\Models\ClientCategory;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Client Categories')]
class ClientCategoryList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Client Categories';

    public string $module = 'Client Categories';

    public string $route = 'clientcategories';

    public string $permissionPrefix = 'clientcategories';

    public string $statusFilter = 'all';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

    public string $activeFilter = '';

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

        $clientCategory = ClientCategory::find($this->deletingId);

        if (! $clientCategory) {
            $this->deletingId = null;

            return;
        }
        $clientCategory->delete();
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

        $row = ClientCategory::query()
            ->with('translate')
            ->withCount('clients')
            ->when(
                $this->search,
                fn ($q) => $q->whereHas('translate', function ($q) {
                    $q->where('title', 'like', '%'.addcslashes(mb_strtolower(mb_substr(trim($this->search), 0, 100)), '%_\\').'%');
                }),
            )
            ->when($this->activeFilter !== '', fn ($q) => $q->where('is_active', (int) $this->activeFilter))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);

        return view('livewire.admin.cms.client-categories.index', compact('row'));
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
