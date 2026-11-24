<?php
$documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
if (!is_string($documentRoot) || $documentRoot === '') {
    return;
}

$envPath = dirname(rtrim($documentRoot, '/\\')) . DIRECTORY_SEPARATOR . '.env';
if (!is_file($envPath)) {
    return;
}

$lines = file($envPath, FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    error_log('Associa8 environment file could not be read.');
    return;
}

foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#') {
        continue;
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
    }
    if ($value === '') {
        continue;
    }

    putenv($key . '=' . $value);
    $_ENV[$key] = $value;
}
