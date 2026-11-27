<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Cabeceras basicas de seguridad HTTP
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/Flash.php';
require_once __DIR__ . '/I18n.php';
require_once __DIR__ . '/Validator.php';
require_once dirname(__DIR__) . '/Models/EquipoModel.php';
require_once dirname(__DIR__) . '/Models/ServicioModel.php';

I18n::init();

/**
 * Escapa cualquier salida en HTML para prevenir ataques XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Atajo para traducir textos usando el diccionario activo.
 */
function t(string $key, array $params = []): string
{
    return I18n::t($key, $params);
}

/**
 * Traduce valores ENUM de MySQL (tipo, estado, servicio) segun el idioma activo.
 */
function tEnum(string $group, string $value): string
{
    $key = 'enum_' . $group . '_' . $value;
    $translated = I18n::t($key);
    return $translated === $key ? $value : $translated;
}

/**
 * Construye una URL conservando filtros activos en $_GET y aplicando cambios.
 */
function queryUrl(array $overrides = [], ?string $targetPage = null): string
{
    $params = $_GET;
    foreach ($overrides as $key => $val) {
        if ($val === null || $val === '') {
            unset($params[$key]);
        } else {
            $params[$key] = $val;
        }
    }

    $base = $targetPage ?? basename($_SERVER['PHP_SELF']);
    $query = http_build_query($params);

    return $query !== '' ? $base . '?' . $query : $base;
}