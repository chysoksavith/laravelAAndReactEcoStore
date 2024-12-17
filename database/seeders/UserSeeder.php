<?php

namespace Database\Seeders;

use App\Enum\RoleEnum as EnumRoleEnum;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'user1',
            'email' => 'user1@email.com',
        ])->assignRole(EnumRoleEnum::User->value);
        User::factory()->create([
            'name' => 'vendor',
            'email' => 'vendor@email.com',
        ])->assignRole(EnumRoleEnum::Vendor->value);
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@email.com',
        ])->assignRole(EnumRoleEnum::Admin->value);
    }
}
