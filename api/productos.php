<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/modelos/productos.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    responder(405, ['error' => 'Método no permitido.']);
}

$slug = $_GET['id'] ?? null;

if ($slug !== null && (!is_string($slug) || !preg_match('/\A[a-z0-9][a-z0-9-]{0,63}\z/', $slug))) {
    responder(400, ['error' => 'Identificador de producto inválido.']);
}

try {
    $productos = consultarProductos(conectar(), $slug);

    if ($slug === null) {
        responder(200, $productos);
    }

    if (!$productos) {
        responder(404, ['error' => 'Producto no encontrado.']);
    }

    responder(200, $productos[0]);
} catch (Throwable $error) {
    error_log($error->getMessage());
    responder(500, ['error' => 'No se pudo consultar el menú.']);
}