<?php if (empty($_SESSION['admin_id'])) { http_response_code(403); exit; } ?>
<section id="gestion-productos" aria-labelledby="titulo-catalogo">
    <h2 id="titulo-catalogo">Productos del menú</h2>
    <p id="estado-admin" role="status"><?= htmlspecialchars($_SESSION['aviso_producto'] ?? '') ?></p>
    <?php unset($_SESSION['aviso_producto']); ?>
    <div class="admin__acciones">
        <button class="boton" id="agregar-producto" type="button">Agregar producto</button>
        <a class="ficha__volver" href="galeria.html">Administrar galería</a>
    </div>
    <?php if (!$productos): ?><p>Todavía no hay productos.</p><?php endif; ?>
    <ul class="admin__lista" id="productos-admin">
        <?php foreach ($productos as $producto): ?>
            <li data-id="<?= htmlspecialchars($producto['id'], ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <strong class="admin__nombre"><?= htmlspecialchars($producto['nombre']) ?></strong>
                    <span>$<?= number_format($producto['precio'], 2) ?> MXN</span>
                    <?= $producto['recomendado'] ? '<span>Recomendado en Inicio</span>' : '' ?>
                </div>
                <div class="admin__acciones">
                    <button type="button" data-accion="editar">Editar</button>
                    <button type="button" data-accion="eliminar">Eliminar</button>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <section id="editor-producto" aria-labelledby="titulo-editor" hidden>
        <h3 id="titulo-editor">Agregar producto</h3>
        <form class="formulario" id="form-producto" data-csrf="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <label class="formulario__campo">Nombre
                <input class="formulario__control" name="nombre" maxlength="80" required>
            </label>
            <label class="formulario__campo">Identificador del enlace
                <input class="formulario__control" name="slug" maxlength="64" required
                    pattern="[a-z0-9][a-z0-9\-]{0,63}" aria-describedby="ayuda-id">
            </label>
            <small id="ayuda-id">Usa minúsculas, números o guiones, por ejemplo moka-frio. Se conserva al editar.</small>
            <label class="formulario__campo">Descripción
                <textarea class="formulario__control" name="descripcion" maxlength="255" required rows="3"></textarea>
            </label>
            <label class="formulario__campo">Precio en pesos mexicanos
                <input class="formulario__control" name="precio" type="number" min="0" max="999999.99" step="0.01" required>
            </label>
            <label class="formulario__campo">Imagen del producto
                <select class="formulario__control" name="imagen" required>
                    <option value="">Elige una imagen</option>
                    <?php foreach (imagenesDelMenu() as $imagen): ?>
                        <option value="<?= htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($imagen) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="formulario__campo">Texto alternativo de la imagen
                <input class="formulario__control" name="alt" maxlength="160" required>
            </label>
            <label><input type="checkbox" name="recomendado"> Recomendado en Inicio</label>
            <p id="error-producto" role="alert"></p>
            <div class="admin__acciones">
                <button class="boton" type="submit">Guardar producto</button>
                <button type="button" id="cancelar-edicion">Cancelar</button>
            </div>
        </form>
    </section>
    <noscript>Activa JavaScript para administrar los productos.</noscript>
</section>
