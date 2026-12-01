<?php

function consultarProductos(PDO $pdo, ?string $slug = null): array
{
    $sql = 'SELECT slug AS id, nombre, descripcion, precio, imagen, alt, ancho, alto, recomendado
            FROM productos';
    $parametros = [];

    if ($slug !== null) {
        $sql .= ' WHERE slug = ?';
        $parametros[] = $slug;
    }

    $consulta = $pdo->prepare($sql . ' ORDER BY productos.id');
    $consulta->execute($parametros);

    $productos = [];

    foreach ($consulta as $fila) {
        $fila['precio'] = (float) $fila['precio'];
        $fila['recomendado'] = (bool) $fila['recomendado'];
        $fila['ancho'] = (int) $fila['ancho'];
        $fila['alto'] = (int) $fila['alto'];
        $productos[] = $fila;
    }

    return $productos;
}

function imagenesDelMenu(): array
{
    $archivos = glob(__DIR__ . '/../../assets/img/*') ?: [];
    $imagenes = [];
    foreach ($archivos as $ruta) {
        if (is_file($ruta) && preg_match('/\.(?:avif|webp|jpe?g|jfif|png)$/i', $ruta)) {
            $imagenes[] = basename($ruta);
        }
    }
    return $imagenes;
}

function validarProducto(object $entrada): array
{
    $limites = ['nombre' => 80, 'descripcion' => 255, 'alt' => 160];
    $valores = [];
    foreach ($limites as $campo => $maximo) {
        $texto = is_string($entrada->$campo ?? null) ? trim($entrada->$campo) : '';
        if (!preg_match('/\A.{1,' . $maximo . '}\z/us', $texto)) {
            throw new InvalidArgumentException("Revisa el campo $campo. Admite entre 1 y $maximo caracteres.");
        }
        $valores[$campo] = $texto;
    }
    $precio = $entrada->precio ?? null;
    if ((!is_string($precio) && !is_int($precio) && !is_float($precio)) ||
        !preg_match('/\A\d{1,6}(?:\.\d{1,2})?\z/', (string) $precio)) {
        throw new InvalidArgumentException('Escribe un precio entre 0 y 999999.99 con hasta dos decimales.');
    }
    $imagen = $entrada->imagen ?? null;
    if (!in_array($imagen, imagenesDelMenu(), true)) {
        throw new InvalidArgumentException('Selecciona una imagen disponible en el menú.');
    }
    $dimensiones = getimagesize(__DIR__ . '/../../assets/img/' . $imagen);
    if (!$dimensiones || !is_bool($entrada->recomendado ?? null)) {
        throw new InvalidArgumentException('Revisa la imagen y la opción Recomendado en Inicio.');
    }
    return $valores + ['precio' => $precio, 'imagen' => $imagen, 'ancho' => $dimensiones[0],
        'alto' => $dimensiones[1], 'recomendado' => (int) $entrada->recomendado];
}

function agregarProducto(PDO $pdo, string $slug, array $datos): void
{
    $consulta = $pdo->prepare('INSERT INTO productos
        (slug,nombre,descripcion,precio,imagen,alt,ancho,alto,recomendado)
        VALUES (:slug,:nombre,:descripcion,:precio,:imagen,:alt,:ancho,:alto,:recomendado)');
    $consulta->execute($datos + ['slug' => $slug]);
}

function editarProducto(PDO $pdo, string $slug, array $datos): void
{
    $consulta = $pdo->prepare('UPDATE productos SET nombre=:nombre, descripcion=:descripcion,
        precio=:precio, imagen=:imagen, alt=:alt, ancho=:ancho, alto=:alto, recomendado=:recomendado
        WHERE slug=:slug');
    $consulta->execute($datos + ['slug' => $slug]);
}

function eliminarProducto(PDO $pdo, string $slug): bool
{
    $consulta = $pdo->prepare('DELETE FROM productos WHERE slug=?');
    $consulta->execute([$slug]);
    return $consulta->rowCount() === 1;
}
