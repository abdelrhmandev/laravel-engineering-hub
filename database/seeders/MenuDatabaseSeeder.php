<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('menus')->insert([
            [
                'id' => 1,
                'name' => json_encode([
                    'ar' => 'القائمة الرئيسية',
                    'en' => 'Navigation Menu',
                ]),
                'location' => 'header',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => json_encode([
                    'ar' => 'الشركة',
                    'en' => 'COMPANY',
                ]),
                'location' => 'footer_col_1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'name' => json_encode([
                    'ar' => 'شروط',
                    'en' => 'Legal',
                ]),
                'location' => 'legal',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // /////////////////////////////////////////////

        // Note: id 13 is referenced as parent_id by other rows, so it's inserted first
        $items = [
            ['id' => 13, 'menu_id' => 1, 'parent_id' => null, 'page_id' => null, 'title' => json_encode(['en' => 'Solutions']), 'class' => null, 'url' => json_encode(['en' => '#']), 'order' => 3, 'target' => '_self'],

            ['id' => 1,  'menu_id' => 1, 'parent_id' => null, 'page_id' => 1,  'title' => null, 'class' => null, 'url' => null, 'order' => 1, 'target' => '_self'],
            ['id' => 2,  'menu_id' => 1, 'parent_id' => null, 'page_id' => 2,  'title' => null, 'class' => null, 'url' => null, 'order' => 2, 'target' => '_self'],
            ['id' => 3,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 3,  'title' => null, 'class' => null, 'url' => null, 'order' => 1, 'target' => '_self'],
            ['id' => 4,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 4,  'title' => null, 'class' => null, 'url' => null, 'order' => 2, 'target' => '_self'],
            ['id' => 5,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 5,  'title' => null, 'class' => null, 'url' => null, 'order' => 3, 'target' => '_self'],
            ['id' => 6,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 6,  'title' => null, 'class' => null, 'url' => null, 'order' => 4, 'target' => '_self'],
            ['id' => 7,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 8,  'title' => null, 'class' => null, 'url' => null, 'order' => 6, 'target' => '_self'],
            ['id' => 8,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 7,  'title' => null, 'class' => null, 'url' => null, 'order' => 5, 'target' => '_self'],
            ['id' => 9,  'menu_id' => 1, 'parent_id' => 13,   'page_id' => 9,  'title' => null, 'class' => null, 'url' => null, 'order' => 8, 'target' => '_self'],
            ['id' => 12, 'menu_id' => 1, 'parent_id' => null, 'page_id' => 11, 'title' => null, 'class' => null, 'url' => null, 'order' => 6, 'target' => '_self'],
            ['id' => 14, 'menu_id' => 1, 'parent_id' => null, 'page_id' => 10, 'title' => null, 'class' => null, 'url' => null, 'order' => 5, 'target' => '_self'],

            ['id' => 15, 'menu_id' => 2, 'parent_id' => null, 'page_id' => 2,  'title' => null, 'class' => null, 'url' => null, 'order' => 1, 'target' => '_self'],
            ['id' => 16, 'menu_id' => 2, 'parent_id' => null, 'page_id' => 3,  'title' => null, 'class' => null, 'url' => null, 'order' => 2, 'target' => '_self'],
            ['id' => 18, 'menu_id' => 2, 'parent_id' => null, 'page_id' => 11, 'title' => null, 'class' => null, 'url' => null, 'order' => 4, 'target' => '_self'],
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($items as $item) {
            DB::table('menu_items')->updateOrInsert(
                ['id' => $item['id']],
                [
                    'menu_id' => $item['menu_id'],
                    'parent_id' => $item['parent_id'],
                    'page_id' => $item['page_id'],
                    'title' => $item['title'],
                    'class' => $item['class'],
                    'url' => $item['url'],
                    'order' => $item['order'],
                    'target' => $item['target'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // ////////////
    }
}
