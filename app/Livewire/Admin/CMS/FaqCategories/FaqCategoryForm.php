<?php

namespace App\Livewire\Admin\CMS\FaqCategories;

use App\Http\Requests\Admin\CMS\FaqCategoryRequest;
use App\Models\FaqCategory;
use App\Services\TranslationService;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin.app')]
class FaqCategoryForm extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['create', 'edit'];

    public ?FaqCategory $faqcategory = null;

    public string $module = 'FAQ Categories';

    public string $route = 'faqcategories';

    public string $permissionPrefix = 'faq_categories';

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    public array $translations = [];

    protected function rules(): array
    {
        return (new FaqCategoryRequest)->rules();
    }

    protected function messages(): array
    {
        return (new FaqCategoryRequest)->messages();
    }

    public function save(): void
    {
        $this->authorizeAction($this->Id ? 'edit' : 'create');
        $data = $this->validate();

        $faqCategory = $this->Id
            ? FaqCategory::query()->findOrFail($this->Id)
            : FaqCategory::query()->create([]);

        foreach ($data['translations'] as $locale => $translation) {
            $faqCategory->translations()->updateOrCreate(
                ['locale' => $locale],
                ['title' => $translation['title']],
            );
        }

        $faqCategory->touch();
        Cache::forget('admin_dashboard_data');

        Flux::toast(
            variant: 'success',
            heading: 'Success!',
            text: $this->Id
                ? __('FAQ Category updated successfully.')
                : __('FAQ Category created successfully.'),
        );

        $this->redirect(
            $this->Id
                ? route('admin.'.$this->route.'.edit', $faqCategory)
                : route('admin.'.$this->route.'.index'),
            navigate: true,
        );
    }

    public function mount(TranslationService $translationService, ?FaqCategory $faqcategory = null): void
    {
        $this->authorizeAction($faqcategory?->exists ? 'edit' : 'create');
        $this->pagetitle = $this->module;

        if ($faqcategory?->exists) {
            $this->faqcategory = $faqcategory;
            $this->Id = $faqcategory->id;
            $this->pagetitle = __(':module | Edit :title', [
                'module' => $this->module,
                'title' => $faqcategory->translate?->title ?? '',
            ]);
            $this->translations = $translationService->mountTrans($faqcategory, ['title']);

            return;
        }

        $this->faqcategory = new FaqCategory;
        $this->pagetitle .= ' | Add';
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

        FaqCategory::query()->findOrFail($this->deletingId)->delete();
        Cache::forget('admin_dashboard_data');

        Flux::toast(variant: 'success', heading: 'Success!', text: __('FAQ Category deleted successfully.'));
        Flux::modal('confirm-delete')->close();
        $this->redirect(route('admin.'.$this->route.'.index'), navigate: true);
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
        return view('livewire.admin.cms.faq-categories.form');
    }
}
