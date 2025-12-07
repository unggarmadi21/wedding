<?php

namespace Database\Seeders;

use App\Models\Gift;
use Illuminate\Database\Seeder;

class GiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Gift::create([
            'wedding_id'        => 1,
            'name'              => 'Home Sweet Home',
            'address'           => 'Perumahan Home Sweet Home
            Jl. Home Sweet Home, RT.00/RW.00
            ',
            'maps'              => 'https://maps.app.goo.gl/',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);
    }
}
