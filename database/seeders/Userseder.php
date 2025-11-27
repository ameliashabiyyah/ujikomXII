<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use\App\Models\User;

class Userseder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

   // User::factory(10)->create();

        User::factory('users')->create([
            'name' => '	Test User',
            'email' => 'test@example.com',
            'password' => Hash::make ('1234')
        ]);

    }
}
