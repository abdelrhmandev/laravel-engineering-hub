<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Video::query()->delete();

        Video::create([
            'title' => 'Interview Tips for Freshers',
            'iframe' => 'https://www.youtube.com/embed/ydZM192cnI4',
        ]);

        Video::create([
            'title' => 'How to Get a Remote or International Tech Job',
            'iframe' => 'https://www.youtube.com/embed/esWNINM7JHA',
        ]);
    }
}
