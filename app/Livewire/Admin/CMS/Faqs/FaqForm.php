<?php

namespace App\Livewire\Admin\CMS\Faqs;

use App\Http\Requests\Admin\CMS\FaqRequest;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Page;
use App\Services\TranslationService;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin.app')]
class FaqForm extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['create', 'edit'];

    public Faq $faq;

    public string $module = 'Faqs';

    public string $route = 'faqs';

    public string $permissionPrefix = 'faqs';

    public ?string $faqtitle = null;

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    public ?int $page_id = null;

    public ?int $faq_category_id = null;

    public $pages = null;

    public array $categories = [];

    public array $translations = [];

    protected $translationService = [];

    protected function rules()
    {
        return (new FaqRequest)->rules($this->Id, 'faq_translations', 'faq_id');
    }

    protected function messages()
    {
        return (new FaqRequest)->messages();
    }

    // //////////////////

    public function save(TranslationService $translationService)
    {
        $this->authorizeAction($this->Id ? 'edit' : 'create');
        $data = $this->validate();
        if ($this->Id) {
            $faq = Faq::where('id', $this->Id)->firstOrFail();
            $faq->update([
                'page_id' => $data['page_id'],
                'faq_category_id' => $data['faq_category_id'],
            ]);
            $translationService->saveTrans($faq, $data['translations']);

        } else {
            $faq = Faq::create([
                'page_id' => $data['page_id'],
                'faq_category_id' => $data['faq_category_id'],
            ]);
            $translationService->saveTrans($faq, $data['translations']);
        }

        Flux::toast(variant: 'success', heading: 'Success!', text: $this->Id ? ucfirst(Str::singular($this->module)).' updated successfully' : ucfirst(Str::singular($this->module)).' created successfully');
        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);

    }

    public function mount(TranslationService $translationService, ?Faq $faq = null): void
    {
        $this->authorizeAction($faq?->exists ? 'edit' : 'create');

        $this->pagetitle = $this->module;
        $this->module = $this->module;

        $this->pages = Page::with('translate')
            ->get()
            ->mapWithKeys(function ($page) {
                return [
                    $page->id => optional($page->translate)->title,
                ];
            })
            ->toArray();

        $this->categories = FaqCategory::with('translate')
            ->get()
            ->mapWithKeys(function (FaqCategory $category) {
                return [
                    $category->id => optional($category->translate)->title,
                ];
            })
            ->toArray();

        if ($faq?->exists) {
            $this->faq = $faq;
            $this->Id = $faq->id;
            $this->page_id = $faq->page_id;
            $this->faq_category_id = $faq->faq_category_id;
            $this->pagetitle = "{$this->module} | Edit {$faq->translate?->question}";
            $this->translations = $translationService->mountTrans($faq);

        } else {
            $this->faq = new Faq;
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

        $faq = Faq::find($this->deletingId);

        if (! $faq) {
            $this->deletingId = null;

            return;
        }

        $faq->delete();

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
        return view('livewire.admin.cms.faqs.form');
    }
}
