<?php

namespace Database\Seeders;

use App\Models\Bride;
use Illuminate\Database\Seeder;

class BrideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Bride::create([
            'wedding_id'        => 1,
            'name'              => 'Pengantin Perempuan',
            'child'             => 'Putri dari',
            'name_father'       => 'Bpk Jhone Doe',
            'name_mother'       => 'Ibu Cinderella',
            'instagram'         => 'https://www.instagram.com/madisite.my.id/',
            'bank_id'           => 17,
            'acc_name'          => 'Pengantin Perempuan',
            'acc_number'        => +6281280007814,
            'gender'            => 'Female',
            'photo'             => 'female.jpg',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);

        Bride::create([
            'wedding_id'        => 1,
            'name'              => 'Pengantin Laki-laki',
            'child'             => 'Putra dari',
            'name_father'       => 'Bpk Jhone Doe Sr.',
            'name_mother'       => 'Ibu Kita Kartini',
            'instagram'         => 'https://www.instagram.com/madisite.mi.id/',
            'bank_id'           => 1,
            'acc_name'          => 'Pengantin Laki-laki',
            'acc_number'        => 7550279449,
            'gender'            => 'Male',
            'photo'             => 'male.jpg',
            'created_at'        => now(),
            'updated_at'        => now()
        ]);
    }
}
