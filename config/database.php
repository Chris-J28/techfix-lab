<?php
// Lee las credenciales desde config/.env sin exponerlas en public/

$envPath = __DIR__ . '/.env';
$env = [];

if (is_readable($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $env[trim($parts[0])] = trim($parts[1]);
        }
    }
}

return [
    'host'    => $env['DB_HOST'] ?? '127.0.0.1',
    'port'    => $env['DB_PORT'] ?? '3306',
    'dbname'  => $env['DB_NAME'] ?? 'techfix_lab',
    'user'    => $env['DB_USER'] ?? 'root',
    'pass'    => $env['DB_PASS'] ?? '',
    'charset' => 'utf8mb4',
];