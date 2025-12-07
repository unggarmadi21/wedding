<?php

namespace Database\Seeders;

use App\Models\Wishes;
use Illuminate\Database\Seeder;

class WishesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Wishes::create([
            'wedding_id'            => 1,
            'name'                  => 'Unggar Madi',
            'comment'               => 'Semoga menjadi keluarga bahagia, sakinah, mawaddah warahmah. Aamiin.',
            'created_at'            => now(),
            'updated_at'            => now()
        ]);
    }
}
