<?php

namespace App\Livewire\Admin\CMS\ClientCategories;

use App\Http\Requests\Admin\CMS\ClientCategoryRequest;
use App\Models\ClientCategory;
use App\Services\TranslationService;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin.app')]
class ClientCategoryForm extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['create', 'edit'];

    public ClientCategory $clientcategory;

    public string $module = 'Client Categories';

    public string $route = 'clientcategories';

    public string $permissionPrefix = 'clientcategories';

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    public ?int $is_active = 0;

    public array $translations = [];

    protected $translationService = [];

    protected function rules()
    {
        return (new ClientCategoryRequest)->rules($this->Id, 'client_category_translations', 'client_category_id');
    }

    protected function messages()
    {
        return (new ClientCategoryRequest)->messages();
    }

    // //////////////////

    public function save(TranslationService $translationService)
    {
        $data = $this->validate();
        if ($this->Id) {
            $clientCategory = ClientCategory::where('id', $this->Id)->firstOrFail();
            $clientCategory->update([]);
            $translationService->saveTrans($clientCategory, $data['translations']);

        } else {
            $clientCategory = ClientCategory::create([]);
            $translationService->saveTrans($clientCategory, $data['translations']);
        }

        Flux::toast(variant: 'success', heading: 'Success!', text: $this->Id ? ucfirst(Str::singular($this->module)).' updated successfully' : ucfirst(Str::singular($this->module)).' created successfully');
        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);

    }

    public function mount(TranslationService $translationService, ?ClientCategory $clientcategory = null): void
    {

        $this->authorizeAction($clientcategory ? 'edit' : 'create');

        $this->pagetitle = $this->module;
        $this->module = $this->module;

        if ($clientcategory?->exists) {

            $this->clientcategory = $clientcategory;
            $this->Id = $clientcategory->id;
            $this->is_active = $clientcategory->is_active;

            $this->pagetitle = "{$this->module} | Edit {$clientcategory->translate->title}";
            $this->translations = $translationService->mountTrans($clientcategory);

        } else {
            $this->clientcategory = new ClientCategory;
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
        $this->authorizeAction('delete');
        if (! $this->deletingId) {
            return;
        }

        $clientCategory = ClientCategory::find($this->deletingId);

        if (! $clientCategory) {
            $this->deletingId = null;

            return;
        }

        $clientCategory->delete();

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
        return view('livewire.admin.cms.client-categories.form');
    }
}
