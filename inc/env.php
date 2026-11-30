<?php
/**
 * Loads configuration and secrets from a .env file into the environment.
 *
 * Lookup order (first value found wins; real environment variables always win):
 *   1. Variables already set by the server, PHP-FPM or Docker (env_file / environment)
 *   2. <project root>/.env            e.g. /Applications/MAMP/htdocs/associa8/.env
 *   3. <parent of document root>/.env (legacy location, outside the web root)
 *
 * The project-root .env is blocked from web access by .htaccess (and the Docker
 * Apache config). Never commit .env; copy .env.example instead.
 */

if (!function_exists('associa8_load_env_file')) {
    function associa8_load_env_file(string $envPath): void
    {
        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            error_log('Associa8 environment file could not be read: ' . basename($envPath));
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            if (strncmp($line, 'export ', 7) === 0) {
                $line = trim(substr($line, 7));
            }

            $separator = strpos($line, '=');
            if ($separator === false) {
                continue;
            }

            $key = trim(substr($line, 0, $separator));
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $key) || getenv($key) !== false) {
                continue;
            }

            $value = trim(substr($line, $separator + 1));
            if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
                $value = substr($value, 1, -1);
            } else {
                // Allow trailing comments on unquoted values: KEY=value # comment
                $value = trim((string) preg_replace('/\s+#.*$/', '', $value));
            }
            if ($value === '') {
                continue;
            }

            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }

    function associa8_env(string $key, string $default = ''): string
    {
        $value = getenv($key);
        if ($value === false && isset($_ENV[$key])) {
            $value = (string) $_ENV[$key];
        }
        return ($value === false || $value === '') ? $default : (string) $value;
    }
}

if (!defined('ASSOCIA8_ENV_LOADED')) {
    define('ASSOCIA8_ENV_LOADED', true);
    associa8_load_env_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');

    $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    if (is_string($documentRoot) && $documentRoot !== '') {
        associa8_load_env_file(dirname(rtrim($documentRoot, '/\\')) . DIRECTORY_SEPARATOR . '.env');
    }
}
