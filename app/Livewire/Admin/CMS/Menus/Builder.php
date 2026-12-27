<?php

namespace App\Livewire\Admin\CMS\Menus;

use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Services\MenuService;
use Flux\Flux;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

#[Layout('layouts.admin.app')]
#[Title('Menu Builder')]
class Builder extends Component
{
    public $menuId;

    public $items;

    public $menu;

    public ?int $deletingMenuItemId = null;

    public $title = [];

    public $url = [];

    public array $permittedActions = ['edit', 'delete'];

    public int $treeVersion = 0;

    public function mount($menuId): void
    {
        $this->menuId = $menuId;
        $this->loadMenu();
        $this->refreshInputsFromDb();
    }

    #[On('refresh-builder')]
    public function updateMenuId($menuId, ?string $operationId = null): void
    {
        $this->menuId = $menuId;

        $this->loadMenu();
        $this->refreshInputsFromDb();

        $this->treeVersion++;

        $html = MenuHelper::buildNestedHtml($this->items);

        $this->dispatch('menu-tree-refresh', html: $html, operationId: $operationId);
    }

    protected function loadMenu(): void
    {
        if (! $this->menuId) {
            $this->menu = null;
            $this->items = collect();

            return;
        }

        $this->menu = Menu::find($this->menuId);

        $this->items = $this->menu
            ? $this->menu->allItems()
                ->with(['page.translate', 'page.translations'])
                ->orderBy('order')
                ->get()
            : collect();
    }

    protected function refreshInputsFromDb(): void
    {
        if (! $this->menuId) {
            return;
        }

        $this->title = [];
        $this->url = [];

        foreach ($this->items as $item) {
            foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
                $this->title[$item->id][$langCode] = $item->title[$langCode] ?? '';

                $this->url[$item->id][$langCode] = $item->url[$langCode] ?? '';
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Update Menu Item
    |--------------------------------------------------------------------------
    */

    public function updateItem(int $id): void
    {
        $item = MenuItem::where('menu_id', $this->menuId)->findOrFail($id);

        $rules = [];
        $attributes = [];

        foreach (LaravelLocalization::getSupportedLocales() as $langCode => $langName) {
            $rules["title.$id.$langCode"] = 'required|string|max:255';
            $attributes["title.$id.$langCode"] = 'Link Text ('.strtoupper($langCode).')';

            if (! $item->page_id) {
                $rules["url.$id.$langCode"] = 'required|string|max:255';
                $attributes["url.$id.$langCode"] = 'Link URL ('.strtoupper($langCode).')';
            }
        }

        $validator = Validator::make(
            [
                'title' => $this->title[$id] ?? [],
                'url' => $this->url[$id] ?? [],
            ],
            collect($rules)->mapWithKeys(function ($rule, $key) use ($id) {
                return [str_replace(".$id.", '.', $key) => $rule];
            })->toArray(),
            [],
            collect($attributes)->mapWithKeys(function ($label, $key) use ($id) {
                return [str_replace(".$id.", '.', $key) => $label];
            })->toArray()
        );

        if ($validator->fails()) {
            $this->dispatch(
                'menu-item-validation-failed',
                id: $id,
                errors: $validator->errors()->messages()
            );

            return;
        }

        $data = [
            'title' => $this->title[$id],
        ];

        if (! $item->page_id) {
            $data['url'] = $this->url[$id] ?? [];
        }

        $item->update($data);

        $this->loadMenu();
        $this->refreshInputsFromDb();

        $currentLang = app()->getLocale();

        $displayTitle =
            $this->title[$id][$currentLang]
            ?? $this->title[$id][array_key_first($this->title[$id])]
            ?? 'Untitled';

        $this->dispatch('menu-item-updated', id: $id, title: $displayTitle);

        Flux::toast(
            variant: 'success',
            heading: 'Success!',
            text: 'Item updated successfully.'
        );
    }

    #[On('reorder')]
    public function handleReorder(array $structure): void
    {
        if (! $this->menuId) {
            return;
        }

        $this->updateStructure($structure);

        // Reload from DB AFTER reorder
        $this->loadMenu();
        $this->refreshInputsFromDb();

        // Build the complete tree from the fresh DB state
        $html = MenuHelper::buildNestedHtml($this->items);

        // Tell JS to replace the tree
        $this->dispatch('menu-reordered', html: $html);
        MenuService::forget($this->menuId);
        Flux::toast(variant: 'success', heading: 'Success!', text: 'Menu updated successfully.');
    }

    protected function updateStructure(array $items, ?int $parentId = null): void
    {
        foreach ($items as $index => $item) {
            if (! isset($item['id']) || ! is_numeric($item['id'])) {
                continue;
            }

            $menuItem = MenuItem::query()->where('menu_id', $this->menuId)->whereKey((int) $item['id'])->first();

            if (! $menuItem) {
                continue;
            }

            $menuItem->update([
                'parent_id' => $parentId,
                'order' => $index + 1,
            ]);

            if (isset($item['children']) && is_array($item['children']) && count($item['children'])) {
                $this->updateStructure($item['children'], $menuItem->id);
            }
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingMenuItemId = $id;
        Flux::modal('confirm-delete-menu-item-'.$id)->show();
    }

    public function deleteItem(?int $itemId = null): void
    {
        $itemId ??= $this->deletingMenuItemId;

        if (! $itemId) {
            return;
        }

        $this->deletingMenuItemId = $itemId;

        $item = MenuItem::where('menu_id', $this->menuId)->find($itemId);

        if (! $item) {
            $this->deletingMenuItemId = null;

            return;
        }

        $item->delete();

        // Reload menu from DB

        MenuService::forget($itemId);
        $this->loadMenu();
        $this->refreshInputsFromDb();

        // Build the complete updated tree
        $html = '';

        if ($this->items && $this->items->count()) {
            $html = MenuHelper::buildNestedHtml($this->items);
        }

        // Close delete modal
        Flux::modal('confirm-delete-menu-item-'.$itemId)->close();

        // Reset state
        $this->deletingMenuItemId = null;

        // Refresh pages list in parent
        $this->dispatch('refresh-index-sidebar');

        // Send updated tree to browser
        $this->dispatch('menu-builder-deleted', html: $html);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Item deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.cms.menus.builder');
    }
}
