<?php

namespace RoleRight\UserAccess\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use RoleRight\UserAccess\Database\Seeders\UserDataSeeder;
use RoleRight\UserAccess\Database\Seeders\ModuleActionDataSeeder;
use RoleRight\UserAccess\Database\Seeders\InterfaceAccessDataSeeder;
use RoleRight\UserAccess\Database\Seeders\RBACConfigurationDataSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $this->call([
            ModuleActionDataSeeder::class,
            InterfaceAccessDataSeeder::class,
            RBACConfigurationDataSeeder::class
        ]);
    }
}