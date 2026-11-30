<?php

namespace Techaxion\UserAccess\Controllers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Techaxion\UserAccess\Services\SsoSettings;
use Techaxion\UserAccess\Services\SsoToken;
use Throwable;

class SsoController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        // Never report upstream exceptions: they can contain credential bodies.
        $settings = [];
        try {
            $settings = app(SsoSettings::class)->load();
            $base = rtrim((string) $settings['dashboard_base_url'], '/');
            $website = (string) $settings['website'];
            $dashboard = (string) $settings['dashboard_route'];
            $dashboardPath = (string) $settings['dashboard_path'];
            if ($settings['enabled'] !== true) {
                throw new RuntimeException('SSO unavailable.');
            }

            $guard = Auth::guard((string) $settings['guard']);
            if (! $guard instanceof SessionGuard || ! $guard->getProvider() instanceof EloquentUserProvider) {
                throw new RuntimeException('SSO requires an Eloquent session guard.');
            }
            $token = $request->query('token');
            if (! is_string($token)) {
                throw new RuntimeException('Invalid handoff.');
            }
            $key = (string) $settings['shared_key'];
            $payload = SsoToken::decrypt($token, $key, now()->timestamp);
            $store = $settings['cache_store'];
            $driver = config('cache.stores.'.$store.'.driver');
            if (! app()->environment('testing') && in_array($driver, ['array', 'null'], true)) {
                throw new RuntimeException('SSO requires persistent replay protection.');
            }
            $cache = Cache::store($store);
            $replayKey = 'useraccess:sso:used:'.hash('sha256', $token);
            if ($cache->has($replayKey)) {
                throw new RuntimeException('Already redeemed.');
            }

            $response = Http::acceptJson()->asJson()->connectTimeout(3)->timeout(8)
                ->withoutRedirecting()->withHeaders(['X-SSO-Website' => $website])
                ->post($base.'/api/v1/sso/auth-check', [
                    'empid' => $payload['empid'],
                    'remembertoken' => $payload['remembertoken'],
                ]);
            if ($response->status() !== 200 || $response->json('authenticated') !== true ||
                $response->json('website') !== $website ||
                $response->json('user.employee_code') !== $payload['empid']) {
                throw new RuntimeException('Verification failed.');
            }

            $column = (string) $settings['employee_column'];
            $active = $settings['active_column'];
            $model = $guard->getProvider()->createModel();
            $query = $model->newQuery()->where($column, $payload['empid']);
            if ($active !== null) {
                $query->where($active, $settings['active_value']);
            }
            $users = $query->limit(2)->get();
            if ($users->count() !== 1 || $users->first()->getAttribute($column) !== $payload['empid']) {
                throw new RuntimeException('No unique local account.');
            }
            // Check expiry again after the network call and consume atomically.
            SsoToken::decrypt($token, $key, now()->timestamp);
            if (! $cache->add($replayKey, true, 60)) {
                throw new RuntimeException('Already redeemed.');
            }
        } catch (Throwable) {
            // If no settings can be read, still return to the application's
            // existing conventional login page without creating an identity.
            $login = (string) ($settings['login_route'] ?? (Route::has('login') ? 'login' : 'admin.login'));

            return $this->cleanRedirect(Route::has($login) ? route($login) : url('/'));
        }

        // The normal local identity retains its existing plugin roles and rights.
        $guard->login($users->first(), false);
        $request->session()->regenerate();

        // Routes can be filtered out during guest bootstrap. The configured URI
        // is supplied separately so the next request resolves rights as the user.
        return $this->cleanRedirect(Route::has($dashboard)
            ? route($dashboard) : url($dashboardPath));
    }

    private function cleanRedirect(string $url): RedirectResponse
    {
        return redirect()->to($url)->withHeaders([
            'Cache-Control' => 'no-store',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }
}
