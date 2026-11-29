<?php

function verificarAdministrador(PDO $pdo, string $usuario, string $clave): ?int
{
    if ($usuario === '' || strlen($usuario) > 40 || $clave === '' ||
        strlen($clave) > 72 || str_contains($clave, "\0")) {
        return null;
    }

    $consulta = $pdo->prepare(
        'SELECT id, clave_hash FROM administradores WHERE usuario = ?'
    );
    $consulta->execute([$usuario]);
    $cuenta = $consulta->fetch();

    if (!$cuenta || !password_verify($clave, $cuenta['clave_hash'])) {
        return null;
    }

    return (int) $cuenta['id'];
}