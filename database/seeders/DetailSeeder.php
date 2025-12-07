<?php

namespace Database\Seeders;

use App\Models\Detail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Detail::create([
            'wedding_id'        => 1,
            'type'              => 'Acara Pernihakan',
            'date'              => '2050-11-05 08:00:00',
            'address'           => 'Indonesia',
            'maps'              => 'https://maps.app.goo.gl/DqeNTUcCRvku3MPX6',
            'calendar'          => 'https://calendar.app.google/Rsyk3mQQu4tkebev5',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);

        Detail::create([
            'wedding_id'        => 1,
            'type'              => 'Resepsi',
            'date'              => '2050-11-05 10:00:00',
            'address'           => 'Jakarta',
            'maps'              => 'https://maps.app.goo.gl/qfunXVaU3DwHrKp69',
            'calendar'          => 'https://calendar.app.google/Rsyk3mQQu4tkebev5',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);
    }
}
