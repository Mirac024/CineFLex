<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\Roles;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'email'         => 'DannyLinden@gmail.com',
            'password'      => 'Danny_Linden026!',
            'first_name'    => 'Danny',
            'last_name'     => 'Linden',
            'phone_number'  => '0623478349',
            'role'          =>  Roles::ADMIN
        ]);

        User::create([
            'email'         => 'testingforprogrammjng@gmail.com',
            'password'      => 'Danny_Linden026!',
            'first_name'    => 'Test',
            'last_name'     => 'debug',
            'phone_number'  => '0623478349',
            'role'          =>  Roles::ADMIN
        ]);
    }
}
