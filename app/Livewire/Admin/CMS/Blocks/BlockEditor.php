<?php

namespace App\Livewire\Admin\CMS\Blocks;

use App\Models\Block;
use App\Models\BlockField;
use App\Support\ModuleRegistry;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin.app')]
#[Title('Block Editor')]
class BlockEditor extends Component
{
    public Block $block;

    public ?int $activeFieldId = null;

    public ?int $deletingFieldId = null;

    public bool $showFieldForm = false;

    public bool $showAddPanel = false;

    // -------------------------------------------------
    // Field form
    // -------------------------------------------------

    public string $f_key = '';

    public string $f_label = '';

    public string $f_type = 'text';

    public bool $f_translatable = false;

    public bool $f_repeatable = false;

    public bool $f_required = false;

    public array $f_settings = [];

    // -------------------------------------------------
    // Relation
    // -------------------------------------------------

    public array $relation = [
        'module' => '',
        'value_field' => 'id',
        'display_field' => 'name',
        'limit' => 6,
        'order_direction' => 'desc',
    ];

    public array $modules = [];

    // -------------------------------------------------
    // Select
    // -------------------------------------------------

    public array $selectOptions = [];

    // -------------------------------------------------
    // Repeater
    // -------------------------------------------------

    public array $repeaterFields = [];

    // -------------------------------------------------
    // Field types
    // -------------------------------------------------

    public array $fieldTypes = [
        'text' => [
            'label' => 'Text',
            'icon' => 'bars-2',
        ],

        'textarea' => [
            'label' => 'Textarea',
            'icon' => 'bars-3',
        ],

        'richtext' => [
            'label' => 'Rich Text',
            'icon' => 'document-text',
        ],

        'image' => [
            'label' => 'Image',
            'icon' => 'photo',
        ],

        'icon' => [
            'label' => 'Icon',
            'icon' => 'clipboard-document',
        ],

        'file' => [
            'label' => 'File',
            'icon' => 'paper-clip',
        ],

        'number' => [
            'label' => 'Number',
            'icon' => 'hashtag',
        ],

        'select' => [
            'label' => 'Select',
            'icon' => 'chevron-up-down',
        ],

        'color' => [
            'label' => 'Color',
            'icon' => 'swatch',
        ],

        'relation' => [
            'label' => 'Relation',
            'icon' => 'arrow-trending-up',
        ],

        'button' => [
            'label' => 'Button',
            'icon' => 'cursor-arrow-rays',
        ],

        'link' => [
            'label' => 'Link',
            'icon' => 'link',
        ],

        'custom-html' => [
            'label' => 'Custom HTML',
            'icon' => 'code-bracket',
        ],
    ];

    // -------------------------------------------------
    // Icons
    // -------------------------------------------------

    public string $iconSearch = '';

    public function getIconsProperty()
    {
        return ['bars-3', 'home', 'users', 'cog-6-tooth', 'document-text', 'folder', 'chart-bar', 'bell', 'tag', 'photo', 'video-camera', 'heart', 'star', 'magnifying-glass', 'shopping-cart'];
    }

    public function getFilteredIconsProperty()
    {
        return collect($this->icons)->filter(fn ($icon) => str_contains(strtolower($icon), strtolower($this->iconSearch)))->values();
    }

    // -------------------------------------------------
    // Validation
    // -------------------------------------------------

    protected function rules(): array
    {
        $typeList = implode(',', array_keys($this->fieldTypes));

        $rules = [
            'f_key' => 'required|string|alpha_dash|max:100',
            'f_label' => 'required|string|max:255',
            'f_type' => "required|in:{$typeList}",
            'f_translatable' => 'boolean',
            'f_repeatable' => 'boolean',
            'f_required' => 'boolean',
        ];

        /*
        |--------------------------------------------------------------------------
        | Select
        |--------------------------------------------------------------------------
        */

        if ($this->f_type === 'select') {
            $rules['selectOptions'] = 'array|min:1';
            $rules['selectOptions.*.value'] = 'required|string|max:255';
            $rules['selectOptions.*.label'] = 'required|string|max:255';
        }

        /*
        |--------------------------------------------------------------------------
        | Repeater
        |--------------------------------------------------------------------------
        */

        if ($this->f_type === 'repeater') {
            $rules['repeaterFields'] = 'array|min:1';

            $rules['repeaterFields.*.key'] = ['required', 'string', 'alpha_dash', 'max:100'];

            $rules['repeaterFields.*.label'] = ['required', 'string', 'max:255'];

            $rules['repeaterFields.*.type'] = ['required', 'in:text,textarea,richtext,icon,image,file,number,select,color,relation'];
        }

        /*
        |--------------------------------------------------------------------------
        | Relation
        |--------------------------------------------------------------------------
        */
        if ($this->f_type === 'relation') {
            $rules['relation.module'] = 'required|string';
            $rules['relation.display_field'] = 'required|string';
            $rules['relation.order_direction'] = 'required|in:asc,desc';
        }

        return $rules;
    }

    // -------------------------------------------------
    // Add field
    // -------------------------------------------------

    public function openAddPanel(): void
    {
        $this->resetFieldForm();

        $this->showAddPanel = true;
        $this->showFieldForm = false;
        $this->activeFieldId = null;
    }

    public function selectType(string $type): void
    {
        if (! array_key_exists($type, $this->fieldTypes)) {
            return;
        }

        $this->resetFieldForm();

        $this->f_type = $type;

        /*
        |--------------------------------------------------------------------------
        | Type defaults
        |--------------------------------------------------------------------------
        */

        $this->f_settings = match ($type) {
            'button', 'link' => [
                'target' => '_self',
            ],

            'custom-html' => [
                'allowed' => true,
            ],

            default => [],
        };

        $this->showAddPanel = false;
        $this->showFieldForm = true;
    }

    // -------------------------------------------------
    // Edit
    // -------------------------------------------------

    public function editField(int $id): void
    {
        $field = BlockField::with('children')->findOrFail($id);

        $this->activeFieldId = $field->id;

        $this->f_key = $field->key;
        $this->f_label = $field->label;
        $this->f_type = $field->type;

        $this->f_translatable = (bool) $field->translatable;
        $this->f_required = (bool) $field->required;

        $this->f_repeatable = (bool) $field->repeatable;

        $this->f_settings = $field->settings ?? [];

        /*
        |--------------------------------------------------------------------------
        | Relation
        |--------------------------------------------------------------------------
        */

        $this->relation = $this->defaultRelation();

        if ($this->f_type === 'relation') {
            $savedRelation = data_get($this->f_settings, 'relation', []);

            if (is_array($savedRelation)) {
                $this->relation = array_replace($this->defaultRelation(), $savedRelation);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Select
        |--------------------------------------------------------------------------
        */

        $this->selectOptions = $field->getOptions();

        /*
        |--------------------------------------------------------------------------
        | Repeater
        |--------------------------------------------------------------------------
        */

        $this->repeaterFields = $field->children
            ->sortBy('order')
            ->map(function (BlockField $child) {
                $settings = $child->settings ?? [];

                return [
                    'id' => $child->id,
                    'key' => $child->key,
                    'label' => $child->label,
                    'type' => $child->type,

                    'translatable' => (bool) $child->translatable,

                    'relation' => $child->type === 'relation' ? array_replace($this->defaultRelation(), data_get($settings, 'relation', [])) : $this->defaultRelation(),
                ];
            })
            ->values()
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Relation modules
        |--------------------------------------------------------------------------
        */

        if ($this->f_type === 'relation') {
            $this->modules = ModuleRegistry::all();
        }

        $this->showFieldForm = true;
        $this->showAddPanel = false;
    }

    // -------------------------------------------------
    // Save
    // -------------------------------------------------

    public function saveField(): void
    {
        $this->validate();

        if ($this->block->is_repeatable) {
            $this->f_repeatable = false;
        }
        $settings = $this->buildSettings();

        $order = $this->resolveOrder();

        $translatable = $this->f_translatable;

        if (in_array($this->f_type, ['number', 'color', 'repeater'], true)) {
            $translatable = false;
        }

        $field = BlockField::updateOrCreate(
            [
                'id' => $this->activeFieldId,
            ],
            [
                'block_id' => $this->block->id,
                'parent_id' => null,
                'key' => $this->f_key,
                'label' => $this->f_label,
                'type' => $this->f_type,
                'translatable' => $translatable,
                'repeatable' => $this->f_repeatable,
                'required' => $this->f_required,
                'settings' => $settings,
                'order' => $order,
            ],
        );

        /*
        |--------------------------------------------------------------------------
        | Repeater children
        |--------------------------------------------------------------------------
        */

        if ($this->f_type === 'repeater') {
            $this->saveRepeaterChildren($field);
        } else {
            /*
            |--------------------------------------------------------------------------
            | If field was previously a repeater,
            | remove old children.
            |--------------------------------------------------------------------------
            */

            $field->children()->delete();
        }

        $this->block->refresh();

        $this->closeFieldForm();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Field saved successfully.');
    }

    // -------------------------------------------------
    // Save repeater children
    // -------------------------------------------------

    private function saveRepeaterChildren(BlockField $parent): void
    {
        $existingIds = collect($this->repeaterFields)->pluck('id')->filter()->values();

        $parent->children()->whereNotIn('id', $existingIds)->delete();

        foreach ($this->repeaterFields as $order => $sub) {
            $child = ! empty($sub['id']) ? BlockField::findOrFail($sub['id']) : new BlockField;

            $settings = [];

            if (($sub['type'] ?? '') === 'relation') {
                $settings = [
                    'relation' => array_replace($this->defaultRelation(), $sub['relation'] ?? []),
                ];
            }

            $child->block_id = $this->block->id;
            $child->parent_id = $parent->id;

            $child->key = $sub['key'];
            $child->label = $sub['label'];
            $child->type = $sub['type'];

            $child->translatable = $sub['translatable'] ?? false;
            $child->required = false;

            $child->settings = $settings;
            $child->order = $order + 1;

            $child->save();
        }
    }

    // -------------------------------------------------
    // Delete
    // -------------------------------------------------

    public function confirmDeleteField(int $id): void
    {
        $this->deletingFieldId = $id;

        Flux::modal('confirm-delete-field')->show();
    }

    public function deleteField(): void
    {
        if (! $this->deletingFieldId) {
            return;
        }

        $field = BlockField::findOrFail($this->deletingFieldId);

        $field->delete();

        $this->block->refresh();

        if ($this->activeFieldId === $this->deletingFieldId) {
            $this->closeFieldForm();
        }

        $this->deletingFieldId = null;

        Flux::modal('confirm-delete-field')->close();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Field deleted successfully.');
    }

    // -------------------------------------------------
    // Reorder
    // -------------------------------------------------

    #[On('fields-reordered')]
    public function reorderFields(array $order): void
    {
        foreach ($order as $position => $fieldId) {
            BlockField::where('id', $fieldId)
                ->where('block_id', $this->block->id)
                ->update([
                    'order' => $position + 1,
                ]);
        }

        $this->block->refresh();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Fields reordered successfully.');
    }

    // -------------------------------------------------
    // Select options
    // -------------------------------------------------

    public function addOption(): void
    {
        $this->selectOptions[] = [
            'value' => '',
            'label' => '',
        ];
    }

    public function removeOption(int $index): void
    {
        if (isset($this->selectOptions[$index])) {
            array_splice($this->selectOptions, $index, 1);
        }
    }

    // -------------------------------------------------
    // Repeater
    // -------------------------------------------------

    public function addRepeaterField(): void
    {
        $this->repeaterFields[] = [
            'id' => null,
            'key' => '',
            'label' => '',
            'type' => 'text',
            'translatable' => false,
            'relation' => $this->defaultRelation(),
        ];
    }

    public function addTitleIconRow(): void
    {
        $this->repeaterFields[] = [
            'id' => null,
            'key' => 'title',
            'label' => 'Title',
            'type' => 'text',
            'translatable' => true,
            'relation' => $this->defaultRelation(),
        ];

        $this->repeaterFields[] = [
            'id' => null,
            'key' => 'icon',
            'label' => 'Icon',
            'type' => 'image',
            'translatable' => false,
            'relation' => $this->defaultRelation(),
        ];
    }

    public function removeRepeaterField(int $index): void
    {
        if (isset($this->repeaterFields[$index])) {
            array_splice($this->repeaterFields, $index, 1);
        }
    }

    // -------------------------------------------------
    // Relation
    // -------------------------------------------------

    private function defaultRelation(): array
    {
        return [
            'module' => '',
            'relationship' => 'belongsTo',
            'value_field' => 'id',
            'display_field' => 'name',
            'multiple' => false,
            'limit' => 6,
            'order_by' => 'created_at',
            'order_direction' => 'desc',
        ];
    }

    // -------------------------------------------------
    // Order
    // -------------------------------------------------

    private function resolveOrder(): int
    {
        if ($this->activeFieldId) {
            return (int) BlockField::where('id', $this->activeFieldId)->value('order');
        }

        return (int) $this->block->fields()->whereNull('parent_id')->max('order') + 1;
    }

    // -------------------------------------------------
    // Build settings
    // -------------------------------------------------

    private function buildSettings(): array
    {
        return match ($this->f_type) {
            'text', 'textarea', 'richtext' => [
                'max_length' => (int) ($this->f_settings['max_length'] ?? 255),

                'placeholder' => $this->f_settings['placeholder'] ?? '',
            ],

            'image', 'file' => [
                'disk' => $this->f_settings['disk'] ?? 'public',

                'max_size' => (int) ($this->f_settings['max_size'] ?? 2048),
            ],

            'icon' => [
                'disk' => $this->f_settings['disk'] ?? 'public',

                'max_size' => (int) ($this->f_settings['max_size'] ?? 2048),
            ],

            'select' => [
                'options' => $this->selectOptions,

                'multiple' => (bool) ($this->f_settings['multiple'] ?? false),
            ],

            'color' => [
                'format' => $this->f_settings['format'] ?? 'hex',
            ],

            'number' => [
                'min' => $this->f_settings['min'] ?? null,
                'max' => $this->f_settings['max'] ?? null,
                'step' => $this->f_settings['step'] ?? 1,
                'prefix' => $this->f_settings['prefix'] ?? '',
                'suffix' => $this->f_settings['suffix'] ?? '',
            ],
            'button' => [
                'url' => $this->f_settings['url'] ?? '',
                'target' => $this->f_settings['target'] ?? '_self',
            ],

            'link' => [
                'url' => $this->f_settings['url'] ?? '',
                'target' => $this->f_settings['target'] ?? '_self',
            ],

            'custom-html' => [
                'allowed' => true,
            ],

            'relation' => [
                'relation' => array_replace($this->defaultRelation(), $this->relation),
            ],

            'repeater' => [],

            default => [],
        };
    }

    // -------------------------------------------------
    // Reset
    // -------------------------------------------------

    private function resetFieldForm(): void
    {
        $this->activeFieldId = null;

        $this->f_key = '';
        $this->f_label = '';

        $this->f_type = 'text';

        $this->f_translatable = false;
        $this->f_required = false;

        $this->f_settings = [];

        $this->selectOptions = [];

        $this->repeaterFields = [];

        $this->relation = $this->defaultRelation();

        $this->iconSearch = '';
    }

    public function closeFieldForm(): void
    {
        $this->showFieldForm = false;
        $this->showAddPanel = false;

        $this->resetFieldForm();
    }

    // -------------------------------------------------
    // Render
    // -------------------------------------------------

    public function render()
    {
        if ($this->f_type === 'relation') {
            $this->modules = ModuleRegistry::all();
        }

        return view('livewire.admin.cms.blocks.block-editor');
    }
}
