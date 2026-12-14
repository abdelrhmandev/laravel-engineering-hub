<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlockDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            ['title' => ['en' => 'Hero'],           'type' => 'hero'],
            ['title' => ['en' => 'Story'],          'type' => 'our-story'],
            ['title' => ['en' => 'Pages Carousel'], 'type' => 'pages-carousel'],
            ['title' => ['en' => 'Clients'],        'type' => 'clients'],
            ['title' => ['en' => 'Map & Contact'],  'type' => 'contact'],
            ['title' => ['en' => 'Faqs'],           'type' => 'faqs'],
            ['title' => ['en' => 'Talks'],          'type' => 'talks'],
            ['title' => ['en' => 'Simple'],          'type' => 'simple'],
            ['title' => ['en' => 'CTA'],             'type' => 'cta'],
        ];

        foreach ($blocks as $block) {
            DB::table('blocks')->updateOrInsert(
                ['type' => $block['type']],
                [
                    'title' => json_encode($block['title']),
                    'show_title' => 1,
                    'is_active' => 1,
                    'settings' => null,
                    'is_repeatable' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
