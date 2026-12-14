<?php

namespace App\Livewire\Admin\CMS\Pages;

use App\Models\BlockField;
use App\Models\BlockFieldValue;
use App\Models\Page;
use App\Models\PageBlock;
use App\Traits\Upload;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

#[Layout('layouts.admin.app')]
#[Title('Page Block Manager')]
class PageBlockManager extends Component
{
    use Upload, WithFileUploads;

    public Page $page;

    public $deletePivotId = null;

    public $deletePageBlockId = null;

    public $deleteRowIndex = null;

    public $showDeleteModal = false;

    public array $formValues = [];

    // ============================================================
    // MOUNT
    // ============================================================

    public function moveBlockUp(int $pivotId): void
    {
        $current = PageBlock::query()->where('id', $pivotId)->where('page_id', $this->page->id)->first();

        if (! $current) {
            return;
        }

        $previous = PageBlock::query()->where('page_id', $this->page->id)->where('order', '<', $current->order)->orderByDesc('order')->first();

        if (! $previous) {
            return;
        }

        DB::transaction(function () use ($current, $previous) {
            $currentOrder = $current->order;
            $previousOrder = $previous->order;

            $current->update([
                'order' => $previousOrder,
            ]);

            $previous->update([
                'order' => $currentOrder,
            ]);
        });

        $this->reloadPageBlocks();
    }

    private function reloadPageBlocks(): void
    {
        $this->page->load([
            'blocks' => function ($query) {
                $query->orderBy('page_block.order');
            },
        ]);
    }

    public function moveBlockDown(int $pivotId): void
    {
        $current = PageBlock::query()->where('id', $pivotId)->where('page_id', $this->page->id)->first();

        if (! $current) {
            return;
        }

        $next = PageBlock::query()->where('page_id', $this->page->id)->where('order', '>', $current->order)->orderBy('order')->first();

        if (! $next) {
            return;
        }

        DB::transaction(function () use ($current, $next) {
            $currentOrder = $current->order;
            $nextOrder = $next->order;

            $current->update([
                'order' => $nextOrder,
            ]);

            $next->update([
                'order' => $currentOrder,
            ]);
        });

        $this->reloadPageBlocks();
    }

    public function mount(int $id): void
    {
        $this->page = Page::with(['blocks.fields.children', 'blocks' => fn ($query) => $query->withPivot(['id', 'order', 'is_visible'])])->findOrFail($id);

        $this->loadFormValues();
    }

    // ============================================================
    // LOCALES
    // ============================================================

    protected function locales(): array
    {
        return LaravelLocalization::getSupportedLocales();
    }

    protected function localeKeys(): array
    {
        return array_keys($this->locales());
    }

    public function isEffectivelyTranslatable($field): bool
    {
        return (bool) $field->translatable;
    }

    // ============================================================
    // LOAD FORM VALUES
    // ============================================================

    private function loadFormValues(): void
    {
        $this->formValues = [];

        foreach ($this->page->blocks as $block) {
            $pageBlockId = $block->pivot->id;

            $dbValues = BlockFieldValue::where('page_block_id', $pageBlockId)->orderBy('row')->orderBy('index')->get();

            // ====================================================
            // REPEATABLE BLOCK
            // ====================================================

            if ($block->is_repeatable) {
                if ($dbValues->isEmpty()) {
                    $this->formValues[$pageBlockId][0] = $this->emptyRow($block->fields);

                    continue;
                }

                foreach ($dbValues->groupBy('row') as $row => $rowValues) {
                    foreach ($block->fields as $field) {
                        $fieldValues = $rowValues->where('block_field_id', $field->id);

                        // ========================================
                        // REPEATABLE FIELD
                        // ========================================

                        if ($field->repeatable && $field->type !== 'repeater') {
                            $items = [];

                            foreach ($fieldValues as $fieldValue) {
                                $items[$fieldValue->index] = $this->normalizeRepeatableItem($field, $fieldValue->value);
                            }

                            ksort($items);

                            $this->formValues[$pageBlockId][$row][$field->id] = array_values($items);

                            continue;
                        }

                        // ========================================
                        // NORMAL FIELD
                        // ========================================

                        $fieldValue = $fieldValues->first();

                        $this->formValues[$pageBlockId][$row][$field->id] = $fieldValue ? $this->normalizeValue($field, $fieldValue->value) : $this->defaultFor($field);
                    }
                }

                continue;
            }

            // ====================================================
            // NON REPEATABLE BLOCK
            // ====================================================

            $row = 0;

            foreach ($block->fields as $field) {
                $fieldValues = $dbValues->where('block_field_id', $field->id);

                // ================================================
                // REPEATABLE FIELD
                // ================================================

                if ($field->repeatable && $field->type !== 'repeater') {
                    $items = [];

                    foreach ($fieldValues as $fieldValue) {
                        $items[$fieldValue->index] = $this->normalizeRepeatableItem($field, $fieldValue->value);
                    }

                    ksort($items);

                    $this->formValues[$pageBlockId][$row][$field->id] = array_values($items);

                    continue;
                }

                // ================================================
                // NORMAL FIELD
                // ================================================

                $fieldValue = $fieldValues->first();

                $this->formValues[$pageBlockId][$row][$field->id] = $fieldValue ? $this->normalizeValue($field, $fieldValue->value) : $this->defaultFor($field);
            }
        }
    }

    // ============================================================
    // NORMALIZE REPEATABLE ITEM
    // ============================================================

    private function normalizeRepeatableItem(BlockField $field, mixed $value): mixed
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        // ========================================================
        // NUMBER
        // ========================================================

        if ($field->type === 'number') {
            if (is_array($value)) {
                return [
                    'number' => $value['number'] ?? null,
                    'prefix' => $value['prefix'] ?? null,
                ];
            }

            return [
                'number' => $value,
                'prefix' => null,
            ];
        }

        // ========================================================
        // TRANSLATABLE
        // ========================================================

        if ($this->isEffectivelyTranslatable($field)) {
            $locales = $this->localeKeys();

            if (is_array($value)) {
                return collect($locales)
                    ->mapWithKeys(
                        fn ($locale) => [
                            $locale => $value[$locale] ?? null,
                        ],
                    )
                    ->all();
            }

            return collect($locales)
                ->mapWithKeys(
                    fn ($locale) => [
                        $locale => null,
                    ],
                )
                ->all();
        }

        return $value;
    }

    // ============================================================
    // NORMALIZE VALUE
    // ============================================================

    private function normalizeValue(?BlockField $field, mixed $value): mixed
    {
        if (! $field) {
            return $value;
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $value = $decoded;
            }
        }

        // ========================================================
        // REPEATER
        // ========================================================

        if ($field->type === 'repeater') {
            return is_array($value) ? $value : [];
        }

        // ========================================================
        // NUMBER
        // ========================================================
        //
        // Unified structure for normal (non-repeatable) number
        // fields: ['number' => ..., 'prefix' => ...].
        //
        // Backward compatibility: legacy rows saved before prefix
        // support existed stored a plain scalar - treat that as
        // the number with an empty prefix.
        //
        // ========================================================

        if ($field->type === 'number') {
            if (is_array($value)) {
                return [
                    'number' => $value['number'] ?? null,
                    'prefix' => $value['prefix'] ?? null,
                ];
            }

            return [
                'number' => $value,
                'prefix' => null,
            ];
        }

        // ========================================================
        // LINK / BUTTON
        // ========================================================

        if (in_array($field->type, ['link', 'button'], true)) {
            $locales = $this->localeKeys();

            if ($this->isEffectivelyTranslatable($field)) {
                $value = is_array($value) ? $value : [];

                return [
                    'text' => collect($locales)
                        ->mapWithKeys(
                            fn ($locale) => [
                                $locale => $value['text'][$locale] ?? null,
                            ],
                        )
                        ->all(),

                    'url' => collect($locales)
                        ->mapWithKeys(
                            fn ($locale) => [
                                $locale => $value['url'][$locale] ?? null,
                            ],
                        )
                        ->all(),

                    'target' => $value['target'] ?? '_self',
                ];
            }

            return [
                'text' => $value['text'] ?? null,

                'url' => $value['url'] ?? null,

                'target' => $value['target'] ?? '_self',
            ];
        }

        // ========================================================
        // TRANSLATABLE
        // ========================================================

        if ($this->isEffectivelyTranslatable($field)) {
            $locales = $this->localeKeys();

            if (is_array($value)) {
                return collect($locales)
                    ->mapWithKeys(
                        fn ($locale) => [
                            $locale => $value[$locale] ?? null,
                        ],
                    )
                    ->all();
            }

            $fallback = config('app.fallback_locale');

            return collect($locales)
                ->mapWithKeys(
                    fn ($locale) => [
                        $locale => $locale === $fallback ? $value : null,
                    ],
                )
                ->all();
        }

        // ========================================================
        // NON TRANSLATABLE ARRAY
        // ========================================================

        if (is_array($value)) {
            $fallback = config('app.fallback_locale');

            return $value[$fallback] ?? reset($value) ?: null;
        }

        return $value;
    }

    // ============================================================
    // DEFAULT VALUE
    // ============================================================

    private function defaultFor(BlockField $field): mixed
    {
        // ========================================================
        // REPEATABLE FIELD
        // ========================================================

        if ($field->repeatable && $field->type !== 'repeater') {
            return [];
        }

        // ========================================================
        // REPEATER
        // ========================================================

        if ($field->type === 'repeater') {
            return [];
        }

        // ========================================================
        // NUMBER
        // ========================================================

        if ($field->type === 'number') {
            return [
                'number' => null,
                'prefix' => null,
            ];
        }

        // ========================================================
        // LINK / BUTTON
        // ========================================================

        if (in_array($field->type, ['link', 'button'], true)) {
            if ($this->isEffectivelyTranslatable($field)) {
                return [
                    'text' => collect($this->localeKeys())->mapWithKeys(fn ($locale) => [$locale => null])->all(),

                    'url' => collect($this->localeKeys())->mapWithKeys(fn ($locale) => [$locale => null])->all(),

                    'target' => '_self',
                ];
            }

            return [
                'text' => null,
                'url' => null,
                'target' => '_self',
            ];
        }

        // ========================================================
        // TRANSLATABLE
        // ========================================================

        if ($this->isEffectivelyTranslatable($field)) {
            return collect($this->localeKeys())->mapWithKeys(fn ($locale) => [$locale => null])->all();
        }

        return null;
    }

    // ============================================================
    // DEFAULT REPEATABLE ITEM
    // ============================================================

    private function defaultRepeatableItem(BlockField $field): mixed
    {
        // ========================================================
        // NUMBER
        // ========================================================

        if ($field->type === 'number') {
            return [
                'number' => null,
                'prefix' => null,
            ];
        }

        // ========================================================
        // TRANSLATABLE
        // ========================================================

        if ($this->isEffectivelyTranslatable($field)) {
            return collect($this->localeKeys())->mapWithKeys(fn ($locale) => [$locale => null])->all();
        }

        return null;
    }

    // ============================================================
    // EMPTY ROW
    // ============================================================

    private function emptyRow($fields): array
    {
        $row = [];

        foreach ($fields as $field) {
            if ($field->repeatable && $field->type !== 'repeater') {
                $row[$field->id] = [$this->defaultRepeatableItem($field)];

                continue;
            }

            $row[$field->id] = $this->defaultFor($field);
        }

        return $row;
    }

    // ============================================================
    // ADD BLOCK ROW
    // ============================================================

    public function addRow(int $pageBlockId): void
    {
        $pageBlock = PageBlock::with('block.fields.children')->findOrFail($pageBlockId);

        $rows = $this->formValues[$pageBlockId] ?? [];

        $nextRow = empty($rows) ? 0 : max(array_map('intval', array_keys($rows))) + 1;

        $this->formValues[$pageBlockId][$nextRow] = $this->emptyRow($pageBlock->block->fields);

        $this->resetValidation();
    }

    // ============================================================
    // DELETE ROW
    // ============================================================

    public function confirmDelete(int $pageBlockId, int $row): void
    {
        $this->deletePageBlockId = $pageBlockId;

        $this->deleteRowIndex = $row;

        $this->showDeleteModal = true;
    }

    public function resetDeleteState(): void
    {
        $this->deletePivotId = null;
        $this->deletePageBlockId = null;
        $this->deleteRowIndex = null;
        $this->showDeleteModal = false;
    }

    public function deleteRow(): void
    {
        $pageBlockId = $this->deletePageBlockId;

        $row = $this->deleteRowIndex;

        if ($pageBlockId === null || $row === null || ! isset($this->formValues[$pageBlockId][$row])) {
            return;
        }

        unset($this->formValues[$pageBlockId][$row]);

        $this->formValues[$pageBlockId] = array_values($this->formValues[$pageBlockId]);

        $this->saveBlock($pageBlockId);

        $this->resetDeleteState();

        Flux::toast(variant: 'success', heading: 'Deleted', text: 'Row removed successfully.');
    }

    // ============================================================
    // REPEATER CHILD ROW
    // ============================================================

    public function addRepeaterRow(int $pageBlockId, int $row, int $fieldId): void
    {
        $field = BlockField::with('children')->findOrFail($fieldId);

        $subRow = [];

        foreach ($field->children as $child) {
            $subRow[$child->id] = $this->defaultFor($child);
        }

        $this->formValues[$pageBlockId][$row][$fieldId][] = $subRow;

        $this->resetValidation();
    }

    public function removeRepeaterRow(int $pageBlockId, int $row, int $fieldId, int $index): void
    {
        if (! isset($this->formValues[$pageBlockId][$row][$fieldId])) {
            return;
        }

        array_splice($this->formValues[$pageBlockId][$row][$fieldId], $index, 1);

        $this->resetValidation();
    }

    // ============================================================
    // ADD REPEATABLE FIELD
    // ============================================================

    public function addRepeatableFieldValue(int $pageBlockId, int $row, int $fieldId): void
    {
        $field = BlockField::findOrFail($fieldId);

        if (! $field->repeatable) {
            return;
        }

        $current = $this->formValues[$pageBlockId][$row][$fieldId] ?? [];

        if (! is_array($current)) {
            $current = [];
        }

        $current[] = $this->defaultRepeatableItem($field);

        $this->formValues[$pageBlockId][$row][$fieldId] = array_values($current);

        $this->resetValidation();
    }

    // ============================================================
    // REMOVE REPEATABLE FIELD
    // ============================================================

    public function removeRepeatableFieldValue(int $pageBlockId, int $row, int $fieldId, int $index): void
    {
        if (! isset($this->formValues[$pageBlockId][$row][$fieldId])) {
            return;
        }

        if (! array_key_exists($index, $this->formValues[$pageBlockId][$row][$fieldId])) {
            return;
        }

        array_splice($this->formValues[$pageBlockId][$row][$fieldId], $index, 1);

        $this->formValues[$pageBlockId][$row][$fieldId] = array_values($this->formValues[$pageBlockId][$row][$fieldId]);

        $this->resetValidation();
    }

    // ============================================================
    // FILE VALIDATION
    // ============================================================

    protected function fileFieldRule(BlockField $field, mixed $value, string $type = 'image'): string
    {
        $isNewUpload = $value instanceof TemporaryUploadedFile;

        if (! $isNewUpload) {
            return $field->required ? 'required|string' : 'nullable|string';
        }

        $maxSize = $field->settings['max_size'] ?? 2048;

        $rule = $field->required ? "required|{$type}|max:{$maxSize}" : "nullable|{$type}|max:{$maxSize}";

        if ($type === 'file' && ! empty($field->settings['mimes'])) {
            $rule .= '|mimes:'.$field->settings['mimes'];
        }

        return $rule;
    }

    // ============================================================
    // VALIDATION
    // ============================================================

    private function buildFieldRules(BlockField $field, string $base, int $pageBlockId, int $row): array
    {
        $rules = [];
        $messages = [];

        // ========================================================
        // LINK / BUTTON
        // ========================================================

        if (in_array($field->type, ['link', 'button'], true)) {
            if ($this->isEffectivelyTranslatable($field)) {
                foreach ($this->locales() as $locale => $properties) {
                    $textBase = "{$base}.text.{$locale}";

                    $urlBase = "{$base}.url.{$locale}";

                    $rules[$textBase] = $field->required ? 'required|string' : 'nullable|string';

                    $rules[$urlBase] = $field->required ? 'required|string' : 'nullable|string';

                    $messages["{$textBase}.required"] = "{$field->label} - Link Text ({$locale}) is required";

                    $messages["{$urlBase}.required"] = "{$field->label} - URL ({$locale}) is required";
                }
            } else {
                $rules["{$base}.text"] = $field->required ? 'required|string' : 'nullable|string';

                $rules["{$base}.url"] = $field->required ? 'required|string' : 'nullable|string';

                $rules["{$base}.target"] = 'nullable|in:_self,_blank';
            }

            return [$rules, $messages];
        }

        // ========================================================
        // REPEATER
        // ========================================================

        if ($field->type === 'repeater') {
            $rules[$base] = $field->required ? 'required|array|min:1' : 'nullable|array';

            $items = $this->formValues[$pageBlockId][$row][$field->id] ?? [];

            if (! is_array($items)) {
                $items = [];
            }

            foreach (array_keys($items) as $index) {
                foreach ($field->children as $child) {
                    $childBase = "{$base}.{$index}.{$child->id}";

                    [$childRules, $childMessages] = $this->buildFieldRules($child, $childBase, $pageBlockId, $row);

                    $rules = array_merge($rules, $childRules);

                    $messages = array_merge($messages, $childMessages);
                }
            }

            return [$rules, $messages];
        }

        // ========================================================
        // REPEATABLE FIELD
        // ========================================================

        if ($field->repeatable && $field->type !== 'repeater') {
            $items = $this->formValues[$pageBlockId][$row][$field->id] ?? [];

            if (! is_array($items)) {
                $items = [];
            }

            // ====================================================
            // REPEATABLE NUMBER
            // ====================================================

            if ($field->type === 'number') {
                /*
                |--------------------------------------------------------------------------
                | Container
                |--------------------------------------------------------------------------
                */

                $rules[$base] = $field->required ? 'required|array|min:1' : 'nullable|array';

                /*
                |--------------------------------------------------------------------------
                | Validate each number
                |--------------------------------------------------------------------------
                |
                | IMPORTANT:
                | Every visible row is validated independently.
                | If the field is required, EVERY row the user has
                | added must be filled in - it is not enough for
                | just one row somewhere in the list to have a
                | value. An empty row the user added via "+ Add
                | number" and never filled in must block saving.
                |
                */

                foreach (array_values($items) as $index => $item) {
                    $number = is_array($item) ? $item['number'] ?? null : $item;

                    /*
                    |--------------------------------------------------------------------------
                    | Required field
                    |--------------------------------------------------------------------------
                    */

                    if ($field->required) {
                        $numberRules = ['bail', 'required', 'numeric'];
                    } /*
                    |--------------------------------------------------------------------------
                    | Not required, but filled - still validate type/min/max
                    |--------------------------------------------------------------------------
                    */ elseif ($number !== null && $number !== '') {
                        $numberRules = ['bail', 'numeric'];
                    } /*
                    |--------------------------------------------------------------------------
                    | Not required and empty
                    |--------------------------------------------------------------------------
                    */ else {
                        $numberRules = ['nullable'];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | MIN
                    |--------------------------------------------------------------------------
                    */

                    if ($number !== null && $number !== '' && isset($field->settings['min']) && $field->settings['min'] !== '') {
                        $numberRules[] = 'min:'.$field->settings['min'];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | MAX
                    |--------------------------------------------------------------------------
                    */

                    if ($number !== null && $number !== '' && isset($field->settings['max']) && $field->settings['max'] !== '') {
                        $numberRules[] = 'max:'.$field->settings['max'];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ONE RULE ONLY
                    |--------------------------------------------------------------------------
                    */

                    $rules["{$base}.{$index}.number"] = implode('|', $numberRules);

                    /*
                    |--------------------------------------------------------------------------
                    | Prefix
                    |--------------------------------------------------------------------------
                    */

                    $rules["{$base}.{$index}.prefix"] = 'nullable|string|max:50';

                    /*
                    |--------------------------------------------------------------------------
                    | Per-index messages
                    |--------------------------------------------------------------------------
                    |
                    | Written for every index (not just 0) so that a
                    | numeric failure on item 2, 3, etc. still shows
                    | a friendly message instead of Laravel's default
                    | generic "field must be a number" text.
                    |
                    */

                    $messages["{$base}.{$index}.number.required"] = "{$field->label} - Number is required";

                    $messages["{$base}.{$index}.number.numeric"] = "{$field->label} - Number must be a valid number";
                }

                return [$rules, $messages];
            }

            // ====================================================
            // REPEATABLE TRANSLATABLE
            // ====================================================

            if ($this->isEffectivelyTranslatable($field)) {
                $rules[$base] = $field->required ? 'required|array|min:1' : 'nullable|array';

                foreach (array_keys($items) as $index) {
                    foreach ($this->locales() as $locale => $properties) {
                        $itemBase = "{$base}.{$index}.{$locale}";

                        $rules[$itemBase] = $field->required ? 'required|string' : 'nullable|string';

                        $messages["{$itemBase}.required"] = "{$field->label} ({$locale}) is required";
                    }
                }

                return [$rules, $messages];
            }

            // ====================================================
            // REPEATABLE SELECT / TEXT / ETC.
            // ====================================================

            $rules[$base] = $field->required ? 'required|array|min:1' : 'nullable|array';

            foreach (array_keys($items) as $index) {
                $itemBase = "{$base}.{$index}";

                $rules[$itemBase] = match ($field->type) {
                    'select' => $field->required ? 'required|in:'.collect($field->getOptions())->pluck('value')->implode(',') : 'nullable|in:'.collect($field->getOptions())->pluck('value')->implode(','),

                    default => $field->required ? 'required|string' : 'nullable|string',
                };
            }

            return [$rules, $messages];
        }

        // ========================================================
        // NORMAL TRANSLATABLE
        // ========================================================

        if ($this->isEffectivelyTranslatable($field)) {
            foreach ($this->locales() as $locale => $properties) {
                if (in_array($field->type, ['image', 'file'], true)) {
                    $localeValue = $this->formValues[$pageBlockId][$row][$field->id][$locale] ?? null;

                    $rules["{$base}.{$locale}"] = $this->fileFieldRule($field, $localeValue, $field->type);
                } else {
                    $rules["{$base}.{$locale}"] = $field->required ? 'required|string' : 'nullable|string';
                }
            }

            return [$rules, $messages];
        }

        // ========================================================
        // FILE
        // ========================================================

        if (in_array($field->type, ['image', 'file'], true)) {
            $value = $this->formValues[$pageBlockId][$row][$field->id] ?? null;

            $rules[$base] = $this->fileFieldRule($field, $value, $field->type);

            return [$rules, $messages];
        }

        // ========================================================
        // NORMAL NUMBER
        // ========================================================
        //
        // Structure: ['number' => ..., 'prefix' => ...]
        //
        // ========================================================

        if ($field->type === 'number') {
            $numberRules = [$field->required ? 'required' : 'nullable', 'numeric'];

            if (isset($field->settings['min']) && $field->settings['min'] !== '') {
                $numberRules[] = 'min:'.$field->settings['min'];
            }

            if (isset($field->settings['max']) && $field->settings['max'] !== '') {
                $numberRules[] = 'max:'.$field->settings['max'];
            }

            $rules["{$base}.number"] = implode('|', $numberRules);

            $rules["{$base}.prefix"] = 'nullable|string|max:50';

            $messages["{$base}.number.required"] = "{$field->label} is required";

            $messages["{$base}.number.numeric"] = "{$field->label} must be a valid number";

            return [$rules, $messages];
        }

        // ========================================================
        // SELECT
        // ========================================================

        if ($field->type === 'select') {
            $options = collect($field->getOptions())->pluck('value')->implode(',');

            $rules[$base] = $field->required ? "required|in:{$options}" : "nullable|in:{$options}";

            return [$rules, $messages];
        }

        // ========================================================
        // NORMAL FIELD
        // ========================================================

        $rules[$base] = $field->required ? 'required|string' : 'nullable|string';

        return [$rules, $messages];
    }

    // ============================================================
    // SAVE BLOCK
    // ============================================================

    public function saveBlock(int $pageBlockId): void
    {
        $pageBlock = PageBlock::with('block.fields.children')->findOrFail($pageBlockId);

        $formValues = $this->formValues[$pageBlockId] ?? [];

        $fields = $pageBlock->block->fields;

        // ========================================================
        // VALIDATION
        // ========================================================

        $rules = [];
        $messages = [];

        foreach ($formValues as $row => $rowFields) {
            foreach ($fields as $field) {
                if (! array_key_exists($field->id, $rowFields)) {
                    continue;
                }

                $base = "formValues.{$pageBlockId}.{$row}.{$field->id}";

                [$fieldRules, $fieldMessages] = $this->buildFieldRules($field, $base, $pageBlockId, $row);

                $rules = array_merge($rules, $fieldRules);

                $messages = array_merge($messages, $fieldMessages);
            }
        }

        $this->validate($rules, $messages);

        // ========================================================
        // OLD VALUES
        // ========================================================

        $oldValues = BlockFieldValue::where('page_block_id', $pageBlockId)->get()->groupBy('row');

        // ========================================================
        // RESOLVE FILE UPLOADS
        // ========================================================

        foreach ($this->formValues[$pageBlockId] ?? [] as $row => $rowFields) {
            foreach ($rowFields as $fieldId => $value) {
                $field = $fields->firstWhere('id', $fieldId);

                if (! $field) {
                    continue;
                }

                if (! in_array($field->type, ['image', 'file'], true)) {
                    continue;
                }

                $settings = $field->settings ?? [];

                $disk = $settings['disk'] ?? 'public';

                $oldFv = $oldValues->get($row, collect())->firstWhere('block_field_id', $fieldId);

                // ====================================================
                // OLD VALUE
                // ====================================================

                $oldValue = $oldFv?->value;

                if (is_string($oldValue)) {
                    $decoded = json_decode($oldValue, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        $oldValue = $decoded;
                    } else {
                        $oldValue = trim($oldValue, '"');
                    }
                }

                // ====================================================
                // NORMAL IMAGE / FILE
                // ====================================================

                if ($value instanceof TemporaryUploadedFile) {
                    $oldPath = is_string($oldValue) ? $oldValue : null;

                    $this->formValues[$pageBlockId][$row][$fieldId] = $this->upload($value, 'blocks', $oldPath, $disk);

                    continue;
                }

                // ====================================================
                // TRANSLATABLE IMAGE / FILE
                // ====================================================

                if (is_array($value) && $this->isEffectivelyTranslatable($field)) {
                    $oldDecoded = is_array($oldValue) ? $oldValue : [];

                    foreach ($value as $locale => $localeValue) {
                        if ($localeValue instanceof TemporaryUploadedFile) {
                            // IMPORTANT:
                            // Only pass this locale's old path.
                            $oldPath = $oldDecoded[$locale] ?? null;

                            if (! is_string($oldPath)) {
                                $oldPath = null;
                            }

                            $this->formValues[$pageBlockId][$row][$fieldId][$locale] = $this->upload($localeValue, 'blocks', $oldPath, $disk);
                        }
                    }
                }
            }
        }

        // ========================================================
        // PREPARE DB ROWS
        // ========================================================

        $rows = [];

        $now = now();

        foreach ($this->formValues[$pageBlockId] ?? [] as $row => $rowFields) {
            foreach ($rowFields as $fieldId => $value) {
                $field = $fields->firstWhere('id', $fieldId);

                if (! $field) {
                    continue;
                }

                // ====================================================
                // REPEATABLE FIELD
                // ====================================================

                if ($field->repeatable && $field->type !== 'repeater' && ! $pageBlock->block->is_repeatable) {
                    if (! is_array($value)) {
                        $value = [];
                    }

                    $value = array_values(
                        array_filter($value, function ($itemValue) use ($field) {
                            // ------------------------------------
                            // NUMBER
                            // ------------------------------------

                            if ($field->type === 'number') {
                                $number = is_array($itemValue) ? $itemValue['number'] ?? null : $itemValue;

                                $prefix = is_array($itemValue) ? $itemValue['prefix'] ?? null : null;

                                return ($number !== null && $number !== '') || ($prefix !== null && $prefix !== '');
                            }

                            // ------------------------------------
                            // ARRAY
                            // ------------------------------------

                            if (is_array($itemValue)) {
                                return collect($itemValue)->contains(fn ($v) => $v !== null && $v !== '');
                            }

                            // ------------------------------------
                            // NORMAL
                            // ------------------------------------

                            return $itemValue !== null && $itemValue !== '';
                        }),
                    );

                    foreach (array_values($value) as $index => $itemValue) {
                        // --------------------------------------------
                        // NUMBER
                        // --------------------------------------------

                        if ($field->type === 'number') {
                            $itemValue = [
                                'number' => is_array($itemValue) ? $itemValue['number'] ?? null : $itemValue,

                                'prefix' => is_array($itemValue) ? $itemValue['prefix'] ?? null : null,
                            ];
                        }

                        $rows[] = [
                            'page_block_id' => $pageBlockId,

                            'block_field_id' => $fieldId,

                            'row' => $row,

                            'index' => $index,

                            'value' => json_encode($itemValue, JSON_UNESCAPED_UNICODE),

                            'created_at' => $now,

                            'updated_at' => $now,
                        ];
                    }

                    continue;
                }

                // ====================================================
                // NORMAL FIELD
                // ====================================================

                $rows[] = [
                    'page_block_id' => $pageBlockId,

                    'block_field_id' => $fieldId,

                    'row' => $row,

                    'index' => 0,

                    'value' => json_encode($value, JSON_UNESCAPED_UNICODE),

                    'created_at' => $now,

                    'updated_at' => $now,
                ];
            }
        }

        // ========================================================
        // DELETE OLD DB VALUES
        // ========================================================

        BlockFieldValue::where('page_block_id', $pageBlockId)->delete();

        // ========================================================
        // INSERT NEW VALUES
        // ========================================================

        if (! empty($rows)) {
            BlockFieldValue::insert($rows);
        }

        // ========================================================
        // RELOAD
        // ========================================================

        $this->page->load(['blocks.fields.children', 'blocks' => fn ($query) => $query->withPivot(['id', 'order', 'is_visible'])]);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Block Fields values saved successfully.');
    }
    // ============================================================
    // REMOVE FILE
    // ============================================================

    public function removeFile(int $pageBlockId, int $row, int $fieldId, ?string $locale = null): void
    {
        $field = BlockField::findOrFail($fieldId);

        $disk = $field->settings['disk'] ?? 'public';

        // ========================================================
        // TRANSLATED FILE
        // ========================================================

        if ($locale !== null) {
            $currentValue = $this->formValues[$pageBlockId][$row][$fieldId][$locale] ?? null;

            if (is_string($currentValue) && $currentValue !== '' && Storage::disk($disk)->exists($currentValue)) {
                Storage::disk($disk)->delete($currentValue);
            }

            $this->formValues[$pageBlockId][$row][$fieldId][$locale] = null;
        }

        // ========================================================
        // NORMAL FILE
        // ========================================================
        else {
            $currentValue = $this->formValues[$pageBlockId][$row][$fieldId] ?? null;

            if (is_string($currentValue) && $currentValue !== '' && Storage::disk($disk)->exists($currentValue)) {
                Storage::disk($disk)->delete($currentValue);
            }

            $this->formValues[$pageBlockId][$row][$fieldId] = null;
        }

        Flux::toast(variant: 'success', heading: 'Success!', text: 'File deleted successfully.');
    }

    // ============================================================
    // RENDER
    // ============================================================

    public function render()
    {
        return view('livewire.admin.cms.pages.show');
    }
}
