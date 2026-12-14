<?php

namespace App\Livewire\Admin\CMS\FaqCategories;

use App\Models\FaqCategory;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('FAQ Categories')]
class FaqCategoryList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'FAQ Categories';

    public string $module = 'FAQ Categories';

    public string $route = 'faqcategories';

    public string $permissionPrefix = 'faq_categories';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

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
        $this->authorizeAction('delete');

        if (! $this->deletingId) {
            return;
        }

        FaqCategory::query()->findOrFail($this->deletingId)->delete();
        Cache::forget('admin_dashboard_data');
        Flux::toast(variant: 'success', heading: 'Success!', text: __('FAQ Category deleted successfully.'));
        Flux::modal('confirm-delete')->close();

        $this->deletingId = null;
    }

    public function render()
    {
        $this->authorizeAction('index');

        $term = mb_substr(trim($this->search), 0, 100);
        $like = '%'.addcslashes(mb_strtolower($term), '%_\\').'%';

        $row = FaqCategory::query()
            ->with('translate')
            ->withCount('faqs')
            ->when($term !== '', function ($query) use ($like) {
                $query->whereHas('translate', function ($translationQuery) use ($like) {
                    $translationQuery->whereRaw('LOWER(title) LIKE ?', [$like]);
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.cms.faq-categories.index', compact('row'));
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
}
