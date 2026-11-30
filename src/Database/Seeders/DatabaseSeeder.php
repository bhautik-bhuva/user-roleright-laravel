<?php

namespace Techaxion\UserAccess\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Techaxion\UserAccess\Database\Seeders\UserDataSeeder;
use Techaxion\UserAccess\Database\Seeders\ModuleActionDataSeeder;
use Techaxion\UserAccess\Database\Seeders\InterfaceAccessDataSeeder;
use Techaxion\UserAccess\Database\Seeders\RBACConfigurationDataSeeder;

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