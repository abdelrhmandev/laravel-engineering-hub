<?php

namespace App\Livewire\Admin\CMS\Users;

use App\Models\User;
use App\Services\Users\UserService;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Users')]
class UserList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Users';

    public string $module = 'users';

    public string $route = 'users';

    public string $permissionPrefix = 'users';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public string $activeFilter = '';

    public ?int $deletingId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        Flux::modal('confirm-delete')->show();
    }

    public function delete(UserService $service): void
    {
        if (! $this->deletingId) {
            return;
        }

        $this->authorizeAction('delete');

        try {
            $deleted = $service->delete($this->deletingId);
        } catch (ModelNotFoundException) {
            $this->deletingId = null;

            return;
        } catch (AuthorizationException $exception) {
            Flux::toast(
                variant: 'danger',
                heading: 'Error!',
                text: $exception->getMessage()
            );

            $this->deletingId = null;

            return;
        }

        if (! $deleted) {
            Flux::toast(
                variant: 'danger',
                heading: 'Error!',
                text: 'User could not be deleted.'
            );

            $this->deletingId = null;

            return;
        }

        Cache::forget('admin_dashboard_data');

        Flux::toast(
            variant: 'success',
            heading: 'Success!',
            text: ucfirst(Str::singular($this->module)).' deleted successfully.'
        );

        Flux::modal('confirm-delete')->close();

        $this->deletingId = null;
    }

    public function render()
    {

        $this->authorizeAction('index');
        $row = User::query()
            ->with('roles')
            ->when(
                $this->search,
                fn ($q) => $q->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%");
                }),
            )
            ->when($this->activeFilter !== '', fn ($q) => $q->where('is_active', (bool) $this->activeFilter))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);

        return view('livewire.admin.cms.users.index', compact('row'));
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
