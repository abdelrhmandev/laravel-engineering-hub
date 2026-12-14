<?php

namespace Database\Seeders;

use App\Models\ClientCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientCategoryDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['en' => ['title' => 'Automotive', 'slug' => 'automotive'], 'ar' => ['title' => 'السيارات', 'slug' => 'السيارات']],
            ['en' => ['title' => 'Chemical', 'slug' => 'chemical'], 'ar' => ['title' => 'الكيماويات', 'slug' => 'الكيماويات']],
            ['en' => ['title' => 'Construction & Building Materials', 'slug' => 'construction-buildingmaterials'], 'ar' => ['title' => 'الإنشاءات ومواد البناء', 'slug' => 'الانشاءات-ومواد-البناء']],
            ['en' => ['title' => 'Consultation Services', 'slug' => 'consultationservices'], 'ar' => ['title' => 'الخدمات الاستشارية', 'slug' => 'الخدمات-الاستشارية']],
            ['en' => ['title' => 'Courier Service', 'slug' => 'courierservice'], 'ar' => ['title' => 'خدمات الشحن السريع', 'slug' => 'خدمات-الشحن-السريع']],
            ['en' => ['title' => 'Distributors', 'slug' => 'distributors'], 'ar' => ['title' => 'الموزعون', 'slug' => 'الموزعون']],
            ['en' => ['title' => 'Education', 'slug' => 'education'], 'ar' => ['title' => 'التعليم', 'slug' => 'التعليم']],
            ['en' => ['title' => 'Facilities Management', 'slug' => 'facilitiesmanagement'], 'ar' => ['title' => 'إدارة المرافق', 'slug' => 'ادارة-المرافق']],
            ['en' => ['title' => 'Finance & Banking', 'slug' => 'finance-banking'], 'ar' => ['title' => 'التمويل والبنوك', 'slug' => 'التمويل-والبنوك']],
            ['en' => ['title' => 'FMCG', 'slug' => 'fmcg'], 'ar' => ['title' => 'السلع الاستهلاكية سريعة الحركة', 'slug' => 'السلع-الاستهلاكية-سريعة-الحركة']],
        ];

        DB::transaction(function () use ($categories) {
            foreach ($categories as $category) {
                $clientCategory = ClientCategory::create([]);

                foreach ($category as $locale => $data) {
                    $clientCategory->translations()->create([
                        'locale' => $locale,
                        'title' => $data['title'],
                        'slug' => $data['slug'],
                    ]);
                }
            }
        });
    }
}
