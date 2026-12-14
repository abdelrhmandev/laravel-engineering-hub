<?php

use App\Livewire\Admin\CMS\Pages\PageForm;
use App\Models\Block;
use App\Models\Page;
use App\Models\PageTranslation;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

function createPageForFormTest(array $attributes = []): Page
{
    $page = Page::create(array_merge([
        'is_active' => true,
        'show_in_home' => false,
        'template' => 'simple',
    ], $attributes));

    foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $locale) {
        PageTranslation::create([
            'page_id' => $page->id,
            'locale' => $locale,
            'title' => "Original Title {$locale}",
            'slug' => "original-title-{$locale}-{$page->id}",
            'description' => "Original description {$locale}",
            'sub_title' => "Original subtitle {$locale}",
        ]);
    }

    return $page;
}

function validPageFormTranslations(string $prefix): array
{
    $translations = [];

    foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $locale) {
        $translations[$locale] = [
            'title' => "{$prefix} {$locale}",
            'slug' => strtolower(str_replace(' ', '-', "{$prefix}-{$locale}")),
            'description' => "Description {$prefix} {$locale}",
            'sub_title' => "Subtitle {$prefix} {$locale}",
        ];
    }

    return $translations;
}

function createBlockForPageFormTest(array $attributes = []): Block
{
    return Block::create(array_merge([
        'title' => 'Test Block',
        'type' => 'simple',
    ], $attributes));
}

describe('Pages Form', function () {
    it('renders the create page form for an authorized admin', function () {
        actingAsAdmin(['pages.create']);

        Livewire::test(PageForm::class)
            ->assertOk();
    });

    it('creates a page with translations', function () {
        actingAsAdmin(['pages.create']);

        $translations = validPageFormTranslations('New Page');

        Livewire::test(PageForm::class)
            ->set('translations', $translations)
            ->set('is_active', true)
            ->set('show_in_home', false)
            ->set('template', 'simple')
            ->set('parent_id', null)
            ->set('canonicalUrl', null)
            ->set('noIndex', false)
            ->set('noFollow', false)
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::query()->latest('id')->first();

        expect($page)->not->toBeNull();

        foreach ($translations as $locale => $translation) {
            $this->assertDatabaseHas('page_translations', [
                'page_id' => $page->id,
                'locale' => $locale,
                'title' => $translation['title'],
                'slug' => $translation['slug'],
            ]);
        }

        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'is_active' => true,
            'show_in_home' => false,
            'template' => 'simple',
        ]);
    });

    it('loads existing page data for editing', function () {
        actingAsAdmin(['pages.edit']);

        $page = createPageForFormTest();

        $component = Livewire::test(PageForm::class, [
            'page' => $page,
        ]);

        $component
            ->assertOk()
            ->assertSet('Id', $page->id)
            ->assertSet('is_active', true)
            ->assertSet('show_in_home', false);

        foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $locale) {
            $component->assertSet(
                "translations.{$locale}.title",
                "Original Title {$locale}"
            );
        }
    });

    it('updates an existing page without creating a duplicate', function () {
        actingAsAdmin(['pages.edit']);

        $page = createPageForFormTest();
        $originalPageCount = Page::count();

        $translations = [];

        foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $locale) {
            $translations[$locale] = [
                'title' => "Updated Title {$locale}",
                'slug' => "original-title-{$locale}-{$page->id}",
                'description' => "Updated description {$locale}",
                'sub_title' => "Updated subtitle {$locale}",
            ];
        }

        Livewire::test(PageForm::class, [
            'page' => $page,
        ])
            ->set('translations', $translations)
            ->set('is_active', false)
            ->set('show_in_home', true)
            ->set('template', 'simple')
            ->set('canonicalUrl', null)
            ->set('noIndex', false)
            ->set('noFollow', false)
            ->call('save')
            ->assertHasNoErrors();

        expect(Page::count())->toBe($originalPageCount);

        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'is_active' => false,
            'show_in_home' => true,
        ]);

        foreach ($translations as $locale => $translation) {
            $this->assertDatabaseHas('page_translations', [
                'page_id' => $page->id,
                'locale' => $locale,
                'title' => $translation['title'],
            ]);
        }
    });

    it('saves selected blocks in the requested order when creating a page', function () {
        actingAsAdmin(['pages.create']);

        $firstBlock = createBlockForPageFormTest([
            'title' => 'First Block',
        ]);

        $secondBlock = createBlockForPageFormTest([
            'title' => 'Second Block',
        ]);

        Livewire::test(PageForm::class)
            ->set('translations', validPageFormTranslations('Blocks Page'))
            ->set('template', 'simple')
            ->set('selectedBlocks', [$secondBlock->id, $firstBlock->id])
            ->set('blockOrder', [$secondBlock->id, $firstBlock->id])
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::query()->latest('id')->firstOrFail();

        $this->assertDatabaseHas('page_block', [
            'page_id' => $page->id,
            'block_id' => $secondBlock->id,
            'order' => 1,
            'is_visible' => true,
        ]);

        $this->assertDatabaseHas('page_block', [
            'page_id' => $page->id,
            'block_id' => $firstBlock->id,
            'order' => 2,
            'is_visible' => true,
        ]);
    });

    it('adds selected blocks missing from block order to the end', function () {
        actingAsAdmin(['pages.create']);

        $firstBlock = createBlockForPageFormTest([
            'title' => 'First Block',
        ]);

        $secondBlock = createBlockForPageFormTest([
            'title' => 'Second Block',
        ]);

        Livewire::test(PageForm::class)
            ->set('translations', validPageFormTranslations('Incomplete Order Page'))
            ->set('template', 'simple')
            ->set('selectedBlocks', [$firstBlock->id, $secondBlock->id])
            ->set('blockOrder', [$secondBlock->id])
            ->call('save')
            ->assertHasNoErrors();

        $page = Page::query()->latest('id')->firstOrFail();

        $this->assertDatabaseHas('page_block', [
            'page_id' => $page->id,
            'block_id' => $secondBlock->id,
            'order' => 1,
        ]);

        $this->assertDatabaseHas('page_block', [
            'page_id' => $page->id,
            'block_id' => $firstBlock->id,
            'order' => 2,
        ]);
    });

    it('removes blocks that are no longer selected when updating a page', function () {
        actingAsAdmin(['pages.edit']);

        $page = createPageForFormTest();

        $firstBlock = createBlockForPageFormTest([
            'title' => 'First Block',
        ]);

        $secondBlock = createBlockForPageFormTest([
            'title' => 'Second Block',
        ]);

        DB::table('page_block')->insert([
            [
                'page_id' => $page->id,
                'block_id' => $firstBlock->id,
                'order' => 1,
                'is_visible' => true,
                'anchor' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'page_id' => $page->id,
                'block_id' => $secondBlock->id,
                'order' => 2,
                'is_visible' => true,
                'anchor' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Livewire::test(PageForm::class, [
            'page' => $page,
        ])
            ->set('selectedBlocks', [$secondBlock->id])
            ->set('blockOrder', [$secondBlock->id])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('page_block', [
            'page_id' => $page->id,
            'block_id' => $firstBlock->id,
        ]);

        $this->assertDatabaseHas('page_block', [
            'page_id' => $page->id,
            'block_id' => $secondBlock->id,
            'order' => 1,
        ]);
    });

    it('removes all block relationships when saving a page without selected blocks', function () {
        actingAsAdmin(['pages.edit']);

        $page = createPageForFormTest();
        $block = createBlockForPageFormTest();

        DB::table('page_block')->insert([
            'page_id' => $page->id,
            'block_id' => $block->id,
            'order' => 1,
            'is_visible' => true,
            'anchor' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Livewire::test(PageForm::class, [
            'page' => $page,
        ])
            ->set('selectedBlocks', [])
            ->set('blockOrder', [])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('page_block', [
            'page_id' => $page->id,
            'block_id' => $block->id,
        ]);
    });

    it('loads selected blocks in database order when editing a page', function () {
        actingAsAdmin(['pages.edit']);

        $page = createPageForFormTest();

        $firstBlock = createBlockForPageFormTest([
            'title' => 'First Block',
        ]);

        $secondBlock = createBlockForPageFormTest([
            'title' => 'Second Block',
        ]);

        // Insert in reverse order to verify sorting by the order column.
        DB::table('page_block')->insert([
            [
                'page_id' => $page->id,
                'block_id' => $secondBlock->id,
                'order' => 2,
                'is_visible' => true,
                'anchor' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'page_id' => $page->id,
                'block_id' => $firstBlock->id,
                'order' => 1,
                'is_visible' => true,
                'anchor' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Livewire::test(PageForm::class, [
            'page' => $page,
        ])
            ->assertOk()
            ->assertSet('selectedBlocks', [
                $firstBlock->id,
                $secondBlock->id,
            ])
            ->assertSet('blockOrder', [
                $firstBlock->id,
                $secondBlock->id,
            ]);
    });

    it('rejects selected block ids that do not exist', function () {
        actingAsAdmin(['pages.create']);

        $originalPageCount = Page::count();
        $missingBlockId = ((int) Block::query()->max('id')) + 100;

        Livewire::test(PageForm::class)
            ->set('translations', validPageFormTranslations('Invalid Block Page'))
            ->set('template', 'simple')
            ->set('selectedBlocks', [$missingBlockId])
            ->set('blockOrder', [$missingBlockId])
            ->call('save')
            ->assertHasErrors([
                'selectedBlocks.0',
                'blockOrder.0',
            ]);

        expect(Page::count())->toBe($originalPageCount);
    });
});
