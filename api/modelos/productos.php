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