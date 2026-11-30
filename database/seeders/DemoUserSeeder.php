<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            [
                'email' => 'demo@sakuin.test',
            ],
            [
                'name' => 'Pengguna SAKUIN',
                'password' => Hash::make(Str::random(40)),
            ]
        );
    }
}
