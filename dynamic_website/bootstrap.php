<?php
declare(strict_types=1);

/**
 * Lightweight environment loader and shared helpers.
 */
function load_env(string $path): array
{
    $vars = [];
    if (!is_readable($path)) {
        return $vars;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2) + [1 => '']);
        $vars[$key] = $value;
    }
    return $vars;
}

function env_value(array $env, string $key, ?string $default = null): ?string
{
    return $env[$key] ?? $default;
}

function make_pdo(array $env): PDO
{
    $dsn = env_value($env, 'DB_DSN');
    $user = env_value($env, 'DB_USER');
    $pass = env_value($env, 'DB_PASS');

    if (!$dsn || $user === null || $pass === null) {
        throw new RuntimeException('Missing database configuration in environment.');
    }

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function ensure_upload_dir(string $path): string
{
    if (!is_dir($path)) {
        mkdir($path, 0775, true);
    }
    return rtrim($path, '/\\');
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload);
    exit;
}