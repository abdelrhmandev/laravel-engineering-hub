<?php

namespace App\Livewire\Admin\CMS\Roles;

use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.admin.app')]
#[Title('Roles')]
class RoleManager extends Component
{
    public $permissions;

    public array $permittedActions = ['create', 'edit', 'delete', 'index'];

    public $name;

    public ?int $selectedRoleId = null;

    public $selectedPermissions = [];

    public ?int $roleIdBeingDeleted = null;

    public ?string $roleNameBeingDeleted = null;

    use AuthorizesActions;
    use WithPagination;

    public $moduleName = 'roles';

    private function getFinalPermissions(): array
    {
        $permissions = Permission::query()
            ->where('guard_name', 'admin')
            ->whereIn('name', $this->selectedPermissions)
            ->pluck('name');

        $indexPermissions = $permissions
            ->reject(fn (string $permission): bool => str_ends_with($permission, '.index'))
            ->map(fn (string $permission): string => Str::before($permission, '.').'.index');

        return Permission::query()
            ->where('guard_name', 'admin')
            ->whereIn('name', $permissions->merge($indexPermissions)->unique()->values())
            ->pluck('name')
            ->toArray();
    }

    private function validationRules(?int $ignoreRoleId = null): array
    {
        $uniqueRoleName = Rule::unique('roles', 'name')->where('guard_name', 'admin');

        if ($ignoreRoleId !== null) {
            $uniqueRoleName->ignore($ignoreRoleId);
        }

        return [
            'name' => ['required', 'min:3', $uniqueRoleName],
            'selectedPermissions' => ['required', 'array', 'min:1'],
            'selectedPermissions.*' => [
                'string',
                Rule::exists('permissions', 'name')->where('guard_name', 'admin'),
            ],
        ];
    }

    protected function rules(): array
    {
        return $this->validationRules($this->selectedRoleId);
    }

    /**
     * Custom Error Messages
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'The Role title required.',
            'name.unique' => 'This Role title already exists.',
            'selectedPermissions.required' => 'You must select at least one permission.',
            'selectedPermissions.min' => 'Please check at least one module action.',
        ];
    }

    public function index(): void
    {

        $this->authorizeAction('index');
        $this->loadData();
    }

    public function mount(): void
    {
        $this->index();
    }

    private function loadData(): void
    {
        $this->permissions = Permission::query()
            ->where('guard_name', 'admin')
            ->orderBy('name')
            ->get();
    }

    public function createRole(): void
    {
        $this->authorizeAction('create');
        $this->validate($this->validationRules());
        $role = Role::create([
            'name' => $this->name,
            'guard_name' => 'admin',
        ]);

        if (! empty($this->selectedPermissions)) {
            $role->syncPermissions($this->getFinalPermissions());
        }
        activity()->performedOn($role)
            ->causedBy(auth('admin')->user())
            ->event('created')
            ->withProperties(['permissions' => $this->getFinalPermissions()])
            ->log('Created role: '.$this->name);

        $this->resetForm();
        $this->loadData();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Role created and permissions synced successfully.');
    }

    public function editRole(int $id): void
    {
        $this->authorizeAction('edit');

        $role = Role::query()->where('guard_name', 'admin')->findOrFail($id);

        if ($role->name === 'super-admin') {
            Flux::toast(variant: 'danger', heading: 'Action Denied', text: 'The Super Admin role cannot be updated.');

            return;
        }

        $this->selectedRoleId = $role->id;
        $this->name = $role->name;

        $this->selectedPermissions = $role->permissions
            ->where('guard_name', 'admin')
            ->pluck('name')
            ->values()
            ->toArray();
    }

    public function selectModulePermissions(string $module): void
    {
        $modulePermissionNames = Permission::query()
            ->where('guard_name', 'admin')
            ->where('name', 'like', $module.'.%')
            ->pluck('name')
            ->toArray();

        $alreadySelected = array_intersect($modulePermissionNames, $this->selectedPermissions);

        if (count($alreadySelected) === count($modulePermissionNames)) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, $modulePermissionNames);
        } else {
            $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $modulePermissionNames));
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->authorizeAction('delete');

        $role = Role::query()->where('guard_name', 'admin')->findOrFail($id);

        if ($role->name === 'super-admin') {
            Flux::toast(variant: 'danger', heading: 'Action Denied', text: 'The Super Admin role cannot be deleted.');

            return;
        }

        $this->roleIdBeingDeleted = $role->id;
        $this->roleNameBeingDeleted = Str::title(str_replace('-', ' ', $role->name));

        Flux::modal('confirm-delete-role')->show();
    }

    public function deleteRoleConfirmed(int $id): void
    {
        $this->authorizeAction('delete');

        if ($this->roleIdBeingDeleted !== $id) {
            Flux::modal('confirm-delete-role')->close();
            $this->reset(['roleIdBeingDeleted', 'roleNameBeingDeleted']);

            return;
        }

        $role = Role::query()->where('guard_name', 'admin')->find($id);

        if (! $role) {
            Flux::modal('confirm-delete-role')->close();
            $this->reset(['roleIdBeingDeleted', 'roleNameBeingDeleted']);

            return;
        }

        if ($role->users()->count() > 0) {
            Flux::modal('confirm-delete-role')->close();
            $this->reset(['roleIdBeingDeleted', 'roleNameBeingDeleted']);
            Flux::toast(variant: 'danger', heading: 'Action Denied', text: 'Cannot delete '.$role->name.'. Users are still assigned.');

            return;
        }

        if ($role->name === 'super-admin') {
            Flux::modal('confirm-delete-role')->close();
            $this->reset(['roleIdBeingDeleted', 'roleNameBeingDeleted']);
            Flux::toast(variant: 'danger', heading: 'Action Denied', text: 'The Super Admin role cannot be deleted.');

            return;
        }

        $role->permissions()->detach();
        $role->delete();

        activity()->performedOn($role)
            ->causedBy(auth('admin')->user()) // Explicitly record the admin user
            ->event('deleted')
            ->withProperties($role->toArray())
            ->log('Deleted role: '.$role->toArray()['name']);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        if ($this->selectedRoleId == $id) {
            $this->reset(['selectedRoleId', 'name', 'selectedPermissions']);
        }

        Flux::modal('confirm-delete-role')->close();
        $this->reset(['roleIdBeingDeleted', 'roleNameBeingDeleted']);
        Flux::toast(variant: 'success', heading: 'Deleted!', text: 'Role deleted successfully.');

        $this->resetPage();
        $this->loadData();
    }

    public function updateRole(): void
    {
        $this->authorizeAction('edit');

        $this->validate($this->validationRules($this->selectedRoleId));

        $role = Role::query()->where('guard_name', 'admin')->findOrFail($this->selectedRoleId);

        if ($role->name === 'super-admin') {
            Flux::toast(variant: 'danger', heading: 'Action Denied', text: 'The Super Admin role cannot be updated.');

            return;
        }

        $role->update(['name' => $this->name]);

        // Sync using the helper to include hidden indexes
        $role->syncPermissions($this->getFinalPermissions());

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Role and permissions updated successfully.');

        activity()->performedOn($role)
            ->causedBy(auth('admin')->user())
            ->event('updated')
            ->withProperties([
                // 'old_permissions' => $oldPermissions,
                'new_permissions' => $this->getFinalPermissions(),
            ])
            ->log('Updated role: '.$role->name);

        // $this->resetForm();
        $this->loadData();
    }

    public function resetForm(): void
    {
        $this->reset(['name', 'selectedRoleId', 'selectedPermissions']);
        $this->resetErrorBag(); // Optional: clears validation messages
    }

    public function render()
    {
        return view('livewire.admin.cms.roles.role-manager', [
            'roles' => Role::query()->where('guard_name', 'admin')->orderBy('name')->paginate(5),
        ]);
    }
}
