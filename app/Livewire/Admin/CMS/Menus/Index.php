<?php

namespace App\Livewire\Admin\CMS\Menus;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Services\MenuService;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

#[Layout('layouts.admin.app')]
#[Title('Menu Index')]
class Index extends Component
{
    public $menus;

    public $selectedMenuId;

    public $name = [];

    public string $location = 'header';

    public $selectedPages = [];

    public $availablePages = [];

    public $title = [];

    public $url = [];

    public array $pendingMenuAdditionNotifications = [];

    public bool $menuStructureUpdating = false;

    public $editingMenuId = null;

    /*
    |--------------------------------------------------------------------------
    | CREATE MENU FORM
    |--------------------------------------------------------------------------
    */

    public bool $showMenuForm = false;

    /*
    |--------------------------------------------------------------------------
    | CREATE MENU
    |--------------------------------------------------------------------------
    */

    public function openCreateMenu(): void
    {
        $this->editingMenuId = null;

        $this->initializeMenuName();

        $this->location = 'header';

        $this->showMenuForm = true;

        $this->resetValidation();
    }

    public function closeMenuForm(): void
    {
        $this->showMenuForm = false;

        $this->editingMenuId = null;

        $this->initializeMenuName();

        $this->location = 'header';

        $this->resetValidation();
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT MENU
    |--------------------------------------------------------------------------
    */

    public function editMenu(int $menuId): void
    {
        $menu = Menu::findOrFail($menuId);

        $this->editingMenuId = $menu->id;

        $this->selectedMenuId = $menu->id;

        $this->showMenuForm = true;

        $this->name = is_array($menu->name) ? $menu->name : [];

        foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
            $this->name[$langCode] = $menu->name[$langCode] ?? '';
        }

        $this->location = $menu->location ?? 'header';

        $this->resetValidation();
    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL EDIT
    |--------------------------------------------------------------------------
    */

    public function cancelEdit(): void
    {
        $this->editingMenuId = null;

        $this->showMenuForm = false;

        $this->initializeMenuName();

        $this->location = 'header';

        $this->resetValidation();
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE MENU
    |--------------------------------------------------------------------------
    */

    public function updateMenu(): void
    {
        $rules = [
            'location' => ['required', 'string', 'in:'.implode(',', array_keys(config('project.admin.menu_locations', [])))],
        ];

        foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
            $rules["name.{$langCode}"] = ['required', 'string', 'max:191'];
        }

        $this->validate($rules);

        $menu = Menu::findOrFail($this->editingMenuId);

        $menu->update([
            'name' => $this->name,
            'location' => $this->location,
        ]);

        MenuService::forget($this->editingMenuId);

        $this->cancelEdit();

        $this->loadMenus();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Menu updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | SELECTED MENU CHANGED
    |--------------------------------------------------------------------------
    */

    public function updatedSelectedMenuId($value)
    {
        $this->cancelEdit();
    }

    /*
    |--------------------------------------------------------------------------
    | MOUNT
    |--------------------------------------------------------------------------
    */

    public function mount()
    {
        $this->initializeMenuName();

        $this->loadMenus();

        $this->loadAvailablePages();
    }

    /*
    |--------------------------------------------------------------------------
    | AVAILABLE PAGES
    |--------------------------------------------------------------------------
    */

    #[On('refresh-index-sidebar')]
    public function loadAvailablePages()
    {
        if (! $this->selectedMenuId) {
            $this->availablePages = collect();

            return;
        }

        $this->availablePages = Page::with('translate')->get();
    }

    #[On('menu-structure-rendered')]
    public function notifyMenuAdditionComplete(string $operationId): void
    {
        $message = $this->pendingMenuAdditionNotifications[$operationId] ?? null;

        if (! $message) {
            return;
        }

        unset($this->pendingMenuAdditionNotifications[$operationId]);
        $this->menuStructureUpdating = $this->pendingMenuAdditionNotifications !== [];

        Flux::toast(variant: 'success', heading: 'Success!', text: $message);
    }

    #[On('menu-structure-refresh-failed')]
    public function notifyMenuAdditionRefreshFailed(string $operationId): void
    {
        if (! isset($this->pendingMenuAdditionNotifications[$operationId])) {
            return;
        }

        unset($this->pendingMenuAdditionNotifications[$operationId]);
        $this->menuStructureUpdating = $this->pendingMenuAdditionNotifications !== [];

        Flux::toast(
            variant: 'danger',
            heading: 'Menu item added',
            text: 'The menu structure could not refresh. Please select the menu again.',
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD MENUS
    |--------------------------------------------------------------------------
    */

    public function loadMenus()
    {
        $this->menus = Menu::orderBy('name')->get();

        if (! $this->selectedMenuId && $this->menus->count()) {
            $this->selectedMenuId = $this->menus->first()->id;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CUSTOM LINK RULES
    |--------------------------------------------------------------------------
    */

    protected function rules()
    {
        $rules = [];

        foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
            $rules["title.$langCode"] = 'required|string|max:255';
            $rules["url.$langCode"] = 'required|string|max:255';
        }

        return $rules;
    }

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE MENU NAME
    |--------------------------------------------------------------------------
    */

    private function initializeMenuName(): void
    {
        $this->name = [];

        foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
            $this->name[$langCode] = '';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MENU RULES
    |--------------------------------------------------------------------------
    */

    private function menuRules(): array
    {
        $rules = [
            'location' => ['required', 'string', 'in:'.implode(',', array_keys(config('project.admin.menu_locations', [])))],
        ];

        foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
            $rules["name.{$langCode}"] = ['required', 'string', 'max:191'];
        }

        return $rules;
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE MENU
    |--------------------------------------------------------------------------
    */

    public function createMenu(): void
    {
        $this->validate($this->menuRules());

        $menu = Menu::create([
            'name' => $this->name,
            'location' => $this->location,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reset Create Form
        |--------------------------------------------------------------------------
        */

        $this->initializeMenuName();

        $this->location = 'header';

        $this->showMenuForm = false;

        /*
        |--------------------------------------------------------------------------
        | Reload Menus
        |--------------------------------------------------------------------------
        */

        $this->loadMenus();

        /*
        |--------------------------------------------------------------------------
        | Select New Menu
        |--------------------------------------------------------------------------
        */

        $this->selectedMenuId = $menu->id;

        /*
        |--------------------------------------------------------------------------
        | Reload Available Pages
        |--------------------------------------------------------------------------
        */

        $this->loadAvailablePages();

        /*
        |--------------------------------------------------------------------------
        | Refresh Builder
        |--------------------------------------------------------------------------
        */

        $this->dispatch('refresh-builder', menuId: $menu->id);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Menu added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE MENU
    |--------------------------------------------------------------------------
    */

    public function deleteMenu($id): void
    {
        $menu = Menu::find($id);

        if (! $menu) {
            Flux::toast(variant: 'danger', heading: 'Error!', text: 'Menu not found.');

            return;
        }

        $menu->delete();

        $this->loadMenus();

        $this->selectedMenuId = $this->menus->first()->id ?? null;

        $this->loadAvailablePages();

        $this->dispatch('refresh-builder', menuId: $this->selectedMenuId);
        Flux::modal('delete-menu')->close();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Menu deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADD SELECTED PAGES
    |--------------------------------------------------------------------------
    */

    public function addSelectedPagesToMenu(): void
    {
        if (! $this->selectedMenuId) {
            Flux::toast(variant: 'danger', heading: 'Error!', text: 'Select a menu first');

            return;
        }

        $this->validate(
            [
                'selectedPages' => 'required|array|min:1',
            ],
            [
                'selectedPages.required' => 'Please select at least one page.',
            ],
        );

        $newItems = collect();

        $maxOrder = MenuItem::where('menu_id', $this->selectedMenuId)->whereNull('parent_id')->max('order');

        $order = ($maxOrder ?? 0) + 1;

        foreach ($this->selectedPages as $pageId) {
            $item = MenuItem::create([
                'menu_id' => $this->selectedMenuId,
                'page_id' => $pageId,
                'parent_id' => null,
                'order' => $order++,
            ]);

            $item->load('page.translate');

            $newItems->push($item);
        }

        $this->selectedPages = [];

        $this->loadAvailablePages();

        $operationId = Str::uuid()->toString();
        $this->pendingMenuAdditionNotifications[$operationId] = $newItems->count().' page(s) added to menu.';
        $this->menuStructureUpdating = true;

        $this->dispatch('refresh-builder', menuId: $this->selectedMenuId, operationId: $operationId);

        MenuService::forget($this->selectedMenuId);
    }

    /*
    |--------------------------------------------------------------------------
    | ADD CUSTOM LINK
    |--------------------------------------------------------------------------
    */

    public function addItem(): void
    {
        if (! $this->selectedMenuId) {
            Flux::toast(variant: 'danger', heading: 'Error!', text: 'Select a menu first');

            return;
        }

        $this->validate();

        /*
        |--------------------------------------------------------------------------
        | Get Last Root Item Order
        |--------------------------------------------------------------------------
        */

        $maxOrder = MenuItem::where('menu_id', $this->selectedMenuId)->whereNull('parent_id')->max('order');

        /*
        |--------------------------------------------------------------------------
        | Create Custom Link
        |--------------------------------------------------------------------------
        */

        MenuItem::create([
            'menu_id' => $this->selectedMenuId,
            'title' => $this->title,
            'url' => $this->url,
            'parent_id' => null,
            'order' => ($maxOrder ?? 0) + 1,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reset Form
        |--------------------------------------------------------------------------
        */

        $this->title = [];

        $this->url = [];

        /*
        |--------------------------------------------------------------------------
        | Refresh Available Pages
        |--------------------------------------------------------------------------
        */

        $this->loadAvailablePages();

        /*
        |--------------------------------------------------------------------------
        | Refresh Builder
        |--------------------------------------------------------------------------
        */

        $operationId = Str::uuid()->toString();
        $this->pendingMenuAdditionNotifications[$operationId] = 'Custom link added successfully.';
        $this->menuStructureUpdating = true;

        $this->dispatch('refresh-builder', menuId: $this->selectedMenuId, operationId: $operationId);

    }

    /*
    |--------------------------------------------------------------------------
    | RENDER
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('livewire.admin.cms.menus.index');
    }
}
