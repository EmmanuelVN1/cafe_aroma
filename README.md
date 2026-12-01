# Café Aroma

Para el proyecto final de Programación Web hicimos el sitio de Café Aroma. En el menú puedes buscar un café o un pan y abrir su ficha para ver la foto, la descripción y el precio en pesos. Desde **Administración** cambiamos el menú y elegimos qué recomendar en Inicio.

[Abrir Café Aroma](https://cafearoma-emmanuel.hosted.hostna.com/index.html) · [Manual de usuario en PDF](docs/Manual_Cafe_Aroma.pdf) · [Leer el manual en GitHub](docs/manual-usuario.md)

## Probarlo en Windows

Necesitas MySQL en ejecución y PHP 8.2 o posterior con `pdo_mysql`. Los comandos de PowerShell usan `C:\xampp\php\php.exe`. Si instalaste PHP en otra carpeta, ajusta esa ruta.

Si ya tenías el menú, la galería y el panel funcionando, conserva tu `api/config.php`. Para actualizar los permisos de `cafe_app`, ejecuta `database/permisos_locales.sql` como administrador en Workbench y pasa a [abrir el sitio en tu PC](#abrir-el-sitio-en-tu-pc).

### Preparar la base por primera vez

En MySQL Workbench, abre tu conexión local como administrador y ejecuta estos archivos una vez, en orden.

1. [`database/galeria.sql`](database/galeria.sql) crea la base `cafe_aroma` y carga las siete fotos de la galería.
2. [`database/productos.sql`](database/productos.sql) carga los cuatro productos del menú. El Espresso queda marcado como recomendado.
3. [`database/administradores.sql`](database/administradores.sql) crea la tabla de cuentas del panel.

En esa misma conexión, crea la cuenta que usará PHP y guarda la contraseña que te dé MySQL.

```sql
CREATE USER 'cafe_app'@'127.0.0.1' IDENTIFIED BY RANDOM PASSWORD;
```

Ejecuta [`database/permisos_locales.sql`](database/permisos_locales.sql) para que PHP pueda modificar los productos y las fotos y consultar las cuentas del panel. Copia `api/config.example.php` como `api/config.php` y pon la contraseña de `cafe_app` en `clave`. Cambia `puerto` si usas uno distinto de 3306. El archivo con tu contraseña queda fuera de Git.

### Crear el usuario del panel

Para entrar desde la página usamos otra cuenta, `admin`. Genera su contraseña en PowerShell.

```powershell
& 'C:\xampp\php\php.exe' -r '$p=bin2hex(random_bytes(16)); echo $p, PHP_EOL, password_hash($p, PASSWORD_DEFAULT), PHP_EOL;'
```

Guarda la primera línea para iniciar sesión. La segunda es el *hash* que PHP usará para comprobar la contraseña. Pégala completa en lugar de `PEGA_AQUI_EL_HASH`, conserva las comillas y ejecuta esto una vez en Workbench.

```sql
INSERT INTO cafe_aroma.administradores (usuario, clave_hash)
VALUES ('admin', 'PEGA_AQUI_EL_HASH');
```

### Abrir el sitio en tu PC

Desde la carpeta que contiene `index.html`, arranca el servidor en PowerShell.

```powershell
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8000 -t .
```

Deja abierta la terminal y visita [Inicio en tu equipo](http://127.0.0.1:8000/index.html). Al pie está **Administración**, donde puedes entrar con tu cuenta del panel.

## Cómo llega el precio del Espresso a la pantalla

El menú es un ejemplo de cómo usamos MVC. La vista es `pages/menu.html`. Al abrirla, `js/menu.js` pide los productos con `fetch`. El controlador `api/productos.php` llama al modelo `api/modelos/productos.php` para consultar MySQL. PHP devuelve la lista en JSON y JavaScript arma las tarjetas.

En Inicio, `js/recomendados.js` toma de esa misma lista los productos que marcamos en el panel. Por eso, cuando cambiamos el precio del Espresso, basta con recargar para verlo tanto en su tarjeta como en su ficha.

En la galería, `js/galeria.js` pide las fotos a `api/galeria.php`. Sus consultas están en `api/modelos/galeria.php`. Ambos modelos usan la conexión de `api/db.php` y pasan los datos del usuario como parámetros en las consultas.

| Consulta en el navegador (`GET`) | Menú | Galería |
| --- | --- | --- |
| Ver la lista | `api/productos.php` | `api/galeria.php` |
| Ver un elemento | `api/productos.php?id=espresso` | `api/galeria.php?id=1` |

En ambos módulos, `POST` agrega un registro a la lista. `PUT` lo edita y `DELETE` lo borra indicando `?id=`. La ficha conserva su enlace aunque cambie el nombre del producto. Un borrado correcto devuelve `204` sin contenido.

El acceso está en `pages/admin.php` y el formulario del catálogo en `pages/panel-productos.php`. Para guardar cambios, PHP revisa los datos y `api/sesion.php` comprueba la sesión y el token `X-CSRF-Token`. Usamos SweetAlert2 para confirmar antes de borrar un producto. La librería está en `js/vendor/` y su versión en `package.json`.

En **Contacto**, el formulario solo valida los datos en el navegador y muestra los errores junto a cada campo.

## Publicación en Hostna

En Hostna usamos PHP y MariaDB. Para publicar una copia, el alojamiento debe admitir HTTPS, sesiones de PHP, PDO MySQL y los cuatro métodos de la API.

1. Crea la base y su usuario en el alojamiento. Si el proveedor asigna el nombre, selecciona esa base y usa copias de los tres SQL anteriores. Quita la instrucción completa de `CREATE DATABASE`, ajusta los `USE` e importa los archivos en el mismo orden. Asigna los permisos de `database/permisos_locales.sql` y crea el `admin` del sitio en esa base. Ajusta también el nombre de la base en el `INSERT`.
2. Dentro de `httpdocs` sube `index.html` junto a `api`, `assets`, `css`, `js` y `pages`. Crea `api/config.php` con la conexión del alojamiento. Deja los SQL y el historial de Git fuera de la carpeta pública. Si cambia el dominio, ajusta las direcciones `canonical` y de vista previa en los HTML.
3. Comprueba que las dos listas de la API devuelvan JSON. En el panel, agrega un producto de prueba y marca **Recomendado en Inicio**. Abre Inicio en una ventana privada, pulsa **Ver detalles** y comprueba el precio. Edítalo desde el panel y recarga la ficha. Después borra el producto de prueba y revisa que desaparezca del menú y de Inicio.
