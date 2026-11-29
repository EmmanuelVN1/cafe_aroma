<?php

session_name('CAFEAROMASESID');

session_start([
    'use_strict_mode' => 1,
    'use_only_cookies' => 1,
    'cookie_path' => '/',
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax'
]);

header('Cache-Control: no-store');

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function tokenValido($recibido): bool
{
    return is_string($recibido) && hash_equals($_SESSION['csrf'], $recibido);
}

function cambiarAcceso(?int $id): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('No se pudo renovar la sesión.');
    }

    $_SESSION = ['csrf' => bin2hex(random_bytes(32))];

    if ($id !== null) {
        $_SESSION['admin_id'] = $id;
    }

    header('Location: admin.php', true, 303);
    exit;
}