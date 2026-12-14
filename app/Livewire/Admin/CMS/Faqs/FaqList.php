<?php

namespace App\Livewire\Admin\CMS\Faqs;

use App\Models\Faq;
use App\Models\FaqCategory;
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
#[Title('Faqs')]
class FaqList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Faqs';

    public string $module = 'faqs';

    public string $route = 'faqs';

    public string $permissionPrefix = 'faqs';

    public string $statusFilter = 'all';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

    public $pages = null;

    public array $categories = [];

    public ?int $pageFilter = null;

    public ?int $categoryFilter = null;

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

    public function updatingCategoryFilter(): void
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
        $city = Faq::find($this->deletingId);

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

    public function forceDelete(int $id): void
    {
        $city = Faq::findOrFail($id);
        $this->deleteFile($city->image);
        $city->forceDelete();
        Flux::toast(variant: 'success', heading: 'Success!', text: ucfirst(Str::singular($this->module)).' permanently deleted');
    }

    public function render()
    {
        $this->authorizeAction('index');

        $this->pages = Page::with('translate')->get();
        $this->categories = FaqCategory::with('translate')->get()->all();

        $term = mb_substr(trim($this->search), 0, 100);
        $like = '%'.addcslashes(mb_strtolower($term), '%_\\').'%';

        $row = Faq::query()
            ->with('page.translate:page_id,title')
            ->with('translate')
            ->with('faqCategory.translate')
            ->when($term !== '', function ($q) use ($like) {
                $q->whereHas('translate', function ($q) use ($like) {
                    $q->where(function ($q) use ($like) {
                        $q->whereRaw('LOWER(question) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(answer) LIKE ?', [$like]);
                    });
                });
            })
            ->when($this->pageFilter !== null, fn ($q) => $q->where('page_id', (int) $this->pageFilter))
            ->when($this->categoryFilter !== null, fn ($q) => $q->where('faq_category_id', (int) $this->categoryFilter))
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(10);

        return view('livewire.admin.cms.faqs.index', compact('row'));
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
