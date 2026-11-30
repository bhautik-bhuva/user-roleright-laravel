<?php

namespace Techaxion\UserAccess\Services;

/** Dedicated SSO wire format; never use either application's APP_KEY. */
class SsoToken
{
    private static function key(string $encoded): string
    {
        $encoded = trim($encoded);
        if (str_starts_with($encoded, 'base64:')) {
            $encoded = substr($encoded, 7);
        }
        $key = base64_decode($encoded, true);
        if ($key === false || strlen($key) !== 32) {
            throw new \RuntimeException('SSO key is not configured.');
        }

        return $key;
    }

    public static function encrypt(array $payload, string $key): string
    {
        $iv = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt(json_encode($payload, JSON_THROW_ON_ERROR), 'aes-256-gcm',
            self::key($key), OPENSSL_RAW_DATA, $iv, $tag, 'sba-sso:v1', 16);
        if ($ciphertext === false) {
            throw new \RuntimeException('SSO encryption failed.');
        }

        return 'v1.'.rtrim(strtr(base64_encode($iv.$tag.$ciphertext), '+/', '-_'), '=');
    }

    public static function decrypt(string $token, string $key, ?int $now = null): array
    {
        if (strlen($token) > 4096 || ! preg_match('/^v1\.([A-Za-z0-9_-]+)$/D', $token, $match)) {
            throw new \RuntimeException('Invalid handoff.');
        }
        $raw = base64_decode(strtr($match[1], '-_', '+/'), true);
        if ($raw === false || strlen($raw) < 29 || rtrim(strtr(base64_encode($raw), '+/', '-_'), '=') !== $match[1]) {
            throw new \RuntimeException('Invalid handoff.');
        }
        $plaintext = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', self::key($key),
            OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16), 'sba-sso:v1');
        if ($plaintext === false) {
            throw new \RuntimeException('Invalid handoff.');
        }
        $data = json_decode($plaintext, true, 8, JSON_THROW_ON_ERROR);
        $now = $now ?? time();
        if (! is_array($data) || ! is_string($data['empid'] ?? null) ||
            ! preg_match('/^[A-Za-z0-9_-]{1,100}$/D', $data['empid']) ||
            ! is_string($data['remembertoken'] ?? null) ||
            ! preg_match('/^[1-9][0-9]{0,19}$/D', $data['remembertoken']) ||
            ! is_int($data['currenttimestamp'] ?? null) ||
            $data['currenttimestamp'] > $now || $data['currenttimestamp'] <= $now - 60) {
            throw new \RuntimeException('Invalid handoff.');
        }

        return $data;
    }
}
