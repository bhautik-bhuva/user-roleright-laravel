<?php

namespace Techaxion\UserAccess\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InterfaceAccessDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {        
        // Access for
        $accessTypes = [
            ['name' => 'All','access_type' => 'backend,frontend,api'],
            ['name' => 'Super Admin','access_type' => 'backend,frontend,api'],
            ['name' => 'Admin','access_type' => 'backend,frontend,api'],
            ['name' => 'Guest','access_type' => 'backend,api'],
            ['name' => 'None','access_type' => 'frontend']
        ];

        // Match by name without requiring a unique index on existing installations.
        foreach ($accessTypes as $accessType) {
            DB::table('interface_access')->updateOrInsert(
                ['name' => $accessType['name']],
                ['access_type' => $accessType['access_type']]
            );
        }
    }
}
