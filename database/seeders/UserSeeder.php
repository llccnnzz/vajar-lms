<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $developer = User::create([
            'name' => 'Michele Subakier',
            'email' => 'subakier012@gmail.com',
            'username' => 'root',
            'password' => Hash::make('root')
        ]);

        $developer->assignRole('Developer');
    }
}
