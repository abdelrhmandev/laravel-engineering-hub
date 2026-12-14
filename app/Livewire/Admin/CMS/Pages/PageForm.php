<?php

namespace App\Livewire\Admin\CMS\Pages;

use App\Http\Requests\Admin\CMS\PageRequest;
use App\Models\Block;
use App\Models\Page;
use App\Models\PageBlock;
use App\Services\TranslationService;
use App\Traits\AuthorizesActions;
use App\Traits\ManagesSeo;
use App\Traits\Upload;
use Flux\Flux;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin.app')]
class PageForm extends Component
{
    use AuthorizesActions, ManagesSeo, Upload , WithFileUploads;

    /*
    |--------------------------------------------------------------------------
    | Permissions / Module
    |--------------------------------------------------------------------------
    */

    public array $permittedActions = ['index', 'delete', 'create', 'edit'];

    public Page $page;

    public ?string $UploadDir = 'pages';

    public string $module = 'Pages';

    public string $route = 'pages';

    public string $permissionPrefix = 'pages';

    /*
    |--------------------------------------------------------------------------
    | Page
    |--------------------------------------------------------------------------
    */

    public ?string $pagetitle = null;

    public ?int $Id = null;

    public ?int $deletingId = null;

    public string|\Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null $image = null;

    public ?string $existingImage = null;

    public ?bool $is_active = true;

    public ?bool $show_in_home = false;

    public ?int $parent_id = null;

    public ?string $template = null;

    /*
    |--------------------------------------------------------------------------
    | Translations
    |--------------------------------------------------------------------------
    */

    public array $translations = [];

    protected $translationService = [];

    /*
    |--------------------------------------------------------------------------
    | Blocks
    |--------------------------------------------------------------------------
    |
    | selectedBlocks = blocks assigned to this page.
    |
    | blockOrder = current visual order of assigned blocks.
    |
    */

    public $blocks = [];

    public array $selectedBlocks = [];

    public array $blockOrder = [];

    public array $blockToAdd = [];

    /*
    |--------------------------------------------------------------------------
    | Parent Pages
    |--------------------------------------------------------------------------
    */

    public $pages = [];

    /*
    |--------------------------------------------------------------------------
    | SEO
    |--------------------------------------------------------------------------
    */

    public string|\Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null $ogImage = null;

    public string|\Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null $twitterImage = null;

    public ?string $existingOgImage = null;

    public ?string $existingTwitterImage = null;

    public ?string $canonicalUrl = null;

    public bool $noIndex = false;

    public bool $noFollow = false;

    public array $seoTranslations = [];

    /*
    |--------------------------------------------------------------------------
    | Blocks - Reorder
    |--------------------------------------------------------------------------
    */

    public function addBlock(): void
    {
        if (empty($this->blockToAdd)) {
            return;
        }

        $selectedIds = collect($this->selectedBlocks)
            ->map(fn ($id) => (int) $id);

        $newBlockIds = collect($this->blockToAdd)
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->reject(
                fn ($id) => $selectedIds->contains($id)
            )
            ->values();

        foreach ($newBlockIds as $blockId) {
            $this->selectedBlocks[] = $blockId;
            $this->blockOrder[] = $blockId;
        }

        $this->selectedBlocks = collect($this->selectedBlocks)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->toArray();

        $this->blockOrder = collect($this->blockOrder)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->toArray();

        $this->blockToAdd = [];
    }

    public function reorderBlock(int $blockId, int $position): void
    {
        $order = collect($this->blockOrder)->map(fn ($id) => (int) $id)->values();

        $currentIndex = $order->search($blockId);

        if ($currentIndex === false) {
            return;
        }

        /*
         * Remove the block from its current position.
         */
        $order->forget($currentIndex);

        $order = $order->values();

        /*
         * Keep position within valid range.
         */
        $position = max(0, min($position, $order->count()));

        /*
         * Insert block at the new position.
         */
        $order->splice($position, 0, [$blockId]);

        /*
         * Update current visual order.
         */
        $this->blockOrder = $order->values()->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | Blocks - Remove
    |--------------------------------------------------------------------------
    */

    public function removeBlock(int $blockId): void
    {
        /*
         * Remove from selected blocks.
         */
        $this->selectedBlocks = collect($this->selectedBlocks)->map(fn ($id) => (int) $id)->reject(fn ($id) => $id === $blockId)->values()->toArray();

        /*
         * Remove from visual order.
         */
        $this->blockOrder = collect($this->blockOrder)->map(fn ($id) => (int) $id)->reject(fn ($id) => $id === $blockId)->values()->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    protected function rules(): array
    {
        $rules = (new PageRequest)->rules($this->Id, 'page_translations', 'page_id');

        /*
         * Selected blocks.
         */
        $rules['selectedBlocks'] = ['nullable', 'array'];

        $rules['selectedBlocks.*'] = ['integer', 'exists:blocks,id'];

        /*
         * Block order.
         */
        $rules['blockOrder'] = ['nullable', 'array'];

        $rules['blockOrder.*'] = ['integer', 'exists:blocks,id'];

        $rules['blockToAdd'] = ['nullable', 'array'];

        $rules['blockToAdd.*'] = ['integer', 'exists:blocks,id'];

        return $rules;
    }

    protected function messages(): array
    {
        return (new PageRequest)->messages();
    }

    /*
    |--------------------------------------------------------------------------
    | Save
    |--------------------------------------------------------------------------
    */

    public function save(TranslationService $translationService): void
    {
        $data = $this->validate();

        /*
        |--------------------------------------------------------------------------
        | Selected Blocks
        |--------------------------------------------------------------------------
        */

        $selectedBlockIds = collect($this->selectedBlocks)->filter()->map(fn ($id) => (int) $id)->unique()->values();

        /*
        |--------------------------------------------------------------------------
        | Block Order
        |--------------------------------------------------------------------------
        */

        $orderedBlockIds = collect($this->blockOrder)->filter()->map(fn ($id) => (int) $id)->unique()->values();

        /*
         * Make sure every selected block exists in the order.
         */
        foreach ($selectedBlockIds as $blockId) {
            if (! $orderedBlockIds->contains($blockId)) {
                $orderedBlockIds->push($blockId);
            }
        }

        /*
         * Only keep blocks that are actually selected.
         */
        $orderedBlockIds = $orderedBlockIds->filter(fn ($id) => $selectedBlockIds->contains($id))->values();

        /*
        |--------------------------------------------------------------------------
        | Database Transaction
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($data, $translationService, $orderedBlockIds) {
            /*
            |--------------------------------------------------------------------------
            | Page
            |--------------------------------------------------------------------------
            */

            $page = Page::updateOrCreate(
                [
                    'id' => $this->Id,
                ],
                [
                    'parent_id' => $data['parent_id'] ?? null,

                    'is_active' => $data['is_active'] ?? false,

                    'show_in_home' => $data['show_in_home'] ?? false,

                    'template' => $data['template'] ?? null,

                    /*
                     * Keep existing image if no new image is uploaded.
                     */
                    'image' => $this->upload($this->image, $this->UploadDir ?? 'pages', $this->existingImage) ?? $this->existingImage,
                ],
            );

            $page->touch();

            /*
            |--------------------------------------------------------------------------
            | Page Blocks
            |--------------------------------------------------------------------------
            */

            $blockIds = $orderedBlockIds->values();

            /*
             * No blocks assigned.
             */
            if ($blockIds->isEmpty()) {
                $page->pageBlocks()->delete();
            } else {
                /*
                 * Remove blocks that are no longer assigned.
                 */
                $page->pageBlocks()->whereNotIn('block_id', $blockIds->all())->delete();

                $now = now();

                /*
                 * Prepare ordered pivot records.
                 */
                $upsertData = $blockIds
                    ->map(
                        fn ($blockId, $index) => [
                            'page_id' => $page->id,

                            'block_id' => $blockId,

                            /*
                             * Order starts at 1.
                             */
                            'order' => $index + 1,

                            'is_visible' => true,

                            'anchor' => null,

                            'created_at' => $now,

                            'updated_at' => $now,
                        ],
                    )
                    ->toArray();

                PageBlock::upsert($upsertData, ['page_id', 'block_id'], ['order', 'is_visible', 'anchor', 'updated_at']);
            }

            /*
            |--------------------------------------------------------------------------
            | Page Translations
            |--------------------------------------------------------------------------
            */

            $translationService->saveTrans($page, $data['translations']);

            /*
            |--------------------------------------------------------------------------
            | SEO
            |--------------------------------------------------------------------------
            */

            $seoData = $this->prepareSeoData('pages');

            $seo = $page->seo()->updateOrCreate([], $seoData);

            if (! empty($data['seoTranslations'])) {
                foreach ($data['seoTranslations'] as $localeCode => $seoTransData) {
                    $seo->translations()->updateOrCreate(
                        [
                            'locale' => $localeCode,
                        ],
                        $seoTransData,
                    );
                }
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Cache
        |--------------------------------------------------------------------------
        */

        Cache::forget('admin_dashboard_data');

        /*
        |--------------------------------------------------------------------------
        | Success Toast
        |--------------------------------------------------------------------------
        */

        $action = $this->Id ? 'updated successfully' : 'created successfully';

        Flux::toast(variant: 'success', heading: 'Success!', text: ucfirst(Str::singular($this->module))." {$action}");

        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        $this->redirect($this->Id ? route('admin.'.$this->route.'.edit', $this->Id) : route('admin.'.$this->route.'.index'), navigate: true);
    }

    /*
    |--------------------------------------------------------------------------
    | Mount
    |--------------------------------------------------------------------------
    */

    public function mount(TranslationService $translationService, ?Page $page = null): void
    {
        $this->authorizeAction($page ? 'edit' : 'create');

        $this->pagetitle = $this->module;

        /*
        |--------------------------------------------------------------------------
        | Blocks
        |--------------------------------------------------------------------------
        */

        $this->blocks = Block::query()
            ->select(['id', 'title', 'type'])
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Parent Pages
        |--------------------------------------------------------------------------
        */

        $this->pages = Page::query()
            ->with([
                'translate' => fn ($query) => $query->where('locale', app()->getLocale()),
            ])
            ->whereNull('parent_id')
            ->orderBy('id')
            ->get()
            ->map(
                fn ($page) => [
                    'id' => $page->id,

                    'title' => $page->translate?->title ?? "Page #{$page->id}",
                ],
            )
            ->values()
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Edit
        |--------------------------------------------------------------------------
        */

        if ($page?->exists) {
            $this->page = $page;

            $this->Id = $page->id;

            $this->parent_id = $page->parent_id;

            $this->is_active = $page->is_active;

            $this->show_in_home = $page->show_in_home;

            $this->template = $page->template;

            /*
             * Page title.
             */
            $this->pagetitle = "{$this->module} | Edit ".($page->translate?->title ?? "Page #{$page->id}");

            /*
             * Existing image.
             */
            $this->existingImage = $page->image;

            /*
             * Page translations.
             */
            $this->translations = $translationService->mountTrans($page);

            /*
             * SEO.
             */
            $this->mountSeo($page);

            /*
             * Page Blocks.
             *
             * Load directly in database order.
             */
            $pageBlocks = $page->pageBlocks()->orderBy('order')->get();

            $this->selectedBlocks = $pageBlocks->pluck('block_id')->map(fn ($id) => (int) $id)->values()->toArray();

            /*
             * Initial visual order.
             */
            $this->blockOrder = $this->selectedBlocks;
        } else {
            /*
            |--------------------------------------------------------------------------
            | Create
            |--------------------------------------------------------------------------
            */

            $this->page = new Page;

            $this->pagetitle .= ' | Add';

            $this->existingImage = null;

            $this->selectedBlocks = [];

            $this->blockOrder = [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Confirmation
    |--------------------------------------------------------------------------
    */

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;

        Flux::modal('confirm-delete')->show();
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public function delete(): void
    {
        $this->authorizeAction('delete');
        if (! $this->deletingId) {
            return;
        }

        $page = Page::find($this->deletingId);

        if (! $page) {
            $this->deletingId = null;

            Flux::modal('confirm-delete')->close();

            return;
        }

        /*
         * Delete page image.
         */
        $this->deleteFile($page->image);

        /*
         * Delete page block relationships.
         */
        $page->pageBlocks()->delete();

        /*
         * Delete page.
         */
        $page->delete();

        /*
         * Clear dashboard cache.
         */
        Cache::forget('admin_dashboard_data');

        /*
         * Success toast.
         */
        Flux::toast(variant: 'success', heading: 'Success!', text: ucfirst(Str::singular($this->module)).' deleted successfully.');

        Flux::modal('confirm-delete')->close();

        $this->deletingId = null;

        /*
         * Redirect.
         */
        $this->redirect(route('admin.'.$this->route.'.index'), navigate: true);
    }

    /*
    |--------------------------------------------------------------------------
    | Rendering
    |--------------------------------------------------------------------------
    */

    public function rendering($view, $data): void
    {
        $view->layoutData([
            'title' => $this->pagetitle,

            'module' => $this->module,

            'route' => $this->route,

            'permissionPrefix' => $this->permissionPrefix,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('livewire.admin.cms.pages.form');
    }
}
