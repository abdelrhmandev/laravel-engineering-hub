<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsletterDatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $newsletters = [
            ['name' => 'Ahmed Mohamed', 'email' => 'ahmed.mohamed@example.com', 'phone' => '01010000001'],
            ['name' => 'Sara Ali', 'email' => 'sara.ali@example.com', 'phone' => '01010000002'],
            ['name' => 'Omar Hassan', 'email' => 'omar.hassan@example.com', 'phone' => '01010000003'],
            ['name' => 'Mona Khaled', 'email' => 'mona.khaled@example.com', 'phone' => '01010000004'],
            ['name' => 'Youssef Ibrahim', 'email' => 'youssef.ibrahim@example.com', 'phone' => '01010000005'],
            ['name' => 'Nour Ahmed', 'email' => 'nour.ahmed@example.com', 'phone' => '01010000006'],
            ['name' => 'Karim Mostafa', 'email' => 'karim.mostafa@example.com', 'phone' => '01010000007'],
            ['name' => 'Hana Mahmoud', 'email' => 'hana.mahmoud@example.com', 'phone' => '01010000008'],
            ['name' => 'Ali Samir', 'email' => 'ali.samir@example.com', 'phone' => '01010000009'],
            ['name' => 'Mariam Adel', 'email' => 'mariam.adel@example.com', 'phone' => '01010000010'],
            ['name' => 'Amr Tarek', 'email' => 'amr.tarek@example.com', 'phone' => '01010000011'],
            ['name' => 'Laila Mostafa', 'email' => 'laila.mostafa@example.com', 'phone' => '01010000012'],
            ['name' => 'Hossam Fathy', 'email' => 'hossam.fathy@example.com', 'phone' => '01010000013'],
            ['name' => 'Dina Ashraf', 'email' => 'dina.ashraf@example.com', 'phone' => '01010000014'],
            ['name' => 'Mahmoud Nabil', 'email' => 'mahmoud.nabil@example.com', 'phone' => '01010000015'],
            ['name' => 'Rana Sameh', 'email' => 'rana.sameh@example.com', 'phone' => '01010000016'],
            ['name' => 'Tamer Adel', 'email' => 'tamer.adel@example.com', 'phone' => '01010000017'],
            ['name' => 'Salma Wael', 'email' => 'salma.wael@example.com', 'phone' => '01010000018'],
            ['name' => 'Mostafa Reda', 'email' => 'mostafa.reda@example.com', 'phone' => '01010000019'],
            ['name' => 'Farah Amr', 'email' => 'farah.amr@example.com', 'phone' => '01010000020'],
            ['name' => 'Khaled Magdy', 'email' => 'khaled.magdy@example.com', 'phone' => '01010000021'],
            ['name' => 'Yara Hany', 'email' => 'yara.hany@example.com', 'phone' => '01010000022'],
            ['name' => 'Eslam Gamal', 'email' => 'eslam.gamal@example.com', 'phone' => '01010000023'],
            ['name' => 'Nada Sherif', 'email' => 'nada.sherif@example.com', 'phone' => '01010000024'],
            ['name' => 'Fady George', 'email' => 'fady.george@example.com', 'phone' => '01010000025'],
            ['name' => 'Reem Hassan', 'email' => 'reem.hassan@example.com', 'phone' => '01010000026'],
            ['name' => 'Bassem Wael', 'email' => 'bassem.wael@example.com', 'phone' => '01010000027'],
            ['name' => 'Mai Ahmed', 'email' => 'mai.ahmed@example.com', 'phone' => '01010000028'],
            ['name' => 'Sherif Adel', 'email' => 'sherif.adel@example.com', 'phone' => '01010000029'],
            ['name' => 'Jana Tarek', 'email' => 'jana.tarek@example.com', 'phone' => '01010000030'],
            ['name' => 'Adham Samir', 'email' => 'adham.samir@example.com', 'phone' => '01010000031'],
            ['name' => 'Menna Khaled', 'email' => 'menna.khaled@example.com', 'phone' => '01010000032'],
            ['name' => 'Ziad Mahmoud', 'email' => 'ziad.mahmoud@example.com', 'phone' => '01010000033'],
            ['name' => 'Heba Mostafa', 'email' => 'heba.mostafa@example.com', 'phone' => '01010000034'],
            ['name' => 'Ramy Nasser', 'email' => 'ramy.nasser@example.com', 'phone' => '01010000035'],
            ['name' => 'Aya Ibrahim', 'email' => 'aya.ibrahim@example.com', 'phone' => '01010000036'],
            ['name' => 'Sameh Fawzy', 'email' => 'sameh.fawzy@example.com', 'phone' => '01010000037'],
            ['name' => 'Donia Emad', 'email' => 'donia.emad@example.com', 'phone' => '01010000038'],
            ['name' => 'Nader Essam', 'email' => 'nader.essam@example.com', 'phone' => '01010000039'],
            ['name' => 'Malak Hossam', 'email' => 'malak.hossam@example.com', 'phone' => '01010000040'],
            ['name' => 'Ayman Salah', 'email' => 'ayman.salah@example.com', 'phone' => '01010000041'],
            ['name' => 'Riham Atef', 'email' => 'riham.atef@example.com', 'phone' => '01010000042'],
            ['name' => 'Wael Hamdy', 'email' => 'wael.hamdy@example.com', 'phone' => '01010000043'],
            ['name' => 'Shahd Karim', 'email' => 'shahd.karim@example.com', 'phone' => '01010000044'],
            ['name' => 'Emad Fathi', 'email' => 'emad.fathi@example.com', 'phone' => '01010000045'],
            ['name' => 'Nada Magdy', 'email' => 'nada.magdy@example.com', 'phone' => '01010000046'],
            ['name' => 'Hany Mostafa', 'email' => 'hany.mostafa@example.com', 'phone' => '01010000047'],
            ['name' => 'Jasmine Adel', 'email' => 'jasmine.adel@example.com', 'phone' => '01010000048'],
            ['name' => 'Peter Nabil', 'email' => 'peter.nabil@example.com', 'phone' => '01010000049'],
            ['name' => 'Rania Ashraf', 'email' => 'rania.ashraf@example.com', 'phone' => '01010000050'],
        ];

        DB::transaction(function () use ($newsletters) {
            foreach ($newsletters as $data) {
                DB::table('newsletters')->updateOrInsert(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'phone' => $data['phone'],
                        'subscribed_at' => now(),
                        'unsubscribed_at' => null,
                        'unsubscribe_token_hash' => hash('sha256', Str::random(64)),
                        'confirmation_queued_at' => null,
                    ]
                );
            }
        });
    }
}
