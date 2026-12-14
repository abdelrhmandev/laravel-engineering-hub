<?php

namespace App\Livewire\Admin\CMS\Clients;

use App\Models\Client;
use App\Models\ClientCategory;
use App\Models\Page;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Clients')]
class ClientList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Clients';

    public string $module = 'clients';

    public string $route = 'clients';

    public string $permissionPrefix = 'clients';

    public string $statusFilter = 'all';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

    public ?int $categoryFilter = null;

    public ?int $pageFilter = null;

    public $categories = null;

    public $pages = null;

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
        $client = Client::find($this->deletingId);

        $this->deleteFile($client->image);

        if (! $client) {
            $this->deletingId = null;

            return;
        }
        $client->delete();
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

        $this->categories = ClientCategory::with('translate')->get();
        $this->pages = Page::with('translate')->get();

        $row = Client::query()
            ->with('category.translate')
            ->with('page.translate')

            ->when(
                $this->search,
                fn ($q) => $q->where(function ($q) {
                    $q->where('title', 'like', '%'.addcslashes(mb_strtolower(mb_substr(trim($this->search), 0, 100)), '%_\\').'%');
                }),
            )

            ->when($this->categoryFilter !== null, fn ($q) => $q->where('client_category_id', (int) $this->categoryFilter))
            ->when($this->pageFilter !== null, fn ($q) => $q->where('page_id', (int) $this->pageFilter))

            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);

        return view('livewire.admin.cms.clients.index', compact('row'));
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
