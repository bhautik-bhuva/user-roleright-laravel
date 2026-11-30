<?php

namespace RoleRight\UserAccess\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use File;

class InstallPackageCommand extends Command
{
    protected $signature = 'useraccess:install';
    protected $description = 'Install the UserAccess tables';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Add uninstall script to composer.json
        $composerPath = base_path('composer.json');
        $composerJson = json_decode(file_get_contents($composerPath), true);
        if(!in_array("remove-useraccess", $composerJson['scripts'])){
            $composerJson['scripts']['remove-useraccess'] = [
                "@php artisan useraccess:remove",
                "composer remove destroking/user-roleright"
            ];
            file_put_contents($composerPath, json_encode($composerJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $this->info('✅ Added remove-useraccess script to composer.json');
        }

        if (file_exists($composerPath)) {
            if(!in_array("update-useraccess", $composerJson['scripts'])){
                $composerJson['scripts']['update-useraccess'] = [
                    "composer update destroking/user-roleright",
                    "@php artisan useraccess:update"
                ];
                file_put_contents($composerPath, json_encode($composerJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                $this->info('✅ Added update-useraccess script to composer.json');
            }
        }

        // Check if the package is already installed
        $checkTable = $this->laravel['db']->getSchemaBuilder()->hasTable('module_action');
        if ($checkTable) {
            $this->error('Package is already installed.');
            return;
        }
        $this->info('🔧 Running UserAccess package installation...');
 
        // Run migrations
        $migrationPath = 'vendor/destroking/user-roleright/src/Database/Migrations';
        $this->call('migrate', ['--path' => $migrationPath, '--force' => true]);
        $this->info('✅ Database Migration Done.');

        // Run seeders
        $this->call('db:seed', ['--class' => 'RoleRight\\UserAccess\\Database\\Seeders\\DatabaseSeeder', '--force' => true]);
        $this->info('✅ Data Seeding Done.');

        // Publish configs
        $this->call('vendor:publish', ['--provider' => "RoleRight\\UserAccess\\UserAccessServiceProvider"]);

        // Publish assets
        $this->call('vendor:publish', ['--tag' => 'useraccess-assets']);
        $this->info('✅ Assets published to public/assets/vendor/useraccess');

        $this->info('🎉 Package installation complete!');
    }
}
