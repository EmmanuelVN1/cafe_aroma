<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/modelos/productos.php';

$metodo = $_SERVER['REQUEST_METHOD'];
if (!in_array($metodo, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    responder(405, ['error' => 'Método no permitido.']);
}
if ($metodo !== 'GET') {
    require_once __DIR__ . '/sesion.php';
    autorizarEscritura();
}

$slug = $_GET['id'] ?? null;
$patron = '/\A[a-z0-9][a-z0-9-]{0,63}\z/';
if (($slug !== null && (!is_string($slug) || !preg_match($patron, $slug))) ||
    ($slug === null && in_array($metodo, ['PUT', 'DELETE'], true)) ||
    ($slug !== null && $metodo === 'POST')) {
    responder(400, ['error' => 'Revisa el identificador del enlace.']);
}

try {
    $pdo = conectar();
    if ($metodo === 'GET') {
        $productos = consultarProductos($pdo, $slug);
        if ($slug === null) {
            responder(200, $productos);
        }
        if (!$productos) {
            responder(404, ['error' => 'Producto no encontrado.']);
        }
        responder(200, $productos[0]);
    }

    if ($metodo === 'DELETE') {
        if (!eliminarProducto($pdo, $slug)) {
            responder(404, ['error' => 'Producto no encontrado.']);
        }
        $_SESSION['aviso_producto'] = 'Producto eliminado.';
        http_response_code(204);
        exit;
    }

    $entrada = json_decode(file_get_contents('php://input'));
    if (!is_object($entrada)) {
        responder(422, ['error' => 'Envía los datos del producto como un objeto JSON.']);
    }
    $datos = validarProducto($entrada);
    if ($metodo === 'POST') {
        $slug = $entrada->slug ?? null;
        if (!is_string($slug) || !preg_match($patron, $slug)) {
            responder(422, ['error' => 'Usa de 1 a 64 letras minúsculas, números o guiones para el identificador.']);
        }
    }
    $pdo->beginTransaction();
    if ($metodo === 'POST') {
        agregarProducto($pdo, $slug, $datos);
    } else {
        editarProducto($pdo, $slug, $datos);
    }
    $productos = consultarProductos($pdo, $slug);
    $pdo->commit();
    if (!$productos) {
        responder(404, ['error' => 'Producto no encontrado.']);
    }
    $_SESSION['aviso_producto'] = $metodo === 'POST' ? 'Producto agregado.' : 'Cambios guardados.';
    responder($metodo === 'POST' ? 201 : 200, $productos[0]);
} catch (InvalidArgumentException $error) {
    responder(422, ['error' => $error->getMessage()]);
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($error instanceof PDOException && ($error->errorInfo[1] ?? null) == 1062) {
        responder(409, ['error' => 'Ese identificador ya existe. Elige otro.']);
    }
    error_log($error->getMessage());
    responder(500, ['error' => 'No se pudo leer o guardar el menú. Inténtalo de nuevo.']);
}
