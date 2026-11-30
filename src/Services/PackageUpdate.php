<?php

namespace Techaxion\UserAccess\Services;

use Composer\InstalledVersions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PackageUpdate
{
    private const PACKAGE = 'techaxion/user-roleright-laravel';
    private const PACKAGIST_PACKAGE = 'https://packagist.org/packages/'.self::PACKAGE;
    private const PACKAGIST_METADATA = 'https://repo.packagist.org/p2/'.self::PACKAGE.'.json';

    public function available(): ?array
    {
        if (! InstalledVersions::isInstalled(self::PACKAGE)) {
            return null;
        }

        $installed = InstalledVersions::getPrettyVersion(self::PACKAGE);
        if (! is_string($installed) || ! preg_match('/^v?\d+\.\d+\.\d+(?:[-.][\w.-]+)?$/iD', $installed)) {
            return null;
        }

        try {
            $latest = Cache::remember('useraccess:packagist-latest-version', 900, fn () => $this->latestVersion());
        } catch (\Exception) {
            return null;
        }

        if (! $latest || ! version_compare(ltrim($latest, 'vV'), ltrim($installed, 'vV'), '>')) {
            return null;
        }

        return [
            'installed' => $installed,
            'latest' => $latest,
            'url' => self::PACKAGIST_PACKAGE,
        ];
    }

    private function latestVersion(): string
    {
        try {
            $response = Http::acceptJson()
                ->withUserAgent('Techaxion UserAccess (mailto:bhargav.bhuva@techaxion.com)')
                ->connectTimeout(1)->timeout(2)->withoutRedirecting()
                ->get(self::PACKAGIST_METADATA);
        } catch (\Illuminate\Http\Client\ConnectionException) {
            return '';
        }

        $versions = $response->ok() ? $response->json('packages.'.self::PACKAGE, []) : [];
        if (! is_array($versions)) {
            return '';
        }

        $latest = '';
        foreach ($versions as $release) {
            $version = $release['version'] ?? null;
            if (is_string($version) && preg_match('/^v?\d+\.\d+\.\d+$/iD', $version)
                && ($latest === '' || version_compare(ltrim($version, 'vV'), ltrim($latest, 'vV'), '>'))) {
                $latest = $version;
            }
        }

        return $latest;
    }
}
