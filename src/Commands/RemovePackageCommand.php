<?php

namespace Techaxion\UserAccess\Commands;

use Illuminate\Console\Command;
use File;

class RemovePackageCommand extends Command
{
    protected $signature = 'useraccess:remove';
    protected $description = 'remove the UserAccess tables and data';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Running package removal...');

        // Remove config/useraccess.php file
        if (file_exists(base_path('config/useraccess.php'))) {
            unlink(base_path('config/useraccess.php'));
        }
        if (file_exists(base_path('vendor/techaxion/user-roleright-laravel/src/configuration.json'))) {
            unlink(base_path('vendor/techaxion/user-roleright-laravel/src/configuration.json'));
        }
        // Reset migrations
        $migrationPath = 'vendor/techaxion/user-roleright-laravel/src/Database/Migrations';
        $this->call('migrate:reset', ['--path' => $migrationPath, '--force' => true]);
 
        // Remove package's assets
        $assetsPath = public_path('assets/vendor/useraccess');
        if (\File::exists($assetsPath)) {
            \File::deleteDirectory($assetsPath, true);
        }

        // Remove useraccess remove and update script from composer.json
        $handle = fopen(base_path('composer.json'), 'r');
        $composerJson = json_decode(fread($handle, filesize('composer.json')), true);
        unset($composerJson['scripts']['remove-useraccess']);
        unset($composerJson['scripts']['update-useraccess']);
        $handle = fopen(base_path('composer.json'), 'w');
        fwrite($handle, json_encode($composerJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        fclose($handle);
        $this->info('✅ removed remove-useraccess and update-useraccess script to composer.json');

        $this->info('Package removal complete!');
    }
}
