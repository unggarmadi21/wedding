<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $superadmin = User::create([
            'name'      => 'Madi Site',
            'email'     => 'unggarmadiii@gmail.com',
            'password'  => bcrypt('123'),
            'email_verified_at' => now()
        ]);

        $superadmin->assignRole('Super admin');

        $superadmin = User::create([
            'name'      => 'Admin',
            'email'     => 'admin@madisite.dev',
            'password'  => bcrypt('123'),
            'email_verified_at' => now()
        ]);

        $superadmin->assignRole('Super admin');
    }
}
