<?php

namespace App\Livewire\Admin\CMS\Clients;

use App\Http\Requests\Admin\CMS\ClientRequest;
use App\Models\Client;
use App\Models\ClientCategory;
use App\Models\Page;
use App\Traits\AuthorizesActions;
use App\Traits\Upload;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

#[Layout('layouts.admin.app')]
class ClientForm extends Component
{
    use AuthorizesActions, Upload,WithFileUploads;

    public array $permittedActions = ['create', 'edit'];

    public Client $client;

    public string $module = 'Clients';

    public string $route = 'clients';

    public string $permissionPrefix = 'clients';

    public ?int $Id = null;

    public ?int $deletingId = null;

    public ?string $pagetitle = null;

    public $categories = null;

    public $title = '';

    public $pages = null;

    public string|\Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null $image = null;

    public ?string $existingImage = null;

    public ?int $is_active = 0;

    public ?int $client_category_id = 0;

    public ?int $page_id = 0;

    public array $translations = [];

    protected $translationService = [];

    protected function rules()
    {
        return (new ClientRequest)->rules($this->Id);
    }

    protected function messages()
    {
        return (new ClientRequest)->messages();
    }

    // //////////////////

    public function save()
    {

        $data = $this->validate();

        if ($this->Id) {
            $client = Client::where('id', $this->Id)->firstOrFail();
            $client->update([
                'title' => $data['title'],
                'image' => $this->upload($this->image, $uploadDir ?? 'clients', $this->existingImage) ?? null,
                'client_category_id' => $data['client_category_id'],
                'page_id' => $data['page_id'],
            ]);
        } else {

            $client = Client::create([
                'title' => $data['title'],
                'image' => $this->upload($this->image, $uploadDir ?? 'clients', $this->existingImage) ?? null,
                'client_category_id' => $data['client_category_id'],
                'page_id' => $data['page_id'],
            ]);
        }

        Flux::toast(variant: 'success', heading: 'Success!', text: $this->Id ? ucfirst(Str::singular($this->module)).' updated successfully' : ucfirst(Str::singular($this->module)).' created successfully');
        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);

    }

    public function mount(?Client $client = null): void
    {
        $this->authorizeAction($client ? 'edit' : 'create');
        $this->pagetitle = $this->module;
        $this->module = $this->module;

        $this->categories = ClientCategory::with('translate')
            ->get()
            ->mapWithKeys(function ($cat) {
                return [
                    $cat->id => optional($cat->translate)->title,
                ];
            })
            ->toArray();

        $this->pages = Page::with('translate')
            ->get()
            ->mapWithKeys(function ($page) {
                return [
                    $page->id => optional($page->translate)->title,
                ];
            })
            ->toArray();

        if ($client?->exists) {
            $this->client = $client;
            $this->title = $client->title;
            $this->Id = $client->id;
            $this->client_category_id = $client->client_category_id;
            $this->page_id = $client->page_id;

            $this->existingImage = $client->image;

            $this->pagetitle = "{$this->module} | Edit {$client->title}";

        } else {
            $this->client = new Client;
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

        $client = Client::find($this->deletingId);

        $this->deleteFile($client->image);

        if (! $client) {
            $this->deletingId = null;

            return;
        }

        $client->delete();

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
        return view('livewire.admin.cms.clients.form');
    }
}
