<?php

namespace Database\Seeders;

use App\Models\FaqCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;

class FaqCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'translations' => [
                    'en' => ['title' => 'Services & Solutions'],
                    'ar' => ['title' => 'الخدمات والحلول'],
                ],
            ],
            [
                'translations' => [
                    'en' => ['title' => 'Working With Us'],
                    'ar' => ['title' => 'العمل معنا'],
                ],
            ],
            [
                'translations' => [
                    'en' => ['title' => 'Support & Contact'],
                    'ar' => ['title' => 'الدعم والتواصل'],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $englishTitle = $categoryData['translations']['en']['title'];

            $category = FaqCategory::query()
                ->whereHas('translations', function (Builder $query) use ($englishTitle): void {
                    $query->where('locale', 'en')
                        ->where('title', $englishTitle);
                })
                ->firstOrNew();
            $category->save();

            foreach ($categoryData['translations'] as $locale => $translationData) {
                $category->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translationData,
                );
            }
        }
    }
}
