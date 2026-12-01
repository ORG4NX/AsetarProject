<?php
/**
 * Paramètres de connexion à la base.
 * Ordre : variables d'environnement DB_* (Docker), sinon config.local.php (non versionné).
 */
function db_config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $local = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];
        $cfg = [];
        foreach (['host' => 'DB_HOST', 'name' => 'DB_NAME', 'user' => 'DB_USER', 'password' => 'DB_PASSWORD'] as $key => $env) {
            $value = getenv($env);
            $cfg[$key] = $value !== false ? $value : ($local[$key] ?? '');
        }
    }
    return $cfg;
}
