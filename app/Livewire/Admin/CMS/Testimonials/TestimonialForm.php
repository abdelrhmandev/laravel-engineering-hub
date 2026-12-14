<?php

namespace App\Livewire\Admin\CMS\Testimonials;

use App\Http\Requests\Admin\CMS\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\TranslationService;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin.app')]
class TestimonialForm extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['create', 'edit'];

    public Testimonial $testimonial;

    public string $module = 'Testimonials';

    public string $route = 'testimonials';

    public string $permissionPrefix = 'testimonials';

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    public ?int $is_active = 0;

    public ?int $testimonial_title_id = 0;

    public array $translations = [];

    protected $translationService = [];

    protected function rules()
    {
        return (new TestimonialRequest)->rules($this->Id, 'testimonial_translations', 'testimonial_id');
    }

    protected function messages()
    {
        return (new TestimonialRequest)->messages();
    }

    // //////////////////

    public function save(TranslationService $translationService)
    {

        $data = $this->validate();

        if ($this->Id) {

            $testimonial = Testimonial::where('id', $this->Id)->firstOrFail();
            $testimonial->update([]);
            $translationService->saveTrans($testimonial, $data['translations']);

        } else {

            $testimonial = Testimonial::create([]);
            $translationService->saveTrans($testimonial, $data['translations']);
        }

        Flux::toast(variant: 'success', heading: 'Success!', text: $this->Id ? ucfirst(Str::singular($this->module)).' updated successfully' : ucfirst(Str::singular($this->module)).' created successfully');
        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);

    }

    public function mount(TranslationService $translationService, ?Testimonial $testimonial = null): void
    {

        $this->authorizeAction($testimonial ? 'edit' : 'create');

        $this->pagetitle = $this->module;
        $this->module = $this->module;

        if ($testimonial?->exists) {
            $this->testimonial = $testimonial;
            $this->Id = $testimonial->id;
            $this->testimonial_title_id = $testimonial->testimonial_title_id;
            $this->pagetitle = "{$this->module} | Edit {$testimonial->translate->title}";
            $this->translations = $translationService->mountTrans($testimonial);
        } else {
            $this->testimonial = new Testimonial;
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

        $testimonial = Testimonial::find($this->deletingId);

        if (! $testimonial) {
            $this->deletingId = null;

            return;
        }

        $testimonial->delete();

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
        return view('livewire.admin.cms.testimonials.form');
    }
}
