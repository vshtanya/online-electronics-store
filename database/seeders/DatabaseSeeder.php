<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        $admin = User::firstOrNew(['email' => 'gleb@gmail.com']);
        $admin->forceFill([
            'name' => 'Глеб Пашкевич',
            'password' => Hash::make('gleb123'),
            'role' => 'admin',
        ])->save();
    }
}