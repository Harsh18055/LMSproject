<?php

namespace Database\Seeders;

use App\Models\EduAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EduAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EduAdmin::create([
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin@123'),
            'role_id' => 1,
        ]);
    }
}
