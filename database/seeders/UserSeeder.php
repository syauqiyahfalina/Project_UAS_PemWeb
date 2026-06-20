<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    public function run(): void
    {

        // ADMIN
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@snappro.com',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
        ]);


        // USER / CUSTOMER
        User::create([
            'name' => 'Budi',
            'email' => 'budi@snappro.com',
            'password' => Hash::make('budi12345'),
            'role' => 'user',
        ]);

    }
}