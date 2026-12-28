<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@kshetram.com'],
            [
                'name' => 'Kshetram Administrator',
                'password' => Hash::make('admin@123'),
                'active' => true,
                'is_super_admin' => true,
            ],
        );
    }
}
