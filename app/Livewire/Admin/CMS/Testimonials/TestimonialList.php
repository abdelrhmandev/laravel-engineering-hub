<?php

namespace App\Livewire\Admin\CMS\Testimonials;

use App\Models\Testimonial;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Testimonials')]
class TestimonialList extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Testimonials';

    public string $module = 'testimonials';

    public string $route = 'testimonials';

    public string $permissionPrefix = 'testimonials';

    public string $statusFilter = 'all';

    public string $sortBy = 'created_at';

    public string $sortDir = 'desc';

    public array $permittedActions = ['delete', 'index'];

    public string $search = '';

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
        $job = Testimonial::find($this->deletingId);

        if (! $job) {
            $this->deletingId = null;

            return;
        }
        $job->delete();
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
        $job = Testimonial::findOrFail($id);
        $job->forceDelete();
        Flux::toast(variant: 'success', heading: 'Success!', text: ucfirst(Str::singular($this->module)).' permanently deleted successfully');
    }

    public function reorder(array $order): void
    {
        foreach ($order as $index => $id) {
            Testimonial::whereKey($id)->update([
                'order' => $index + 1,
            ]);
        }
        Flux::toast(variant: 'success', heading: 'Success!', text: ' Order Updated successfully');
    }

    public function render()
    {
        $this->authorizeAction('index');

        $row = Testimonial::query()
            ->with('translate:testimonial_id,title,position,company')
            ->when(
                $this->search,
                fn ($q) => $q->whereHas('translate', function ($q) {
                    $q->where('title', 'like', '%'.addcslashes(mb_strtolower(mb_substr(trim($this->search), 0, 100)), '%_\\').'%');
                }),
            )
            ->orderBy('order', 'asc')
            ->paginate(10);

        return view('livewire.admin.cms.testimonials.index', compact('row'));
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
