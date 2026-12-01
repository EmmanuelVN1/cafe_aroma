<?php

function listarFotos(PDO $pdo): array
{
    return $pdo->query('SELECT id, titulo, categoria, imagen, descripcion FROM fotos ORDER BY id')->fetchAll();
}

function buscarFoto(PDO $pdo, int $id): ?array
{
    $consulta = $pdo->prepare('SELECT id, titulo, categoria, imagen, descripcion FROM fotos WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

function guardarFoto(PDO $pdo, ?int $id, array $campos): ?array
{
    $pdo->beginTransaction();
    try {
        if ($id === null) {
            $consulta = $pdo->prepare('INSERT INTO fotos (titulo, categoria, imagen, descripcion) VALUES (?, ?, ?, ?)');
            $consulta->execute($campos);
            $id = (int) $pdo->lastInsertId();
        } else {
            $consulta = $pdo->prepare('UPDATE fotos SET titulo=?, categoria=?, imagen=?, descripcion=? WHERE id=?');
            $consulta->execute([...$campos, $id]);
        }
        $foto = buscarFoto($pdo, $id);
        $pdo->commit();
        return $foto;
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

function eliminarFoto(PDO $pdo, int $id): bool
{
    $consulta = $pdo->prepare('DELETE FROM fotos WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->rowCount() === 1;
}
