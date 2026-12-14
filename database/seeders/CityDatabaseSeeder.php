<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CityDatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::table('cities')->delete();
        DB::table('city_translations')->delete();

        $items = [['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62], ['country_id' => 62]];
        DB::table('cities')->insert($items);

        $translated_items = [
            ['title' => 'Cairo', 'slug' => 'cairo', 'locale' => 'en', 'city_id' => 1],
            ['title' => 'القاهرة', 'slug' => 'القاهرة', 'locale' => 'ar', 'city_id' => 1],

            ['title' => 'Alexandria', 'slug' => 'alexandria', 'locale' => 'en', 'city_id' => 2],
            ['title' => 'الإسكندرية', 'slug' => 'الإسكندرية', 'locale' => 'ar', 'city_id' => 2],

            ['title' => 'Gizeh', 'slug' => 'gizeh', 'locale' => 'en', 'city_id' => 3],
            ['title' => 'الجيزة', 'slug' => 'الجيزة', 'locale' => 'ar', 'city_id' => 3],

            ['title' => 'Port Said', 'slug' => 'port-said', 'locale' => 'en', 'city_id' => 4],
            ['title' => 'بور سعيد', 'slug' => 'بور سعيد', 'locale' => 'ar', 'city_id' => 4],

            ['title' => 'Suez', 'slug' => 'Suez', 'locale' => 'en', 'city_id' => 5],
            ['title' => 'السويس', 'slug' => 'السويس', 'locale' => 'ar', 'city_id' => 5],

            ['title' => 'Luxor', 'slug' => 'luxor', 'locale' => 'en', 'city_id' => 6],
            ['title' => 'الأقصر', 'slug' => 'الأقصر', 'locale' => 'ar', 'city_id' => 6],

            ['title' => 'Asyut', 'slug' => 'asyut', 'locale' => 'en', 'city_id' => 7],
            ['title' => 'أسيوط', 'slug' => 'أسيوط', 'locale' => 'ar', 'city_id' => 7],

            ['title' => 'Qena', 'slug' => 'qena', 'locale' => 'en', 'city_id' => 8],
            ['title' => 'قنا', 'slug' => 'قنا', 'locale' => 'ar', 'city_id' => 8],

            ['title' => 'Arish', 'slug' => 'arish', 'locale' => 'en', 'city_id' => 9],
            ['title' => 'العريش', 'slug' => 'العريش', 'locale' => 'ar', 'city_id' => 9],

            ['title' => 'Zagazig', 'slug' => 'zagazig', 'locale' => 'en', 'city_id' => 10],
            ['title' => 'الزقازيق', 'slug' => 'الزقازيق', 'locale' => 'ar', 'city_id' => 10],

            ['title' => 'Monufia', 'slug' => 'monufia', 'locale' => 'en', 'city_id' => 11],
            ['title' => 'المنوفيه', 'slug' => 'المنوفيه', 'locale' => 'ar', 'city_id' => 11],

            ['title' => 'Matruh', 'slug' => 'matruh', 'locale' => 'en', 'city_id' => 12],
            ['title' => 'مرسي مطروح', 'slug' => 'مرسي مطروح', 'locale' => 'ar', 'city_id' => 12],

            ['title' => 'Kafr el-Sheikh', 'slug' => 'kafr-el-Sheikh', 'locale' => 'en', 'city_id' => 13],
            ['title' => 'كفر الشيخ', 'slug' => 'كفر الشيخ', 'locale' => 'ar', 'city_id' => 13],

            ['title' => 'Ismailia', 'slug' => 'ismailia', 'locale' => 'en', 'city_id' => 14],
            ['title' => 'الأسماعيليه', 'slug' => 'الأسماعيليه', 'locale' => 'ar', 'city_id' => 14],
        ];
        DB::table('city_translations')->insert($translated_items);
    }
}
