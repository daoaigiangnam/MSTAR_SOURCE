<?php
declare(strict_types=1);

namespace MTechcare\\SecureAccess\\Core;

final class SecureCookiePolicy
{
    /**
     * Secure cookies are enabled for direct HTTPS requests, HTTPS APP_URL deployments,
     * or explicitly configured TLS-terminating reverse-proxy deployments.
     *
     * Forwarded headers are intentionally not trusted here: PHP-FPM sees the Nginx
     * container as REMOTE_ADDR, not the original client or edge proxy.
     */
    public static function shouldUseSecureCookie(array $server, string $appUrl, bool $forceSecure = false): bool
    {
        if ($forceSecure) {
            return true;
        }

        $https = strtolower((string)($server['HTTPS'] ?? ''));
        if ($https !== '' && $https !== 'off' && $https !== '0') {
            return true;
        }

        $scheme = parse_url($appUrl, PHP_URL_SCHEME);
        return is_string($scheme) && strtolower($scheme) === 'https';
    }
}
