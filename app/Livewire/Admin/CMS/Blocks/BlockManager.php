<?php

namespace App\Livewire\Admin\CMS\Blocks;

use App\Models\Block;
use App\Models\BlockField;
use App\Models\BlockFieldValue;
use App\Models\Page;
use App\Support\CMS\BlockDefinitions;
use App\Traits\AuthorizesActions;
use App\Traits\Upload;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

#[Layout('layouts.admin.app')]
#[Title('Block Manager')]
class BlockManager extends Component
{
    use AuthorizesActions, Upload, WithFileUploads;

    /*
    |--------------------------------------------------------------------------
    | Block State
    |--------------------------------------------------------------------------
    */

    public string $type = '';

    public ?int $editingId = null;

    public array $title = [];

    public Collection $pages;

    public array $values = [];

    public array $pageIds = [];

    public bool $show_title = true;

    public bool $is_active = true;

    public bool $is_sidebar = false;

    public bool $is_repeatable = false;

    public ?int $blockId = null;

    public array $repeatableRows = [0];

    public array $repeatableValues = [];

    public function addRepeatableRow(): void
    {
        $row = count($this->repeatableRows);

        $this->repeatableRows[] = $row;

        $this->repeatableValues[$row] = $this->emptyRepeatableRow();
    }

    protected function emptyRepeatableRow(): array
    {
        if (! $this->editingId) {
            return [];
        }

        $block = $this->findBlock($this->editingId);

        $block->loadMissing('fields');

        $values = [];

        foreach ($block->fields as $field) {
            $values[$field->key] = $this->emptyValue($field);
        }

        return $values;
    }

    public function removeRepeatableRow(int $row): void
    {
        if (count($this->repeatableRows) <= 1) {
            return;
        }

        unset($this->repeatableRows[$row]);
        unset($this->repeatableValues[$row]);

        $this->repeatableRows = array_values($this->repeatableRows);
        $this->repeatableValues = array_values($this->repeatableValues);
    }
    /*
    |--------------------------------------------------------------------------
    | Module
    |--------------------------------------------------------------------------
    */

    public string $module = 'Blocks';

    public string $route = 'blocks';

    public string $permissionPrefix = 'blocks';

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    public ?int $deletingId = null;

    /*
    |--------------------------------------------------------------------------
    | Lifecycle
    |--------------------------------------------------------------------------
    */

    public function mount(?int $blockId = null): void
    {
        $this->resetForm();

        if ($blockId) {
            $this->edit($blockId);
        }

        $this->pages = Page::with('translate')
            // ->whereNull('parent_id')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Locales
    |--------------------------------------------------------------------------
    */

    protected function locales(): array
    {
        return array_keys(LaravelLocalization::getSupportedLocales());
    }

    protected function emptyTitle(): array
    {
        return collect($this->locales())->mapWithKeys(fn ($locale) => [$locale => ''])->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Block Types
    |--------------------------------------------------------------------------
    */

    protected function blockTypes(): array
    {
        return config('project.app.blocks_types', []);
    }

    /*
    |--------------------------------------------------------------------------
    | Block Validation
    |--------------------------------------------------------------------------
    */

    protected function blockRules(): array
    {
        $rules = [
            'show_title' => ['boolean'],
            'is_active' => ['boolean'],
            'is_repeatable' => ['boolean'],
            'is_sidebar' => ['boolean'],
            'type' => ['required', 'string'],
        ];

        foreach ($this->locales() as $locale) {
            $rules["title.{$locale}"] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    protected function blockMessages(): array
    {
        $messages = [];

        foreach ($this->locales() as $locale) {
            $properties = LaravelLocalization::getSupportedLocales()[$locale] ?? [];

            $language = $properties['native'] ?? strtoupper($locale);

            $messages["title.{$locale}.required"] = __(':language title is required', [
                'language' => $language,
            ]);
        }

        return $messages;
    }

    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */

    protected function resetForm(): void
    {
        $this->editingId = null;

        $this->deletingId = null;

        $this->title = $this->emptyTitle();

        $this->values = [];

        $this->pageIds = [];

        $this->show_title = true;

        $this->is_active = true;

        $this->is_repeatable = false;

        $this->is_sidebar = false;

        $this->repeatableRows = [0];

        $this->repeatableValues = [];

        $types = $this->blockTypes();

        $this->type = array_key_exists('hero', $types) ? 'hero' : array_key_first($types) ?? '';
    }

    /*
    |--------------------------------------------------------------------------
    | Find Block
    |--------------------------------------------------------------------------
    */

    protected function findBlock(int $id): Block
    {
        return Block::findOrFail($id);
    }

    /*
    |--------------------------------------------------------------------------
    | Save Block
    |--------------------------------------------------------------------------
    |
    | STEP 1
    |
    */

    public function saveBlock(): void
    {
        $this->validate($this->blockRules(), $this->blockMessages());

        /*
         * Existing block
         */
        if ($this->editingId) {
            $block = $this->findBlock($this->editingId);

            $block->update([
                'title' => $this->title,
                'is_sidebar' => $this->is_sidebar,
            ]);

            $this->loadBlockFields($block);

            Flux::toast(variant: 'success', heading: 'Success!', text: 'Block details updated successfully.');

            return;
        }

        /*
         * Create new Block + Fields
         */
        $block = DB::transaction(function () {
            $block = Block::create([
                'title' => $this->title,
                'is_sidebar' => $this->is_sidebar,
                'type' => $this->type,
            ]);

            $this->createFieldsFromDefinition($block);

            return $block;
        });

        $this->editingId = $block->id;

        $this->loadBlockFields($block);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Block created successfully. You can now enter the content.');
    }

    /*
    |--------------------------------------------------------------------------
    | Content Validation
    |--------------------------------------------------------------------------
    */

    protected function rules(): array
    {
        $rules = [
            'pageIds' => ['required', 'array', 'min:1'],

            'pageIds.*' => ['integer', 'exists:pages,id'],
        ];

        if (! $this->editingId) {
            return $rules;
        }

        $block = $this->findBlock($this->editingId);

        $block->load('fields');

        foreach ($block->fields as $field) {
            /*
            |--------------------------------------------------------------------------
            | Only validate required fields
            |--------------------------------------------------------------------------
            */

            if (! $field->required) {
                continue;
            }

            $path = $this->is_repeatable ? "repeatableValues.*.{$field->key}" : "values.{$field->key}";

            if ($field->translatable) {
                foreach ($this->locales() as $locale) {
                    $rules["{$path}.{$locale}"] = ['required', 'string'];
                }

                continue;
            }

            if ($field->type === BlockField::TYPE_NUMBER) {
                /*
                 * Repeatable Number
                 */
                if ($field->repeatable) {
                    /*
                     * Translatable + Repeatable
                     */
                    if ($field->translatable) {
                        foreach ($this->locales() as $locale) {
                            $rules["{$path}.{$locale}"] = ['required', 'array'];

                            $rules["{$path}.{$locale}.*"] = ['required', 'array'];

                            $rules["{$path}.{$locale}.*.number"] = ['required', 'numeric'];

                            $rules["{$path}.{$locale}.*.prefix"] = ['nullable', 'string'];

                            $rules["{$path}.{$locale}.*.suffix"] = ['nullable', 'string'];
                        }
                    } else {
                        /*
                         * Non-translatable + Repeatable
                         */
                        $rules[$path] = ['required', 'array'];

                        $rules["{$path}.*"] = ['required', 'array'];

                        $rules["{$path}.*.number"] = ['required', 'numeric'];

                        $rules["{$path}.*.prefix"] = ['nullable', 'string'];

                        $rules["{$path}.*.suffix"] = ['nullable', 'string'];
                    }

                    continue;
                }

                /*
                 * Translatable Number
                 */
                if ($field->translatable) {
                    foreach ($this->locales() as $locale) {
                        $rules["{$path}.{$locale}"] = ['required', 'array'];

                        $rules["{$path}.{$locale}.number"] = ['required', 'numeric'];

                        $rules["{$path}.{$locale}.prefix"] = ['nullable', 'string'];

                        $rules["{$path}.{$locale}.suffix"] = ['nullable', 'string'];
                    }

                    continue;
                }

                /*
                 * Normal Number
                 */
                $rules[$path] = ['required', 'array'];

                $rules["{$path}.number"] = ['required', 'numeric'];

                $rules["{$path}.prefix"] = ['nullable', 'string'];

                $rules["{$path}.suffix"] = ['nullable', 'string'];

                continue;
            }

            if ($field->type === BlockField::TYPE_SELECT) {
                /*
                 * Repeatable Select
                 */
                if ($field->repeatable) {
                    /*
                     * Translatable + Repeatable
                     */
                    if ($field->translatable) {
                        foreach ($this->locales() as $locale) {
                            $rules["{$path}.{$locale}"] = ['required', 'array'];

                            $rules["{$path}.{$locale}.*"] = ['required', 'numeric'];
                        }
                    } else {
                        /*
                         * Non-translatable + Repeatable
                         */
                        $rules[$path] = ['required', 'array'];

                        $rules["{$path}.*"] = ['required', 'numeric'];
                    }

                    continue;
                }

                /*
                 * Translatable Select
                 */
                if ($field->translatable) {
                    foreach ($this->locales() as $locale) {
                        $rules["{$path}.{$locale}"] = ['required', 'numeric'];
                    }

                    continue;
                }

                /*
                 * Normal Select
                 */
                $rules[$path] = ['required', 'numeric'];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | IMAGE
            |--------------------------------------------------------------------------
            */

            if ($field->type === BlockField::TYPE_IMAGE) {
                /*
                 * Translatable Image
                 */
                if ($field->translatable) {
                    foreach ($this->locales() as $locale) {
                        $existingImage = $this->getExistingImage($field, $locale);

                        $localePath = "{$path}.{$locale}";

                        if ($existingImage) {
                            $rules[$localePath] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];
                        } else {
                            $rules[$localePath] = ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];
                        }
                    }
                } else {
                    /*
                     * Non-translatable Image
                     */
                    $existingImage = $this->getExistingImage($field);

                    if ($existingImage) {
                        $rules[$path] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];
                    } else {
                        $rules[$path] = ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];
                    }
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | LINK
            |--------------------------------------------------------------------------
            */

            if ($field->type === BlockField::TYPE_LINK) {
                /*
                 * Translatable Link
                 */
                if ($field->translatable) {
                    foreach ($this->locales() as $locale) {
                        $rules["{$path}.text.{$locale}"] = ['required', 'string', 'max:255'];

                        $rules["{$path}.url.{$locale}"] = ['required', 'string', 'max:2048'];
                    }
                } else {
                    /*
                     * Non-translatable Link
                     */
                    $rules["{$path}.text"] = ['required', 'string', 'max:255'];

                    $rules["{$path}.url"] = ['required', 'string', 'max:2048'];
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | REPEATABLE
            |--------------------------------------------------------------------------
            |
            | Other repeatable field types.
            |
            */

            if ($field->repeatable) {
                if ($field->translatable) {
                    foreach ($this->locales() as $locale) {
                        $rules["{$path}.{$locale}.*"] = ['required', 'string'];
                    }
                } else {
                    $rules["{$path}.*"] = ['required', 'string'];
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | TRANSLATABLE NORMAL FIELD
            |--------------------------------------------------------------------------
            */

            if ($field->translatable) {
                foreach ($this->locales() as $locale) {
                    $rules["{$path}.{$locale}"] = ['required', 'string'];
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | NORMAL FIELD
            |--------------------------------------------------------------------------
            */

            $rules[$path] = ['required', 'string'];
        }

        return $rules;
    }

    /*
    |--------------------------------------------------------------------------
    | Validation Messages
    |--------------------------------------------------------------------------
    */

    protected function messages(): array
    {
        $messages = [];

        if (! $this->editingId) {
            return $messages;
        }

        $block = $this->findBlock($this->editingId);

        $block->load('fields');

        $locales = LaravelLocalization::getSupportedLocales();

        foreach ($block->fields as $field) {
            if (! $field->required) {
                continue;
            }

            $label = $field->label;

            /*
            |--------------------------------------------------------------------------
            | NUMBER
            |--------------------------------------------------------------------------
            */

            if ($field->type === BlockField::TYPE_NUMBER) {
                /*
                 * Repeatable + Translatable
                 */
                if ($field->repeatable && $field->translatable) {
                    foreach ($locales as $locale => $properties) {
                        $language = $properties['native'] ?? strtoupper($locale);

                        $base = "values.{$field->key}.{$locale}.*";

                        $messages["{$base}.required"] = "{$label} ({$language}) is required.";

                        $messages["{$base}.array"] = "{$label} ({$language}) must be valid.";

                        $messages["{$base}.number.required"] = "{$label} ({$language}) number is required.";

                        $messages["{$base}.number.numeric"] = "{$label} ({$language}) number must be numeric.";
                    }

                    continue;
                }

                /*
                 * Repeatable + Non-translatable
                 */
                if ($field->repeatable) {
                    $base = "values.{$field->key}.*";

                    $messages["{$base}.required"] = "{$label} is required.";

                    $messages["{$base}.number.required"] = "{$label} number is required.";

                    $messages["{$base}.number.numeric"] = "{$label} number must be numeric.";

                    continue;
                }

                /*
                 * Translatable Number
                 */
                if ($field->translatable) {
                    foreach ($locales as $locale => $properties) {
                        $language = $properties['native'] ?? strtoupper($locale);

                        $base = "values.{$field->key}.{$locale}";

                        $messages["{$base}.required"] = "{$label} ({$language}) is required.";

                        $messages["{$base}.number.required"] = "{$label} number ({$language}) is required.";

                        $messages["{$base}.number.numeric"] = "{$label} number ({$language}) must be numeric.";
                    }

                    continue;
                }

                /*
                 * Normal Number
                 */
                $messages["values.{$field->key}.required"] = "{$label} is required.";

                $messages["values.{$field->key}.number.required"] = "{$label} number is required.";

                $messages["values.{$field->key}.number.numeric"] = "{$label} number must be numeric.";

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | IMAGE
            |--------------------------------------------------------------------------
            */

            if ($field->type === BlockField::TYPE_IMAGE) {
                if ($field->translatable) {
                    foreach ($locales as $locale => $properties) {
                        $language = $properties['native'] ?? strtoupper($locale);

                        $messages["values.{$field->key}.{$locale}.required"] = "{$label} ({$language}) is required.";

                        $messages["values.{$field->key}.{$locale}.image"] = "{$label} ({$language}) must be a valid image.";

                        $messages["values.{$field->key}.{$locale}.mimes"] = "{$label} ({$language}) must be JPG, PNG, WEBP or GIF.";

                        $messages["values.{$field->key}.{$locale}.max"] = "{$label} ({$language}) must not be larger than 5 MB.";
                    }
                } else {
                    $messages["values.{$field->key}.required"] = "{$label} is required.";

                    $messages["values.{$field->key}.image"] = "{$label} must be a valid image.";

                    $messages["values.{$field->key}.mimes"] = "{$label} must be JPG, PNG, WEBP or GIF.";

                    $messages["values.{$field->key}.max"] = "{$label} must not be larger than 5 MB.";
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | LINK
            |--------------------------------------------------------------------------
            */

            if ($field->type === BlockField::TYPE_LINK) {
                if ($field->translatable) {
                    foreach ($locales as $locale => $properties) {
                        $language = $properties['native'] ?? strtoupper($locale);

                        $messages["values.{$field->key}.text.{$locale}.required"] = "{$label} text ({$language}) is required.";

                        $messages["values.{$field->key}.url.{$locale}.required"] = "{$label} URL ({$language}) is required.";
                    }
                } else {
                    $messages["values.{$field->key}.text.required"] = "{$label} text is required.";

                    $messages["values.{$field->key}.url.required"] = "{$label} URL is required.";
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | REPEATABLE
            |--------------------------------------------------------------------------
            */

            if ($field->repeatable) {
                $messages["values.{$field->key}.*.required"] = "{$label} is required.";

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | TRANSLATABLE
            |--------------------------------------------------------------------------
            */

            if ($field->translatable) {
                foreach ($locales as $locale => $properties) {
                    $language = $properties['native'] ?? strtoupper($locale);

                    $messages["values.{$field->key}.{$locale}.required"] = "{$label} ({$language}) is required.";
                }

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | NORMAL
            |--------------------------------------------------------------------------
            */

            $messages["values.{$field->key}.required"] = "{$label} is required.";
        }

        return $messages;
    }

    public function saveContent(): void
    {
        $this->validate();

        if (! $this->editingId) {
            return;
        }

        $block = $this->findBlock($this->editingId);

        DB::transaction(function () use ($block) {
            $block->load(['fields', 'fieldValues']);

            $block->update([
                'title' => $this->title,
                'show_title' => $this->show_title,
                'is_active' => $this->is_active,
                'is_repeatable' => $this->is_repeatable,
                'is_sidebar' => $this->is_sidebar,
            ]);

            // /////////////
            if ($this->is_repeatable) {
                BlockFieldValue::where('block_id', $block->id)->delete();

                foreach ($this->repeatableRows as $row) {
                    foreach ($block->fields as $field) {
                        $value = $this->repeatableValues[$row][$field->key] ?? $this->emptyValue($field);

                        BlockFieldValue::create([
                            'block_id' => $block->id,
                            'block_field_id' => $field->id,
                            'row' => $row,
                            'index' => 0,
                            'value' => $value,
                        ]);
                    }
                }
            } else {
                foreach ($block->fields as $field) {
                    $value = $this->values[$field->key] ?? $this->emptyValue($field);

                    if ($field->type === BlockField::TYPE_IMAGE) {
                        $oldValue = $block->fieldValues->firstWhere('block_field_id', $field->id)?->value;

                        /*
                         * Translatable Image
                         */
                        if ($field->isTranslatable()) {
                            $result = is_array($value) ? $value : [];

                            $oldResult = is_array($oldValue) ? $oldValue : [];

                            foreach ($this->locales() as $locale) {
                                $file = $result[$locale] ?? null;

                                if ($file instanceof TemporaryUploadedFile) {
                                    $result[$locale] = $this->upload($file, 'blocks', $oldResult[$locale] ?? null, $field->getDisk());
                                }
                            }

                            $value = $result;

                            /*
                             * Non-translatable Image
                             */
                        } elseif ($value instanceof TemporaryUploadedFile) {
                            $value = $this->upload($value, 'blocks', is_string($oldValue) ? $oldValue : null, $field->getDisk());
                        }
                    }

                    BlockFieldValue::updateOrCreate(
                        [
                            'block_id' => $block->id,
                            'block_field_id' => $field->id,
                            'row' => 0,
                            'index' => 0,
                        ],
                        [
                            'value' => $value,
                        ],
                    );
                }
            }
            // ///////////////

            /*
             * Sync pages once after all field values are saved.
             */
            $block->pages()->sync($this->pageIds);
        });

        /*
         * Reload saved values.
         */
        $this->loadBlockFields($block);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Block content saved successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Existing Block
    |--------------------------------------------------------------------------
    */

    public function edit(int $id): void
    {
        $block = $this->findBlock($id);

        $this->editingId = $block->id;

        /*
         * Title
         */
        $savedTitle = is_array($block->title) ? $block->title : [];

        $this->title = collect($this->locales())
            ->mapWithKeys(
                fn ($locale) => [
                    $locale => $savedTitle[$locale] ?? '',
                ],
            )
            ->all();

        /*
         * Type is immutable after creation.
         */
        $this->type = $block->type;

        $this->show_title = (bool) $block->show_title;

        $this->is_active = (bool) $block->is_active;

        $this->is_repeatable = (bool) $block->is_repeatable;
        $this->is_sidebar = (bool) $block->is_sidebar;

        /*
         * Selected pages
         */
        $this->pageIds = $block->pages()->pluck('pages.id')->map(fn ($id) => (int) $id)->toArray();

        /*
         * Load fields + values
         */
        $this->loadBlockFields($block);
    }

    /*
    |--------------------------------------------------------------------------
    | Load Block Fields + Values
    |--------------------------------------------------------------------------
    */

    protected function loadBlockFields(Block $block): void
    {
        $block->load(['fields', 'fieldValues']);

        $this->values = [];

        $this->repeatableValues = [];

        $this->repeatableRows = [0];

        if ($block->is_repeatable) {
            $this->repeatableValues = [];

            $rows = $block->fieldValues->groupBy('row');

            foreach ($rows as $row => $rowValues) {
                $row = (int) $row;

                $this->repeatableValues[$row] = [];

                foreach ($block->fields as $field) {
                    $storedValue = $rowValues->firstWhere(
                        'block_field_id',
                        $field->id
                    );

                    $this->repeatableValues[$row][$field->key] =
                        $storedValue?->value ?? $this->emptyValue($field);
                }
            }

            if (empty($this->repeatableValues)) {
                $this->repeatableValues = [
                    0 => $this->emptyRepeatableRow(),
                ];
            }

            $this->repeatableRows = array_map(
                'intval',
                array_keys($this->repeatableValues)
            );

            return;
        }

        foreach ($block->fields as $field) {
            $storedValue = $block->fieldValues->firstWhere('block_field_id', $field->id);

            $value = $storedValue?->value;

            /*
        |--------------------------------------------------------------------------
        | NUMBER
        |--------------------------------------------------------------------------
        */

            if ($field->type === BlockField::TYPE_NUMBER) {
                /*
                 * Translatable + Repeatable
                 */
                if ($field->isTranslatable() && $field->repeatable) {
                    $result = [];

                    foreach ($this->locales() as $locale) {
                        $items = $value[$locale] ?? [];

                        if (! is_array($items)) {
                            $items = [];
                        }

                        $result[$locale] = collect($items)
                            ->filter(fn ($item) => is_array($item))
                            ->map(
                                fn (array $item) => [
                                    'number' => $item['number'] ?? null,
                                    'prefix' => $item['prefix'] ?? '',
                                    'suffix' => $item['suffix'] ?? '',
                                ],
                            )
                            ->values()
                            ->all();
                    }

                    $this->values[$field->key] = $result;

                    continue;
                }

                /*
                 * Non-translatable + Repeatable
                 */
                if (! $field->isTranslatable() && $field->repeatable) {
                    $items = is_array($value) ? $value : [];

                    $this->values[$field->key] = collect($items)
                        ->filter(fn ($item) => is_array($item))
                        ->map(
                            fn (array $item) => [
                                'number' => $item['number'] ?? null,
                                'prefix' => $item['prefix'] ?? '',
                                'suffix' => $item['suffix'] ?? '',
                            ],
                        )
                        ->values()
                        ->all();

                    continue;
                }

                /*
                 * Translatable + Non-repeatable
                 */
                if ($field->isTranslatable()) {
                    $result = [];

                    foreach ($this->locales() as $locale) {
                        $item = $value[$locale] ?? [];

                        if (! is_array($item)) {
                            $item = [];
                        }

                        /*
                         * Old structure:
                         *
                         * [
                         *     0 => [
                         *         'number' => '22',
                         *         'prefix' => '111',
                         *         'suffix' => '333333',
                         *     ],
                         * ]
                         */
                        if (array_is_list($item) && isset($item[0]) && is_array($item[0])) {
                            $item = $item[0];
                        }

                        $result[$locale] = [
                            'number' => $item['number'] ?? null,
                            'prefix' => $item['prefix'] ?? '',
                            'suffix' => $item['suffix'] ?? '',
                        ];
                    }

                    $this->values[$field->key] = $result;

                    continue;
                }

                /*
                 * Non-translatable + Non-repeatable
                 */
                $item = is_array($value) ? $value : [];

                if (array_is_list($item) && isset($item[0]) && is_array($item[0])) {
                    $item = $item[0];
                }

                $this->values[$field->key] = [
                    'number' => $item['number'] ?? null,
                    'prefix' => $item['prefix'] ?? '',
                    'suffix' => $item['suffix'] ?? '',
                ];

                continue;
            }

            /*
        |--------------------------------------------------------------------------
        | OTHER FIELDS
        |--------------------------------------------------------------------------
        */

            $this->values[$field->key] = $value ?? $this->emptyValue($field);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Empty Field Value
    |--------------------------------------------------------------------------
    */

    protected function emptyValue(BlockField $field): mixed
    {
        /*
        |--------------------------------------------------------------------------
        | NUMBER
        |--------------------------------------------------------------------------
        */

        if ($field->type === BlockField::TYPE_NUMBER) {
            $item = [
                'prefix' => '',
                'number' => null,
                'suffix' => '',
            ];

            /*
             * Repeatable + Translatable
             *
             * Example:
             *
             * [
             *     'en' => [
             *         [
             *             'prefix' => '',
             *             'number' => null,
             *             'suffix' => '',
             *         ],
             *     ],
             *
             *     'ar' => [
             *         [
             *             'prefix' => '',
             *             'number' => null,
             *             'suffix' => '',
             *         ],
             *     ],
             * ]
             */
            if ($field->repeatable) {
                if ($field->isTranslatable()) {
                    return collect($this->locales())
                        ->mapWithKeys(
                            fn ($locale) => [
                                $locale => [],
                            ],
                        )
                        ->all();
                }

                return [];
            }

            /*
             * Translatable Number
             */
            if ($field->isTranslatable()) {
                return collect($this->locales())
                    ->mapWithKeys(
                        fn ($locale) => [
                            $locale => $item,
                        ],
                    )
                    ->all();
            }

            /*
             * Normal Number
             */
            return $item;
        }

        /*
        |--------------------------------------------------------------------------
        | REPEATER
        |--------------------------------------------------------------------------
        */

        if ($field->isRepeater()) {
            return [];
        }

        /*
        |--------------------------------------------------------------------------
        | LINK
        |--------------------------------------------------------------------------
        */

        if ($field->type === BlockField::TYPE_LINK) {
            $locales = $this->locales();

            /*
             * Translatable Link
             */
            if ($field->isTranslatable()) {
                return [
                    'text' => collect($locales)
                        ->mapWithKeys(
                            fn ($locale) => [
                                $locale => '',
                            ],
                        )
                        ->all(),

                    'url' => collect($locales)
                        ->mapWithKeys(
                            fn ($locale) => [
                                $locale => '',
                            ],
                        )
                        ->all(),

                    'target' => $field->settings['target'] ?? '_self',
                ];
            }

            /*
             * Normal Link
             */
            return [
                'text' => '',
                'url' => '',
                'target' => $field->settings['target'] ?? '_self',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSLATABLE NORMAL FIELD
        |--------------------------------------------------------------------------
        */

        if ($field->isTranslatable()) {
            return collect($this->locales())
                ->mapWithKeys(
                    fn ($locale) => [
                        $locale => '',
                    ],
                )
                ->all();
        }

        /*
        |--------------------------------------------------------------------------
        | NORMAL
        |--------------------------------------------------------------------------
        */

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Repeatable Field Values
    |--------------------------------------------------------------------------
    */

    public function addRepeatableBlockFieldValue(string $fieldKey): void
    {
        foreach ($this->locales() as $locale) {
            $current = $this->values[$fieldKey][$locale] ?? null;

            /*
             * Repeatable fields must ALWAYS be an array of rows.
             *
             * If an old/incorrect structure exists such as:
             *
             * [
             *     'prefix' => '',
             *     'number' => null,
             *     'suffix' => '',
             * ]
             *
             * discard it instead of mixing it with row indexes.
             */
            if (! is_array($current)) {
                $current = [];
            }

            /*
             * Detect non-row number structure.
             *
             * A valid repeatable number value contains numeric indexes:
             *
             * [
             *     0 => [
             *         'number' => 222,
             *         'prefix' => '1',
             *         'suffix' => '333',
             *     ],
             * ]
             */
            if (isset($current['number']) || isset($current['prefix']) || isset($current['suffix'])) {
                $current = [];
            }

            $this->values[$fieldKey][$locale] = array_values($current);

            $this->values[$fieldKey][$locale][] = [
                'number' => null,
                'prefix' => '',
                'suffix' => '',
            ];
        }
    }

    public function addBlockRepeatableFieldValue(string $fieldKey): void
    {
        $current = $this->values[$fieldKey] ?? [];

        if (! is_array($current)) {
            $current = [];
        }

        // For translatable text fields, each row is ['en' => '', 'ar' => '', ...]
        // For non-translatable, each row is a plain string
        $field = $this->block->fields()->where('key', $fieldKey)->first();

        if ($field && $field->translatable) {
            $row = [];
            foreach ($this->locales() as $locale) {
                $row[$locale] = '';
            }
            $current[] = $row;
        } else {
            $current[] = '';
        }

        $this->values[$fieldKey] = array_values($current);
    }

    public function removeBlockRepeatableFieldValue(string $fieldKey, int $index): void
    {
        if (! isset($this->values[$fieldKey]) || ! is_array($this->values[$fieldKey])) {
            return;
        }

        unset($this->values[$fieldKey][$index]);

        $this->values[$fieldKey] = array_values($this->values[$fieldKey]);
    }

    public function removeRepeatableBlockFieldValue(string $fieldKey, string $locale, int $index): void
    {
        if (! isset($this->values[$fieldKey][$locale]) || ! is_array($this->values[$fieldKey][$locale])) {
            return;
        }

        unset($this->values[$fieldKey][$locale][$index]);

        $this->values[$fieldKey][$locale] = array_values($this->values[$fieldKey][$locale]);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Fields From Definition
    |--------------------------------------------------------------------------
    */

    private function createFieldsFromDefinition(Block $block): void
    {
        $fields = BlockDefinitions::get($block->type);

        foreach ($fields as $order => $definition) {
            $block->fields()->create([
                'parent_id' => null,

                'key' => $definition['key'],

                'label' => $definition['label'],

                'type' => $definition['type'],

                'translatable' => $definition['translatable'] ?? false,

                'repeatable' => $definition['repeatable'] ?? false,

                'required' => $definition['required'] ?? false,

                'is_active' => true,

                'order' => $order + 1,

                'settings' => $definition['settings'] ?? [],

                'validation' => $definition['validation'] ?? null,

                'hint' => $definition['hint'] ?? null,
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Active
    |--------------------------------------------------------------------------
    */

    public function toggleActive(int $id): void
    {
        $block = $this->findBlock($id);

        $block->update([
            'is_active' => ! $block->is_active,
        ]);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Status updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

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

        $this->findBlock($this->deletingId)->delete();

        $this->deletingId = null;

        Flux::modal('confirm-delete')->close();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Block deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel
    |--------------------------------------------------------------------------
    */

    public function cancelForm(): void
    {
        $this->resetForm();
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Block File
    |--------------------------------------------------------------------------
    */

    public function removeBlockFile(string $fieldKey, ?string $locale = null): void
    {
        if (! $this->editingId) {
            return;
        }

        $block = $this->findBlock($this->editingId);

        $field = $block->fields->firstWhere('key', $fieldKey);

        if (! $field || $field->type !== BlockField::TYPE_IMAGE) {
            return;
        }

        $storedValue = $block->fieldValues()->where('block_field_id', $field->id)->first();

        if (! $storedValue) {
            return;
        }

        $value = $storedValue->value;

        /*
         * Translatable image
         */
        if ($field->isTranslatable()) {
            if ($locale === null) {
                return;
            }

            $oldFile = data_get($value, $locale);

            if ($oldFile) {
                $this->deleteFile($oldFile, $field->getDisk());
            }

            data_set($value, $locale, null);
        } /*
         * Normal image
         */ else {
            $oldFile = is_string($value) ? $value : null;

            if ($oldFile) {
                $this->deleteFile($oldFile, $field->getDisk());
            }

            $value = null;
        }

        $storedValue->update([
            'value' => $value,
        ]);

        data_set($this->values, $locale !== null ? "{$fieldKey}.{$locale}" : $fieldKey, null);
    }

    /*
    |--------------------------------------------------------------------------
    | Existing Image
    |--------------------------------------------------------------------------
    */

    protected function getExistingImage(BlockField $field, ?string $locale = null): ?string
    {
        $block = $this->findBlock($this->editingId);

        $storedValue = $block->fieldValues()->where('block_field_id', $field->id)->first();

        if (! $storedValue) {
            return null;
        }

        $value = $storedValue->value;

        if ($field->isTranslatable()) {
            return data_get($value, $locale);
        }

        return is_string($value) ? $value : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Process Image Value
    |--------------------------------------------------------------------------
    */

    protected function processImageValue(mixed $value, BlockField $field): mixed
    {
        $disk = $field->getDisk();

        $dir = 'blocks';

        /*
         * Translatable image
         */
        if ($field->isTranslatable()) {
            $result = is_array($value) ? $value : [];

            foreach ($this->locales() as $locale) {
                $newFile = $result[$locale] ?? null;

                if ($newFile instanceof TemporaryUploadedFile) {
                    $oldFile = $this->getExistingImage($field, $locale);

                    $result[$locale] = $this->upload($newFile, $dir, $oldFile, $disk);
                }
            }

            return $result;
        }

        /*
         * Normal image
         */
        if ($value instanceof TemporaryUploadedFile) {
            $oldFile = $this->getExistingImage($field);

            return $this->upload($value, $dir, $oldFile, $disk);
        }

        return $value;
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {

        $fields = collect();

        if ($this->editingId) {
            $block = Block::with('fields')->find($this->editingId);
            $this->authorizeAction('edit');
            $fields = $block?->fields ?? collect();
        }

        return view('livewire.admin.cms.blocks.block-manager', compact('fields'));
    }
}
