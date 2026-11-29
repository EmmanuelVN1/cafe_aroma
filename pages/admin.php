<?php
require_once __DIR__ . '/../api/sesion.php';
require_once __DIR__ . '/../api/db.php';
require_once __DIR__ . '/../api/modelos/administradores.php';
require_once __DIR__ . '/../api/modelos/productos.php';

$enPanel = isset($_SESSION['admin_id']);
$usuario = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
$error = '';
$productos = null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $accion = $_POST['accion'] ?? '';

        if (!tokenValido($_POST['csrf'] ?? null)) {
            http_response_code(403);
            $error = 'El formulario venció. Vuelve a intentarlo.';
        } elseif ($accion === 'salir' && $enPanel) {
            cambiarAcceso(null);
        } elseif ($accion === 'entrar' && !$enPanel) {
            $clave = is_string($_POST['clave'] ?? null) ? $_POST['clave'] : '';
            $id = verificarAdministrador(conectar(), $usuario, $clave);

            if ($id !== null) {
                cambiarAcceso($id);
            }

            http_response_code(401);
            $error = 'Usuario o contraseña incorrectos.';
        } else {
            http_response_code(400);
            $error = 'La acción solicitada no está disponible.';
        }
    }

    if ($enPanel) {
        $productos = consultarProductos(conectar());
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(503);
    $error = 'No pudimos abrir la administración. Inténtalo de nuevo.';
}

$titulo = $enPanel ? 'Panel de administración' : 'Acceso de administración';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>
        <?= $titulo ?> | Café Aroma
    </title>

    <link rel="stylesheet" href="../css/styles.css">
    <script src="../js/interacciones.js" type="module"></script>
</head>

<body>
    <header class="encabezado">
        <p class="marca">Café Aroma</p>
        <button id="boton-tema" class="encabezado__boton" type="button" hidden>
            Modo oscuro
        </button>
    </header>

    <main class="pagina pagina--informativa">
        <a class="ficha__volver" href="../index.html">Volver al inicio</a>
        <h1>
            <?= $titulo ?>
        </h1>

        <?php if ($error !== ''): ?>
            <p role="alert">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <?php if ($enPanel): ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <button class="boton formulario__boton" name="accion" value="salir" type="submit">
                    Cerrar sesión
                </button>
            </form>

            <?php if ($productos !== null): ?>
                <h2>Productos del menú</h2>

                <?php if (!$productos): ?>
                    <p>Todavía no hay productos.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($productos as $producto): ?>
                            <li>
                                <?= htmlspecialchars($producto['nombre']) ?>
                                <?= $producto['recomendado'] ? ' · Recomendado en Inicio' : '' ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php endif; ?>

        <?php else: ?>
            <form class="formulario" method="post">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

                <label class="formulario__campo">
                    Usuario
                    <input class="formulario__control" name="usuario" autocomplete="username" maxlength="40" required
                        value="<?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') ?>">
                </label>

                <label class="formulario__campo">
                    Contraseña
                    <input class="formulario__control" type="password" name="clave" autocomplete="current-password"
                        maxlength="72" required>
                </label>

                <button class="boton formulario__boton" name="accion" value="entrar" type="submit">
                    Iniciar sesión
                </button>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>