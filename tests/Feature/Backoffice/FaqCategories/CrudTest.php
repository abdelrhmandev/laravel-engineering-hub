<?php

use App\Livewire\Admin\CMS\FaqCategories\FaqCategoryForm;
use App\Livewire\Admin\CMS\FaqCategories\FaqCategoryList;
use App\Livewire\Admin\CMS\Faqs\FaqForm;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FaqCategoryTranslation;
use App\Models\FaqTranslation;
use App\Models\Page;
use Database\Seeders\FaqCategorySeeder;
use Database\Seeders\FaqSeeder;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

function faqCategoryTranslationsForCrudTest(string $title): array
{
    $translations = [];

    foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $locale) {
        $translations[$locale] = ['title' => "{$title} {$locale}"];
    }

    return $translations;
}

function faqTranslationsForCrudTest(): array
{
    $translations = [];

    foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $locale) {
        $translations[$locale] = [
            'question' => "How does the service work ({$locale})?",
            'answer' => "The service is tailored to your requirements ({$locale}).",
        ];
    }

    return $translations;
}

function createFaqCategoryForCrudTest(string $title = 'Services'): FaqCategory
{
    $category = FaqCategory::query()->create([]);

    foreach (faqCategoryTranslationsForCrudTest($title) as $locale => $translation) {
        $category->translations()->create([
            'locale' => $locale,
            'title' => $translation['title'],
        ]);
    }

    return $category;
}

test('authorized admins can create and update translated FAQ categories', function () {
    actingAsAdmin(['faq_categories.create', 'faq_categories.edit']);

    $translations = faqCategoryTranslationsForCrudTest('Client Services');

    Livewire::test(FaqCategoryForm::class)
        ->set('translations', $translations)
        ->call('save')
        ->assertHasNoErrors();

    $category = FaqCategory::query()->firstOrFail();
    expect($category->translations)->toHaveCount(count($translations));

    $updatedTranslations = faqCategoryTranslationsForCrudTest('Updated Services');

    Livewire::test(FaqCategoryForm::class, ['faqcategory' => $category])
        ->set('translations', $updatedTranslations)
        ->call('save')
        ->assertHasNoErrors();

    expect(FaqCategory::query()->count())->toBe(1);

    foreach ($updatedTranslations as $locale => $translation) {
        $this->assertDatabaseHas('faq_category_translations', [
            'faq_category_id' => $category->id,
            'locale' => $locale,
            'title' => $translation['title'],
        ]);
    }
});

test('FAQ forms save the selected category without changing page or translations', function () {
    actingAsAdmin(['faqs.create']);

    $page = Page::query()->create(['template' => 'faqs']);
    $category = createFaqCategoryForCrudTest();

    Livewire::test(FaqForm::class)
        ->assertSee($category->translate->title)
        ->set('page_id', $page->id)
        ->set('faq_category_id', $category->id)
        ->set('translations', faqTranslationsForCrudTest())
        ->call('save')
        ->assertHasNoErrors();

    $faq = Faq::query()->firstOrFail();

    expect($faq->page_id)->toBe($page->id)
        ->and($faq->faqCategory->is($category))->toBeTrue()
        ->and($faq->translations)->toHaveCount(count(LaravelLocalization::getSupportedLocales()));
});

test('deleting a category preserves its FAQs and clears their category reference', function () {
    actingAsAdmin(['faq_categories.index', 'faq_categories.delete']);

    $page = Page::query()->create(['template' => 'faqs']);
    $category = createFaqCategoryForCrudTest();
    $faq = Faq::query()->create([
        'page_id' => $page->id,
        'faq_category_id' => $category->id,
    ]);

    Livewire::test(FaqCategoryList::class)
        ->set('deletingId', $category->id)
        ->call('delete')
        ->assertHasNoErrors();

    expect(Faq::query()->findOrFail($faq->id)->faq_category_id)->toBeNull();
    $this->assertDatabaseMissing('faq_categories', ['id' => $category->id]);
});

test('FAQ categories and FAQs can be seeded repeatedly without duplicates', function () {
    Page::query()->create(['template' => 'faqs']);

    $this->seed([FaqCategorySeeder::class, FaqSeeder::class]);
    $this->seed([FaqCategorySeeder::class, FaqSeeder::class]);

    expect(FaqCategory::query()->count())->toBe(3)
        ->and(FaqCategoryTranslation::query()->count())->toBe(6)
        ->and(Faq::query()->count())->toBe(6)
        ->and(FaqTranslation::query()->count())->toBe(12)
        ->and(Faq::query()->whereNull('faq_category_id')->count())->toBe(0);
});

test('FAQ category index route is registered and permission protected', function () {
    actingAsAdmin(['faq_categories.index']);

    $this->get(route('admin.faqcategories.index'))->assertOk();
});
