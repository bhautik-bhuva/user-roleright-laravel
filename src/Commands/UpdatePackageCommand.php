<?php

namespace Techaxion\UserAccess\Commands;

use File;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Techaxion\UserAccess\Models\RBACConfiguration;

class UpdatePackageCommand extends Command
{
    protected $signature = 'useraccess:update';
    protected $description = 'Update the UserAccess tables';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('🔧 Updating UserAccess package ...'); 
        
        // Remove config/useraccess.php file
        if (file_exists(base_path('config/useraccess.php'))) {
            unlink(base_path('config/useraccess.php'));
        }
        // Run standard migrations
        $migrationPath = 'vendor/techaxion/user-roleright-laravel/src/Database/Migrations';
        $this->call('migrate', ['--path' => $migrationPath, '--force' => true]);

        // Check if any package table was deleted manually while staying in the 'migrations' table
        $fullMigrationDir = base_path($migrationPath);
        if (File::exists($fullMigrationDir)) {
            foreach (File::files($fullMigrationDir) as $file) {
                $migrationObj = include $file->getRealPath();
                if (is_object($migrationObj) && method_exists($migrationObj, 'up')) {
                    $migrationObj->up();
                }
            }
        }
        $this->info('✅ Database Migration Done.');

        // Run seeders
        $this->call('db:seed', ['--class' => 'Techaxion\\UserAccess\\Database\\Seeders\\DatabaseSeeder', '--force' => true]);
        $this->info('✅ Data Seeding Done.');

        // Publish configs
        $this->call('vendor:publish', ['--provider' => "Techaxion\\UserAccess\\UserAccessServiceProvider"]);

        // Publish assets         
        $this->call('vendor:publish', ['--tag' => 'useraccess-assets']);
        $this->info('✅ Assets published to public/assets/vendor/useraccess');

        $exist_useraccess_config = RBACConfiguration::where('config_key', 'useraccess_config')->first();
        $pluginPath = dirname(__DIR__, 1) . '/configuration.json';
        $vendorPluginPath = base_path('vendor/techaxion/user-roleright-laravel/src/configuration.json');

        if (file_exists($pluginPath) || file_exists($vendorPluginPath)) {
            $jsonFilePath = file_exists($pluginPath) ? $pluginPath : $vendorPluginPath;
            $content = file_get_contents($jsonFilePath);
            $content = json_decode($content, true);

            if (is_array($content)) {
                $layoutPath = $content['layout_path'] ?? '';
                $frontend = $content['frontend'] ?? 'bootstrap';
                // $layoutFile = !empty($layoutPath) ? basename($layoutPath, '.blade.php') : '';
                $yield_container = $content['yield_container'] ?? '';
                $user_table = $content['user_table'] ?? 'users';
                $superadmin_userid = $content['superadmin_userid'] ?? '0';
                $menu_migrated = $content['menu_migrated'] ?? 'no';

                $layoutPath = str_replace(DIRECTORY_SEPARATOR, "/", $layoutPath);
                $layoutPath = explode("/",$layoutPath);
                $layoutPath = join(DIRECTORY_SEPARATOR, $layoutPath);
                $configContent = [
                    "layout_path" => $layoutPath,
                    "layout_file" => str_replace(".blade.php", "", basename($layoutPath)),
                    "yield_container" => $yield_container,
                    "user_table" => $user_table,
                    "superadmin_userid" => $superadmin_userid,
                    "menu_migrated" => $menu_migrated,
                    "frontend" => $frontend
                ];

                if ($exist_useraccess_config) {
                    $exist_useraccess_config->update([
                        'config_value' => json_encode($configContent),
                        'user_visibility' => 0
                    ]);
                    $this->info('Configuration updated in rbac_configuration table from configuration json file.');
                } else {
                    RBACConfiguration::create([
                        'config_key' => 'useraccess_config',
                        'name' => 'UserAccess Configuration',
                        'config_value' => json_encode($configContent),
                        'user_visibility' => 0,
                        'status' => 1
                    ]);
                    $this->info('Configuration created in rbac_configuration table.');
                }
            }

            if (file_exists($pluginPath)) {
                unlink($pluginPath);
                $this->info('configuration json file removed!');
            }
            if (file_exists($vendorPluginPath)) {
                unlink($vendorPluginPath);
                $this->info('vendor configuration json file removed!');
            }
        }
        
        $this->info('🎉 Package updation complete!');
    }
}
