<?php

namespace Database\Seeders;

use App\Models\Galery;
use Illuminate\Database\Seeder;

class GalerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Galery::create([
            'wedding_id'        => 1,
            'gallery1'          => 'gallery1.jpeg',
            'gallery2'          => 'gallery2.jpeg',
            'gallery3'          => 'gallery3.jpeg',
            'gallery4'          => 'gallery4.jpeg',
            'gallery5'          => 'gallery5.jpeg',
            'gallery6'          => 'gallery6.jpeg',
            'video'             => 'https://youtube.com/embed/shorts/1cMZ1h21T6k?si=Zf-BF4eFToi_BGZh',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);
    }
}
