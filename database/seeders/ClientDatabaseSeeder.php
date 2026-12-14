<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['title' => 'Water Treatment', 'category_id' => 1],
            ['title' => 'Oil & Gas', 'category_id' => 2],
            ['title' => 'Construction', 'category_id' => 3],
            ['title' => 'Healthcare', 'category_id' => 4],
            ['title' => 'Education', 'category_id' => 5],
            ['title' => 'Food & Beverage', 'category_id' => 6],
            ['title' => 'Manufacturing', 'category_id' => 7],
            ['title' => 'Transportation', 'category_id' => 8],
            ['title' => 'Information Technology', 'category_id' => 9],
            ['title' => 'Renewable Energy', 'category_id' => 10],
        ];

        DB::transaction(function () use ($clients) {
            foreach ($clients as $data) {
                Client::create([
                    'client_category_id' => $data['category_id'],
                    'title' => $data['title'],
                ]);
            }
        });
    }
}
