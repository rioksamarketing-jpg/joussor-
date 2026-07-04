<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PasswordSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->update(['password' => Hash::make('password')]);
    }
}
