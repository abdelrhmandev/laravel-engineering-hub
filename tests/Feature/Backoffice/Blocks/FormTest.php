<?php

use App\Livewire\Admin\CMS\Blocks\BlockEditor;
use App\Models\Block;
use App\Models\BlockField;
use Livewire\Livewire;

function createBlockForEditorFormTest(array $attributes = []): Block
{
    return Block::create(array_merge([
        'title' => [
            'en' => 'Test Block',
            'ar' => 'بلوك تجريبي',
        ],
        'type' => 'simple',
        'is_active' => true,
        'is_repeatable' => false,
    ], $attributes));
}

function createBlockFieldForEditorTest(
    Block $block,
    array $attributes = []
): BlockField {
    return BlockField::create(array_merge([
        'block_id' => $block->id,
        'parent_id' => null,
        'key' => 'heading',
        'label' => 'Heading',
        'type' => 'text',
        'translatable' => false,
        'repeatable' => false,
        'required' => false,
        'settings' => [],
        'order' => 1,
    ], $attributes));
}

describe('Blocks Form', function () {
    it('saves a new text field', function () {
        $block = createBlockForEditorFormTest();

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', 'heading')
            ->set('f_label', 'Heading')
            ->set('f_type', 'text')
            ->set('f_translatable', true)
            ->set('f_required', true)
            ->call('saveField')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('block_fields', [
            'block_id' => $block->id,
            'parent_id' => null,
            'key' => 'heading',
            'label' => 'Heading',
            'type' => 'text',
            'translatable' => true,
            'required' => true,
            'order' => 1,
        ]);
    });

    it('validates required field key and label', function () {
        $block = createBlockForEditorFormTest();

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', '')
            ->set('f_label', '')
            ->set('f_type', 'text')
            ->call('saveField')
            ->assertHasErrors([
                'f_key' => 'required',
                'f_label' => 'required',
            ]);

        expect($block->fields()->count())->toBe(0);
    });

    it('rejects an invalid field key', function () {
        $block = createBlockForEditorFormTest();

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', 'invalid key!')
            ->set('f_label', 'Heading')
            ->set('f_type', 'text')
            ->call('saveField')
            ->assertHasErrors(['f_key']);

        expect($block->fields()->count())->toBe(0);
    });

    it('rejects an unsupported field type', function () {
        $block = createBlockForEditorFormTest();

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', 'heading')
            ->set('f_label', 'Heading')
            ->set('f_type', 'unsupported')
            ->call('saveField')
            ->assertHasErrors(['f_type']);

        expect($block->fields()->count())->toBe(0);
    });

    it('updates an existing field instead of creating a duplicate', function () {
        $block = createBlockForEditorFormTest();

        $field = createBlockFieldForEditorTest($block);

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('activeFieldId', $field->id)
            ->set('f_key', 'main_heading')
            ->set('f_label', 'Main Heading')
            ->set('f_type', 'text')
            ->set('f_translatable', true)
            ->call('saveField')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('block_fields', [
            'id' => $field->id,
            'block_id' => $block->id,
            'key' => 'main_heading',
            'label' => 'Main Heading',
            'type' => 'text',
            'translatable' => true,
        ]);

        expect($block->fields()->count())->toBe(1);
    });

    it('loads an existing field into the edit form', function () {
        $block = createBlockForEditorFormTest();

        $field = createBlockFieldForEditorTest($block, [
            'key' => 'main_title',
            'label' => 'Main Title',
            'type' => 'text',
            'translatable' => true,
            'required' => true,
            'settings' => [
                'max_length' => 150,
                'placeholder' => 'Enter title',
            ],
        ]);

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->call('editField', $field->id)
            ->assertSet('activeFieldId', $field->id)
            ->assertSet('f_key', 'main_title')
            ->assertSet('f_label', 'Main Title')
            ->assertSet('f_type', 'text')
            ->assertSet('f_translatable', true)
            ->assertSet('f_required', true)
            ->assertSet('showFieldForm', true);
    });

    it('saves select options', function () {
        $block = createBlockForEditorFormTest();

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', 'layout')
            ->set('f_label', 'Layout')
            ->set('f_type', 'select')
            ->set('selectOptions', [
                [
                    'value' => 'wide',
                    'label' => 'Wide',
                ],
                [
                    'value' => 'boxed',
                    'label' => 'Boxed',
                ],
            ])
            ->call('saveField')
            ->assertHasNoErrors();

        $field = $block->fields()
            ->where('key', 'layout')
            ->firstOrFail();

        expect($field->settings['options'])->toMatchArray([
            [
                'value' => 'wide',
                'label' => 'Wide',
            ],
            [
                'value' => 'boxed',
                'label' => 'Boxed',
            ],
        ]);
    });

    it('requires at least one option for a select field', function () {
        $block = createBlockForEditorFormTest();

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', 'layout')
            ->set('f_label', 'Layout')
            ->set('f_type', 'select')
            ->set('selectOptions', [])
            ->call('saveField')
            ->assertHasErrors(['selectOptions']);

        expect($block->fields()->count())->toBe(0);
    });

    it('assigns the next order to a new field', function () {
        $block = createBlockForEditorFormTest();

        createBlockFieldForEditorTest($block, [
            'key' => 'first_field',
            'order' => 1,
        ]);

        createBlockFieldForEditorTest($block, [
            'key' => 'second_field',
            'order' => 2,
        ]);

        Livewire::test(BlockEditor::class, ['block' => $block])
            ->set('f_key', 'third_field')
            ->set('f_label', 'Third Field')
            ->set('f_type', 'text')
            ->call('saveField')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('block_fields', [
            'block_id' => $block->id,
            'key' => 'third_field',
            'order' => 3,
        ]);
    });
});
