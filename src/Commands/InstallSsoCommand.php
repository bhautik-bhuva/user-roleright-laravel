<?php

namespace Techaxion\UserAccess\Commands;

use Illuminate\Console\Command;
use Techaxion\UserAccess\Services\SetupDefaults;
use Techaxion\UserAccess\Services\SsoSettings;
use Throwable;

class InstallSsoCommand extends Command
{
    protected $signature = 'useraccess:sso-install {--advanced : Ask for all SSO overrides} {--generate-key : Generate a dedicated key and display it once after saving} {--enable : Enable after configuring both hosts} {--disable : Disable the existing SSO configuration}';

    protected $description = 'Store Employee Dashboard SSO settings in rbac_configuration';

    public function handle(SsoSettings $repository, SetupDefaults $defaults): int
    {
        try {
            // Retain the decrypted key while allowing advanced setup to repair
            // a guard/cache setting that is no longer available in this app.
            $settings = $repository->load(false);
            $existing = true;
        } catch (Throwable) {
            try {
                if ($repository->exists()) {
                    $this->error('Existing SSO settings cannot be read. Restore them before reconfiguring; the saved key has not been changed.');

                    return self::FAILURE;
                }
            } catch (Throwable) {
                $this->error('Cannot read the SSO configuration table. Install the package tables and check database access.');

                return self::FAILURE;
            }
            $settings = $repository->defaults();
            $existing = false;
        }
        $generatedKey = null;
        if (($this->option('disable') && ($this->option('enable') || $this->option('generate-key'))) ||
            ($this->option('enable') && $this->option('generate-key'))) {
            $this->error('Use --enable, --disable or --generate-key separately.');

            return self::FAILURE;
        }
        if ($this->option('disable') || $this->option('enable')) {
            if ($settings['shared_key'] === '') {
                $this->error('No readable SSO configuration exists.');

                return self::FAILURE;
            }
            $settings['enabled'] = (bool) $this->option('enable');
        } else {
            foreach ([
                'dashboard_base_url' => 'Employee Dashboard HTTPS API base URL',
                'website' => 'Exact sso_login.website value for this platform',
            ] as $name => $label) {
                $settings[$name] = $this->ask($label, $settings[$name]);
            }
            if (! $existing) {
                $settings['guard'] = $defaults->sessionGuard();
                $settings['login_route'] = $defaults->routeName(['admin.login', 'login']);
                $settings['dashboard_route'] = $defaults->routeName(['admin.dashboard', 'dashboard']);
                $settings['dashboard_path'] = $settings['dashboard_route']
                    ? $defaults->routePath($settings['dashboard_route']) : null;
                $settings['cache_store'] = $defaults->cacheStore();
            }
            $originalDashboard = $settings['dashboard_route'];
            foreach ([
                'guard' => 'Local session guard',
                'employee_column' => 'Local employee ID column',
                'login_route' => 'Password login route name',
                'dashboard_route' => 'Dashboard route name',
                'dashboard_path' => 'Dashboard path (used when guest routes are filtered)',
                'cache_store' => 'Persistent atomic replay cache store',
            ] as $name => $label) {
                // Resolve the path after an ambiguous dashboard name is supplied.
                if ($name === 'dashboard_path' && (! $existing || $settings['dashboard_route'] !== $originalDashboard)) {
                    $settings[$name] = $defaults->routePath($settings['dashboard_route']) ?? $settings[$name];
                }
                if ($this->option('advanced') || $settings[$name] === null || $settings[$name] === '') {
                    $settings[$name] = $this->ask($label, $settings[$name]);
                }
            }
            if ($this->option('advanced')) {
                $settings['active_column'] = $this->ask('Optional local active column (leave empty if unused)', $settings['active_column']) ?: null;
                if ($settings['active_column'] !== null) {
                    $settings['active_value'] = $this->ask('Active account value', $settings['active_value']);
                }
            }
            if ($this->option('generate-key') || (! $existing && ! $this->option('advanced'))) {
                $settings['shared_key'] = $generatedKey = 'base64:'.base64_encode(random_bytes(32));
            } elseif ($this->option('advanced')) {
                $secret = $this->secret('Dedicated base64 32-byte SSO key (leave empty to retain existing key)');
                if (is_string($secret) && $secret !== '') {
                    $settings['shared_key'] = $secret;
                } elseif ($settings['shared_key'] === '') {
                    $settings['shared_key'] = $generatedKey = 'base64:'.base64_encode(random_bytes(32));
                }
            }
            $settings['enabled'] = false;
        }
        try {
            // This command never receives or changes Dashboard's SHARED_KEY.
            $repository->validate($settings);
            $repository->save($settings);
        } catch (Throwable) {
            $this->error('SSO settings were not saved. Check the URLs, guard, columns, routes, cache store, dedicated key and database access.');

            return self::FAILURE;
        }
        $this->info('SSO settings saved in rbac_configuration (useraccess_sso_config).');
        $this->line('The dedicated key is encrypted at rest.');
        $this->line('Using guard '.$settings['guard'].', employee field '.$settings['employee_column'].', login '.$settings['login_route'].', dashboard '.$settings['dashboard_path'].', cache '.$settings['cache_store'].'.');
        if ($generatedKey !== null) {
            $this->warn('Copy this dedicated key to the matching Employee Dashboard SSO_<HOST_LABEL>_SHARED_KEY. Its environment has not been changed.');
            $this->line($generatedKey);
        }
        $this->line($settings['enabled'] ? 'SSO is enabled. Verify a fresh Dashboard launch on the deployed hosts.' : 'SSO remains disabled. Configure both hosts and verify before using --enable.');
        $this->line('Map unique existing local employee IDs and assign plugin roles/rights, including dashboard access.');
        $this->line('Use database sessions for the plugin and a shared atomic replay cache for multiple hosts.');
        $this->line('Keep route caching disabled: php artisan route:clear. Password login is unchanged.');

        return self::SUCCESS;
    }
}
