<?php

use App\Livewire\Admin\CMS\Blocks\BlockList;
use App\Models\Block;
use Livewire\Livewire;

function createBlockForListTest(array $attributes = []): Block
{
    return Block::create(array_merge([
        'title' => [
            'en' => 'Test Block',
            'ar' => 'بلوك تجريبي',
        ],
        'type' => 'simple',
        'is_active' => true,
    ], $attributes));
}

describe('Blocks List', function () {
    it('renders the blocks list for an authorized admin', function () {
        actingAsAdmin(['blocks.index']);

        createBlockForListTest();

        Livewire::test(BlockList::class)
            ->assertOk();
    });

    it('searches blocks by localized title', function () {
        actingAsAdmin(['blocks.index']);

        createBlockForListTest([
            'title' => [
                'en' => 'Homepage Hero',
                'ar' => 'القسم الرئيسي',
            ],
        ]);

        createBlockForListTest([
            'title' => [
                'en' => 'Footer Links',
                'ar' => 'روابط الفوتر',
            ],
        ]);

        Livewire::test(BlockList::class)
            ->set('search', 'Homepage Hero')
            ->assertSee('Homepage Hero')
            ->assertDontSee('Footer Links');
    });

    it('toggles a block active status', function () {
        actingAsAdmin(['blocks.index']);

        $block = createBlockForListTest([
            'is_active' => true,
        ]);

        Livewire::test(BlockList::class)
            ->call('toggleActive', $block->id)
            ->assertOk();

        expect((bool) $block->fresh()->is_active)->toBeFalse();
    });

    it('sets the deleting id when confirming deletion', function () {
        actingAsAdmin(['blocks.index', 'blocks.delete']);

        $block = createBlockForListTest();

        Livewire::test(BlockList::class)
            ->call('confirmDelete', $block->id)
            ->assertSet('deletingId', $block->id);
    });

    it('deletes a block when deletion is confirmed', function () {
        actingAsAdmin(['blocks.index', 'blocks.delete']);

        $block = createBlockForListTest();

        Livewire::test(BlockList::class)
            ->set('deletingId', $block->id)
            ->call('delete')
            ->assertSet('deletingId', null);

        expect(Block::find($block->id))->toBeNull();
    });

    it('does not delete a block when no deleting id is set', function () {
        actingAsAdmin(['blocks.index', 'blocks.delete']);

        $block = createBlockForListTest();

        Livewire::test(BlockList::class)
            ->call('delete')
            ->assertSet('deletingId', null);

        expect(Block::find($block->id))->not->toBeNull();
    });

    it('rejects access without index permission', function () {
        actingAsAdmin([]);

        Livewire::test(BlockList::class)
            ->assertForbidden();
    });
});
