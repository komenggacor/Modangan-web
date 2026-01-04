<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@pantai-modangan.test');
        $password = env('ADMIN_PASSWORD', 'admin12345');

        $admin = Admin::query()->orderBy('id')->first() ?? new Admin();
        $admin->fill([
            'name' => 'Admin',
            'email' => $email,
            'password' => $password,
            'is_active' => true,
        ]);
        $admin->save();
    }
}
