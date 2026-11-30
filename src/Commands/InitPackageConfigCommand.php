<?php

namespace RoleRight\UserAccess\Commands;

use File;
use Illuminate\Console\Command;
use RoleRight\UserAccess\Models\ModuleAction;
use RoleRight\UserAccess\Models\RBACConfiguration;
use RoleRight\UserAccess\Models\Roles;
use RoleRight\UserAccess\Models\RolesAction;
use RoleRight\UserAccess\Models\UserRoleMapping;
use RoleRight\UserAccess\Services\SetupDefaults;

class InitPackageConfigCommand extends Command
{
    protected $signature = 'useraccess:init-config {--advanced : Ask for user table, yield section and all SSO overrides}';

    protected $description = 'Initialize the UserAccess package configuration';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(SetupDefaults $defaults)
    {
        if ($this->call('useraccess:install') !== self::SUCCESS) {
            return self::FAILURE;
        }
        $configuration = RBACConfiguration::where('config_key', 'useraccess_config')->first();
        $existing = $configuration ? json_decode($configuration->config_value, true, 16, JSON_THROW_ON_ERROR) : [];
        $existing = is_array($existing) ? $existing : [];

        $SSOlogin = $this->confirm('👉 Do you want to configure SSO login?');
        if ($SSOlogin) {
            $options = $this->option('advanced') ? ['--advanced' => true] : [];
            if ($this->call('useraccess:sso-install', $options) !== self::SUCCESS) {
                return self::FAILURE;
            }
        }

        // Ask for user input
        $userTable = $existing['user_table'] ?? $defaults->userTable();
        if ($this->option('advanced') || ! $userTable) {
            $userTable = $this->ask('👉 Enter your user table name', $userTable ?: 'users');
        }
        $this->line('Using user table: '.$userTable);
        $assignuseremail = $this->ask('📧 Enter user email to assign super admin access (leave empty to retain existing assignments)');
        $userId = $existing['superadmin_userid'] ?? 0;
        if (is_string($assignuseremail) && trim($assignuseremail) !== '') {
            $user = \DB::table($userTable)->where('email', $assignuseremail)->first();
            if ($user) {
                $userId = $user->id;
                $this->info("User ID for {$assignuseremail}: {$userId}");

                $existsuperadminrole = Roles::where('name', 'Super Admin')->where('interface_access', 2)->first();
                if ($existsuperadminrole) {
                    $roleId = $existsuperadminrole->id;
                } else {
                    $roleId = Roles::insertGetId([
                        'name' => 'Super Admin',
                        'access' => 'All',
                        'interface_access' => 2,
                        'description' => 'All Access',
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
                $existUserRoleMapping = UserRoleMapping::where('user_id', $userId)->where('role_id', $roleId)->first();
                if (! $existUserRoleMapping) {
                    UserRoleMapping::insert([
                        'user_id' => $userId,
                        'role_id' => $roleId,
                    ]);
                }
                $allActions = ModuleAction::pluck('id')->toArray();
                $insertrolaactions = [];
                foreach ($allActions as $actionId) {
                    $existUserRoleMapping = RolesAction::where('action_id', $actionId)->where('role_id', $roleId)->first();
                    if (! $existUserRoleMapping) {
                        $insertrolaactions[] = [
                            'role_id' => $roleId,
                            'action_id' => $actionId,
                        ];
                    }
                }
                if (count($insertrolaactions) > 0) {
                    RolesAction::insert($insertrolaactions);
                }
            } else {
                $this->error("No user found with email: {$assignuseremail}");
            }
        }

        // Choose the complete layout in one prompt, retaining custom saved paths.
        $layoutFiles = [];
        if (File::isDirectory(resource_path('views'))) {
            foreach (File::allFiles(resource_path('views')) as $file) {
                if (str_ends_with($file->getFilename(), '.blade.php') &&
                    str_contains(strtolower($file->getRelativePath()), 'layout')) {
                    $layoutFiles[] = 'resources/views/'.str_replace('\\', '/', $file->getRelativePathname());
                }
            }
        }
        sort($layoutFiles);
        $savedLayout = $existing['layout_path'] ?? 'resources/views/layouts/app.blade.php';
        if (File::isFile(base_path(ltrim($savedLayout, '/\\'))) && ! in_array($savedLayout, $layoutFiles, true)) {
            array_unshift($layoutFiles, $savedLayout);
        }
        if ($layoutFiles) {
            $layoutFiles[] = 'Other';
            $layoutPath = $this->choice('Choose layout Blade file', $layoutFiles,
                array_search($savedLayout, $layoutFiles, true) !== false ? array_search($savedLayout, $layoutFiles, true) : 0);
        } else {
            $layoutPath = 'Other';
        }
        if ($layoutPath === 'Other') {
            $layoutPath = $this->ask('Enter layout Blade path relative to the project', $savedLayout);
        }
        $yieldSection = $existing['yield_container'] ?? 'content';
        if ($this->option('advanced')) {
            $yieldSection = $this->ask('Enter the @yield section name', $yieldSection);
        }
        $frameworks = ['bootstrap', 'tailwind'];
        $frontend = $this->choice('Choose CSS framework', $frameworks,
            array_search($existing['frontend'] ?? 'bootstrap', $frameworks, true) ?: 0);

        if ($frontend == 'tailwind') {
            $this->info('🚀 Running "npm install" and "npm run build" for Tailwind CSS...');
            shell_exec('npm install');
            shell_exec('npm run build');
            $this->info('✅ Tailwind assets compiled!');
        }

        // DIRECTORY_SEPARATOR
        $layoutPath = str_replace(DIRECTORY_SEPARATOR, '/', $layoutPath);
        $layoutPath = explode('/', $layoutPath);
        $layoutPath = implode(DIRECTORY_SEPARATOR, $layoutPath);
        $configContentData = array_replace($existing, [
            'layout_path' => $layoutPath,
            'layout_file' => str_replace('.blade.php', '', basename($layoutPath)),
            'yield_container' => $yieldSection,
            'user_table' => $userTable,
            'superadmin_userid' => $userId,
            'menu_migrated' => $existing['menu_migrated'] ?? 'no',
            'frontend' => $frontend,
        ]);
        $configContent = json_encode($configContentData);

        RBACConfiguration::where('config_key', 'useraccess_config')->update(
            [
                'name' => 'UserAccess Configuration',
                'config_value' => $configContent,
                'user_visibility' => 0,
                'status' => 1,
            ]
        );
        $this->info('✅Configuration saved to RRM Configuration database table');
        $fullPath = base_path(ltrim($layoutPath, '\\/'));
        if (! empty($layoutPath) && File::exists($fullPath)) {
            $filePath = File::get($fullPath);
            // body tag replace with @stack('scripts')
            if (strpos($filePath, '@stack("styles")') === false && strpos($filePath, "@stack('styles')") === false) {
                $filePath = str_replace('</head>', '@stack("styles")'."\n".'</head>', $filePath);
                File::put($fullPath, $filePath);
            }
            if (strpos($filePath, '@stack("scripts")') === false && strpos($filePath, "@stack('scripts')") === false) {
                $filePath = str_replace('</body>', '@stack("scripts")'."\n".'</body>', $filePath);
                File::put($fullPath, $filePath);
            }
            $this->info('Stack scripts and styles added to layout.');
        }
        $this->info('🎉 Package initialization complete!');

        return self::SUCCESS;
    }
}
