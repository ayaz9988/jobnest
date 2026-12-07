<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'مدير المنصة',
                'password' => 'password',
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
