<?php
// Cookie de session : inaccessible au JavaScript, non envoyé depuis d'autres sites.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    // HTTPS direct, ou terminé par le proxy Tailscale qui transmet X-Forwarded-Proto.
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    ini_set('session.cookie_secure', $https ? '1' : '0');
}

/**
 * Paramètres de connexion à la base, fournis par les variables d'environnement
 * DB_HOST, DB_NAME, DB_USER, DB_PASSWORD (voir compose.yaml).
 */
function db_config(): array
{
    return [
        'host'     => getenv('DB_HOST') ?: '',
        'name'     => getenv('DB_NAME') ?: '',
        'user'     => getenv('DB_USER') ?: '',
        'password' => getenv('DB_PASSWORD') ?: '',
    ];
}
