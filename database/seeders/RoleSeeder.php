<?php

namespace Database\Seeders;

use App\Enum\PermissionEnum as EnumPermissionEnum;
use App\Enum\RoleEnum;
use App\PermissionEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userRole = Role::create([
            'name' => RoleEnum::User->value
        ]);
        $vendorRole = Role::create([
            'name' => RoleEnum::Vendor->value
        ]);
        $adminRole = Role::create([
            'name' => RoleEnum::Admin->value
        ]);
        $approveVendors = Permission::create([
            'name' => EnumPermissionEnum::ApproveVendors->value
        ]);
        $sellProducts = Permission::create([
            'name' => EnumPermissionEnum::SellProducts->value
        ]);
        $buyProducts = Permission::create([
            'name' => EnumPermissionEnum::BuyProducts->value
        ]);

        $userRole->syncPermissions([
            $buyProducts,
        ]);
        $vendorRole->syncPermissions([$sellProducts, $buyProducts]);
        $adminRole->syncPermissions([$sellProducts, $approveVendors, $buyProducts]);
    }
}
