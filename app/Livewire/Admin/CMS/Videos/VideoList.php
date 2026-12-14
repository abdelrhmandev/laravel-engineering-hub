<?php

namespace App\Livewire\Admin\CMS\Videos;

use App\Models\Video;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Videos')]
class VideoList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Videos';

    public string $module = 'video';

    public string $route = 'videos';

    public string $permissionPrefix = 'videos';

    public string $statusFilter = 'all';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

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
        $video = Video::find($this->deletingId);

        if (! $video) {
            $this->deletingId = null;

            return;
        }
        $video->delete();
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

        $row = Video::query()
            ->when(
                $this->search,
                fn ($q) => $q->where(function ($q) {
                    $q->where('title', 'like', '%'.addcslashes(mb_strtolower(mb_substr(trim($this->search), 0, 100)), '%_\\').'%');
                }),
            )

            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);

        return view('livewire.admin.cms.videos.index', compact('row'));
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
