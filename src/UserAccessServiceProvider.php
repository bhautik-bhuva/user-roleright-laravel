<?php

namespace RoleRight\UserAccess;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use RoleRight\UserAccess\Controllers;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Route;

use Illuminate\Support\ServiceProvider;
use RoleRight\UserAccess\Models\RBACConfiguration;
use RoleRight\UserAccess\Commands\RemovePackageCommand;
use RoleRight\UserAccess\Commands\UpdatePackageCommand;
use RoleRight\UserAccess\Commands\InstallPackageCommand;
use RoleRight\UserAccess\Commands\InitPackageConfigCommand;

class UserAccessServiceProvider extends ServiceProvider
{
    public function boot()
    { 

        // This runs on every request
        $sessionname = config('session.cookie');
        $rawCookie = Request::cookie($sessionname);
        $user_id = null;
        $interface_type = config('useraccess.interface_type');
        if ($rawCookie) {
            try {
                $decrypted = Crypt::decrypt($rawCookie, false);
                $parts = explode('|', $decrypted);
                $sessionId = end($parts);
                $sessionRecord = DB::table('sessions')->where('id', $sessionId)->first();
                if ($sessionRecord && $sessionRecord->last_activity >= now()->subMinutes(config('session.lifetime'))->timestamp) {
                    if (!empty($sessionRecord->user_id)) {
                        $user_id = $sessionRecord->user_id;
                        view()->share('admin_user_id', $user_id);
                    }
                    if (!empty($sessionRecord->payload)) {
                        $payload =  json_decode(base64_decode($sessionRecord->payload));
                        if (is_object($payload)) {
                            if (!empty($payload->interface_type)) {
                             $interface_type = $payload->interface_type; 
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // Ignore invalid or expired cookie
            }
        }
        
        // Set the user_id in config for DynamicRoutes.php
        config(['useraccess.current_user_id' => $user_id]);
        config(['useraccess.interface_type' => $interface_type]);
        // Automatically load and wrap your package routes AFTER fetching user_id
        Route::middleware('web')->group(__DIR__.'/routes/DynamicRoutes.php');
        // Register after project routes and menu filtering so legacy callbacks
        // cannot shadow the package receiver or add a normal login requirement.
        $this->app->booted(function () {
            $this->loadRoutesFrom(__DIR__.'/routes/SsoRoutes.php');
            $this->loadRoutesFrom(__DIR__.'/routes/GuestRoutes.php');
            Route::getRoutes()->refreshNameLookups();
            Route::getRoutes()->refreshActionLookups();
        });

        // Load configuration from database if table exists
        try {
            $layoutRelativePath = 'resources/views/layouts/app.blade.php';
            if (\Illuminate\Support\Facades\Schema::hasTable('rbac_configuration')) {
                $configuration = RBACConfiguration::where('config_key', 'useraccess_config')->where('status', 1)->first();
               
                if ($configuration && !empty($configuration->config_value)) {
                    $content = json_decode($configuration->config_value, true);
                    if (!empty($content['layout_path'])) {
                        $layoutRelativePath = ltrim($content['layout_path'], '\\/');
                    }
                    $frontend = $content['frontend'] ?? 'bootstrap';
                }
            }
            $layoutPath = base_path(ltrim($layoutRelativePath, '\\/'));
            $layoutFile = basename($layoutPath, '.blade.php');
           
            if (file_exists(dirname($layoutPath))) {
                $this->loadViewsFrom(dirname($layoutPath), 'laravelMain');
            }
            view()->share('layout_file', $layoutFile);
        } catch (\Throwable $e) {
            // Avoid breaking console commands if database is not reachable yet
        }
    }

    public function register()
    {
        // Load migrations directly from the package (no need to publish)
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');

        // Load assets
        $this->publishes([
            __DIR__.'/assets/hierarchical' => public_path('assets/vendor/useraccess/hierarchical'),
        ], 'useraccess-assets');

        // Load views from the package
        $this->loadViewsFrom(__DIR__.'/views', 'useraccess');

        // Register commands
        $this->commands([
            InitPackageConfigCommand::class,
            InstallPackageCommand::class,
            RemovePackageCommand::class,
            UpdatePackageCommand::class,
            \RoleRight\UserAccess\Commands\InstallSsoCommand::class
        ]);
    }
}
