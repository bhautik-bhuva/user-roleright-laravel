<?php

namespace Techaxion\UserAccess\Services;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;
use Techaxion\UserAccess\Models\RBACConfiguration;

class SsoSettings
{
    public const CONFIG_KEY = 'useraccess_sso_config';

    public function exists(): bool
    {
        return RBACConfiguration::where('config_key', self::CONFIG_KEY)->exists();
    }

    public function defaults(): array
    {
        return [
            'enabled' => false,
            'dashboard_base_url' => '',
            'website' => '',
            'shared_key' => '',
            'cache_store' => 'file',
            'guard' => 'web',
            'employee_column' => 'emp_id',
            'active_column' => null,
            'active_value' => '1',
            'login_route' => 'login',
            'dashboard_route' => 'dashboard',
            'dashboard_path' => '/dashboard',
        ];
    }

    public function load(bool $validate = true): array
    {
        $rows = RBACConfiguration::where('config_key', self::CONFIG_KEY)->where('status', 1)->limit(2)->get();
        if ($rows->count() !== 1) {
            throw new RuntimeException('SSO settings unavailable.');
        }
        $stored = json_decode($rows->first()->config_value, true, 16, JSON_THROW_ON_ERROR);
        if (! is_array($stored) || ($stored['key_format'] ?? '') !== 'laravel-encrypted:v1') {
            throw new RuntimeException('Invalid SSO settings.');
        }
        $settings = array_replace($this->defaults(), array_intersect_key($stored, $this->defaults()));
        $settings['shared_key'] = Crypt::decryptString($settings['shared_key']);
        if ($validate) {
            $this->validate($settings);
        }

        return $settings;
    }

    public function save(array $settings): void
    {
        $settings = array_replace($this->defaults(), array_intersect_key($settings, $this->defaults()));
        $this->validate($settings);
        // Validate the dedicated key without ever printing it or using a remote API.
        SsoToken::encrypt([], $settings['shared_key']);
        $settings['shared_key'] = Crypt::encryptString($settings['shared_key']);
        $settings['key_format'] = 'laravel-encrypted:v1';
        $rows = RBACConfiguration::where('config_key', self::CONFIG_KEY)->limit(2)->get();
        if ($rows->count() > 1) {
            throw new RuntimeException('Duplicate SSO settings.');
        }
        RBACConfiguration::updateOrCreate(['config_key' => self::CONFIG_KEY], [
            'name' => 'Employee Dashboard SSO',
            'config_value' => json_encode($settings, JSON_THROW_ON_ERROR),
            'user_visibility' => 0,
            'status' => 1,
        ]);
    }

    public function validate(array $settings): void
    {
        $base = $settings['dashboard_base_url'];
        if (! is_bool($settings['enabled']) || ! filter_var($base, FILTER_VALIDATE_URL) ||
            parse_url($base, PHP_URL_SCHEME) !== 'https' ||
            parse_url($base, PHP_URL_USER) || parse_url($base, PHP_URL_PASS) ||
            parse_url($base, PHP_URL_QUERY) || parse_url($base, PHP_URL_FRAGMENT) ||
            ! is_string($settings['website']) || $settings['website'] === '' || strlen($settings['website']) > 2048) {
            throw new RuntimeException('Invalid SSO endpoint configuration.');
        }
        if (! is_string($settings['employee_column']) || $settings['employee_column'] === '') {
            throw new RuntimeException('Invalid SSO employee column.');
        }
        foreach ([$settings['employee_column'], $settings['active_column']] as $column) {
            if ($column !== null && ! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $column)) {
                throw new RuntimeException('Invalid SSO employee column.');
            }
        }
        $path = $settings['dashboard_path'];
        if (! is_string($path) || ! str_starts_with($path, '/') || str_starts_with($path, '//') ||
            str_contains($path, '\\') || preg_match('/[?#\x00-\x20]/', $path) ||
            ! is_string($settings['dashboard_route']) || $settings['dashboard_route'] === '' ||
            ! is_string($settings['login_route']) || $settings['login_route'] === '') {
            throw new RuntimeException('Invalid SSO destinations.');
        }
        $guard = Auth::guard($settings['guard']);
        if (! $guard instanceof SessionGuard || ! $guard->getProvider() instanceof EloquentUserProvider) {
            throw new RuntimeException('SSO requires an Eloquent session guard.');
        }
        $driver = config('cache.stores.'.$settings['cache_store'].'.driver');
        if (! is_string($driver) || (! app()->environment('testing') && in_array($driver, ['array', 'null'], true))) {
            throw new RuntimeException('SSO requires a persistent replay cache.');
        }
    }
}
