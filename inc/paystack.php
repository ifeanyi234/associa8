<?php
require_once __DIR__ . '/env.php';

/** Paystack secret key (sk_...). Set ASSOCIA8_PAYSTACK_SECRET in .env. */
function associa8_paystack_secret(): string
{
    return trim(associa8_env('ASSOCIA8_PAYSTACK_SECRET', associa8_env('PAYSTACK_SECRET_KEY')));
}

/** Paystack public key (pk_...). Set ASSOCIA8_PAYSTACK_PUBLIC in .env. */
function associa8_paystack_public_key(): string
{
    return trim(associa8_env('ASSOCIA8_PAYSTACK_PUBLIC', associa8_env('PAYSTACK_PUBLIC_KEY')));
}

function associa8_paystack_enabled(): bool
{
    return associa8_paystack_secret() !== '';
}

/**
 * Optional Paystack Plan code for automatic monthly renewal of an Associa8 plan
 * (ASSOCIA8_PAYSTACK_PLAN_BASIC / _PROFESSIONAL / _ELITE). Empty = one-off monthly payments.
 */
function associa8_paystack_plan_code(string $planKey): string
{
    if (!preg_match('/^[a-z_]+$/', $planKey)) {
        return '';
    }
    return trim(associa8_env('ASSOCIA8_PAYSTACK_PLAN_' . strtoupper($planKey)));
}

/** Checks the x-paystack-signature header (HMAC-SHA512 of the raw body with the secret key). */
function associa8_paystack_valid_signature(string $rawBody, string $signature): bool
{
    $secret = associa8_paystack_secret();
    if ($secret === '' || $signature === '') {
        return false;
    }
    return hash_equals(hash_hmac('sha512', $rawBody, $secret), strtolower(trim($signature)));
}

/**
 * Absolute base URL of the application, e.g. https://example.com/associa8.
 * Uses ASSOCIA8_APP_URL when set (recommended in production, behind proxies);
 * otherwise derives it from the request and the app's location under the document root.
 */
function associa8_app_url(): string
{
    $configured = rtrim(associa8_env('ASSOCIA8_APP_URL'), '/');
    if ($configured !== '' && preg_match('#^https?://#i', $configured)) {
        return $configured;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
    if (!preg_match('/^(?:[A-Za-z0-9.-]+|\[[A-Fa-f0-9:]+\])(?::[0-9]{1,5})?$/', $host)) {
        error_log('Associa8 app URL used an invalid request host.');
        $host = 'localhost';
    }

    $basePath = '';
    $docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $appRoot = realpath(dirname(__DIR__));
    if ($docRoot !== false && $appRoot !== false && strpos($appRoot, $docRoot) === 0) {
        $basePath = str_replace(DIRECTORY_SEPARATOR, '/', substr($appRoot, strlen($docRoot)));
    }

    return ($https ? 'https' : 'http') . '://' . $host . rtrim($basePath, '/');
}

/** Kept for existing callers (member dues and events). */
function associa8_paystack_base_url(): string
{
    return associa8_app_url();
}

function associa8_paystack_request(string $path, array $payload = [], string $method = 'POST'): ?array
{
    $secretKey = associa8_paystack_secret();
    if ($secretKey === '') {
        return null;
    }

    $url = 'https://api.paystack.co/' . ltrim($path, '/');
    $body = json_encode($payload, JSON_UNESCAPED_SLASHES);
    $headers = [
        'Authorization: Bearer ' . $secretKey,
        'Content-Type: application/json',
        'Accept: application/json',
    ];

    if (function_exists('curl_init')) {
        $ch = curl_init();
        if ($ch === false) {
            return null;
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        if ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false || $curlError !== '') {
            error_log('Paystack request failed for ' . $path . ': ' . $curlError);
            return null;
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : null;
    }

    $contextOptions = [
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers) . "\r\n",
            'content' => $method !== 'GET' ? $body : '',
            'ignore_errors' => true,
            'timeout' => 30,
        ],
    ];

    $streamContext = stream_context_create($contextOptions);
    $response = @file_get_contents($url, false, $streamContext);
    if ($response === false) {
        $lastError = error_get_last();
        error_log('Paystack request failed for ' . $path . ': ' . (string) ($lastError['message'] ?? 'stream request failed'));
        return null;
    }

    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : null;
}

function associa8_paystack_initialize_checkout(int $amountKobo, string $email, string $reference, string $callbackUrl, array $metadata = [], string $planCode = ''): ?string
{
    $payload = [
        'email' => $email,
        'amount' => (string) $amountKobo,
        'currency' => 'NGN',
        'reference' => $reference,
        'callback_url' => $callbackUrl,
        'metadata' => $metadata,
    ];
    if ($planCode !== '') {
        // Paystack creates a recurring subscription on this plan after the first charge.
        $payload['plan'] = $planCode;
    }
    $response = associa8_paystack_request('transaction/initialize', $payload, 'POST');

    if (!is_array($response) || (($response['status'] ?? false) !== true)) {
        error_log('Paystack initialization failed: ' . json_encode($response));
        return null;
    }

    $authorizationUrl = (string) ($response['data']['authorization_url'] ?? '');
    return $authorizationUrl !== '' ? $authorizationUrl : null;
}

function associa8_paystack_verify_reference(string $reference): ?array
{
    $response = associa8_paystack_request('transaction/verify/' . rawurlencode($reference), [], 'GET');
    if (!is_array($response) || (($response['status'] ?? false) !== true)) {
        error_log('Paystack verification failed for reference ' . $reference . ': ' . json_encode($response));
        return null;
    }

    return $response['data'] ?? null;
}
