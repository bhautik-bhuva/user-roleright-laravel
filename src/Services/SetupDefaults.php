<?php

namespace Techaxion\UserAccess\Services;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Throwable;

class SetupDefaults
{
    public function sessionGuard(): ?string
    {
        $guards = config('auth.guards', []);
        $eligible = array_keys(array_filter($guards, fn ($guard) => ($guard['driver'] ?? '') === 'session' &&
            config('auth.providers.'.($guard['provider'] ?? '').'.driver') === 'eloquent'));
        $default = config('auth.defaults.guard');

        return in_array($default, $eligible, true) ? $default : (count($eligible) === 1 ? $eligible[0] : null);
    }

    public function userTable(): ?string
    {
        try {
            $provider = Auth::guard(config('auth.defaults.guard', 'web'))->getProvider();

            return $provider instanceof EloquentUserProvider ? $provider->createModel()->getTable() : null;
        } catch (Throwable) {
            return null;
        }
    }

    public function routeName(array $candidates): ?string
    {
        $available = array_values(array_filter($candidates, fn ($name) => Route::has($name)));

        return count($available) === 1 ? $available[0] : null;
    }

    public function routePath(string $name): ?string
    {
        $route = Route::getRoutes()->getByName($name);
        if (! $route || $route->getDomain() !== null || str_contains($route->uri(), '{')) {
            return null;
        }

        return '/'.ltrim($route->uri(), '/');
    }

    public function cacheStore(): ?string
    {
        $stores = config('cache.stores', []);
        $default = config('cache.default');
        $driver = $stores[$default]['driver'] ?? null;
        if (is_string($driver) && ! in_array($driver, ['array', 'null', 'failover', 'memo'], true)) {
            return $default;
        }

        // A local file cache is a supported single-host fallback. Do not infer
        // a multi-host topology or silently select an ephemeral cache.
        return ($stores['file']['driver'] ?? null) === 'file' ? 'file' : null;
    }
}
