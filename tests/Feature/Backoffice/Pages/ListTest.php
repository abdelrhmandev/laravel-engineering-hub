
<?php

use App\Livewire\Admin\CMS\Pages\PageList;
use App\Models\Page;
use App\Models\PageTranslation;
use Livewire\Livewire;

describe('Pages List', function () {
    /**
     * Create a page and its translation without a factory.
     */
    function createTestPage(array $pageAttributes = [], array $translationAttributes = []): Page
    {
        $page = Page::create(array_merge([
            'is_active' => true,
            'show_in_home' => false,
            'template' => 'simple',
        ], $pageAttributes));

        PageTranslation::create(array_merge([
            'page_id' => $page->id,
            'title' => 'Test Page '.$page->id,
            'slug' => 'test-page-'.$page->id,
            'locale' => app()->getLocale(),
        ], $translationAttributes));

        return $page;
    }

    it('renders the pages list', function () {
        actingAsAdmin(['pages.index']);
        $page = createTestPage([
            'is_active' => true,
        ], [
            'title' => 'About Us',
            'slug' => 'about-us',
        ]);

        Livewire::test(PageList::class)
            ->assertOk()
            ->assertSee('About Us');
    });

    it('searches pages by translated title', function () {
        actingAsAdmin(['pages.index']);
        createTestPage([], [
            'title' => 'About Us',
            'slug' => 'about-us',
        ]);

        createTestPage([], [
            'title' => 'Contact Us',
            'slug' => 'contact-us',
        ]);

        Livewire::test(PageList::class)
            ->set('search', 'About')
            ->assertSee('About Us')
            ->assertDontSee('Contact Us');
    });

    it('shows only non-deleted pages in the all filter', function () {
        actingAsAdmin(['pages.index']);
        createTestPage([], [
            'title' => 'Visible Page',
            'slug' => 'visible-page',
        ]);

        $deletedPage = createTestPage([], [
            'title' => 'Deleted Page',
            'slug' => 'deleted-page',
        ]);

        $deletedPage->delete();

        Livewire::test(PageList::class)
            ->set('statusFilter', 'all')
            ->assertSee('Visible Page')
            ->assertDontSee('Deleted Page');
    });

    it('shows soft deleted pages in the trash filter', function () {
        actingAsAdmin(['pages.index']);
        createTestPage([], [
            'title' => 'Active Page',
            'slug' => 'active-page',
        ]);

        $deletedPage = createTestPage([], [
            'title' => 'Deleted Page',
            'slug' => 'deleted-page',
        ]);

        $deletedPage->delete();

        Livewire::test(PageList::class)
            ->set('statusFilter', 'trash')
            ->assertSee('Deleted Page')
            ->assertDontSee('Active Page');
    });

    it('filters pages by active status', function () {
        actingAsAdmin(['pages.index']);
        createTestPage([
            'is_active' => true,
        ], [
            'title' => 'Active Page',
            'slug' => 'active-page',
        ]);

        createTestPage([
            'is_active' => false,
        ], [
            'title' => 'Inactive Page',
            'slug' => 'inactive-page',
        ]);

        Livewire::test(PageList::class)
            ->set('activeFilter', '1')
            ->assertSee('Active Page')
            ->assertDontSee('Inactive Page');
    });
});
