<?php

namespace Techaxion\UserAccess\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Techaxion\UserAccess\Models\RBACConfiguration;

class RBACConfigurationDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $layoutPath  = "resources/views/layouts/app.blade.php";
        $layoutPath = str_replace(DIRECTORY_SEPARATOR, "/", $layoutPath);
        $layoutPath = explode("/",$layoutPath);        
        $layoutPath = join(DIRECTORY_SEPARATOR, $layoutPath);
        
        $defaultConfig = [
            "layout_path" => $layoutPath,
            "layout_file" => str_replace(".blade.php", "", basename($layoutPath)),         
            "yield_container" => "content",
            "user_table" => "users",
            "superadmin_userid" => "0",
            "menu_migrated" => "no",
            "frontend" => "bootstrap"
        ];
        $exist_useraccess_config = DB::table('rbac_configuration')->where('config_key', 'useraccess_config')->first();
        if(!$exist_useraccess_config){
            DB::table('rbac_configuration')->updateOrInsert(
                [
                    'name' => 'UserAccess Configuration',
                    'config_key' => 'useraccess_config',
                    'config_value' => json_encode($defaultConfig)
                ]
            );
        }
    }
}
