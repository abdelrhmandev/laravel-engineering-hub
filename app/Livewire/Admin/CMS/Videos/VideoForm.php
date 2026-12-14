<?php

namespace App\Livewire\Admin\CMS\Videos;

use App\Http\Requests\Admin\CMS\VideoRequest;
use App\Models\Video;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin.app')]
class VideoForm extends Component
{
    use AuthorizesActions;

    public array $permittedActions = ['create', 'edit', 'index', 'delete'];

    public Video $video;

    public string $module = 'Videos';

    public string $route = 'videos';

    public string $permissionPrefix = 'videos';

    public ?string $title = null;

    public ?string $iframe = null;

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    protected function rules()
    {
        return (new VideoRequest)->rules();
    }

    protected function messages()
    {
        return (new VideoRequest)->messages();
    }

    // //////////////////

    public function save(?Video $video = null): void
    {
        $data = $this->validate();

        if ($this->Id) {

            $video = Video::where('id', $this->Id)->firstOrFail();

            $video->update([
                'title' => $data['title'],
                'iframe' => $data['iframe'],
            ]);

        } else {

            $video = Video::create([
                'title' => $data['title'],
                'iframe' => $data['iframe'],
            ]);

        }

        Flux::toast(variant: 'success', heading: 'Success!', text: $this->Id ? ucfirst(Str::singular($this->module)).' updated successfully' : ucfirst(Str::singular($this->module)).' created successfully');
        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);
    }

    public function mount(?Video $video = null): void
    {

        $this->authorizeAction($video ? 'edit' : 'create');

        $this->pagetitle = $this->module;
        $this->module = $this->module;

        if ($video?->exists) {
            $this->video = $video;
            $this->Id = $video->id;

            $this->title = $video->title;
            $this->iframe = $video->iframe;

            $this->pagetitle = "{$this->module} | Edit {$video->title}";

        } else {
            $this->video = new Video;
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

        $video = Video::find($this->deletingId);

        if (! $video) {
            $this->deletingId = null;

            return;
        }

        $video->delete();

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
        return view('livewire.admin.cms.videos.form');
    }
}
