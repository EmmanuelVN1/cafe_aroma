import { consultarProductos, formatearPrecio } from "./menu.js";

const id = new URLSearchParams(location.search).get("id");
const estado = document.querySelector("#estado-producto");
const reintentar = document.querySelector("#reintentar-producto");

async function cargarFicha() {
    reintentar.hidden = true;

    if (!id) {
        estado.textContent = "Elige un producto desde el menú para ver sus detalles.";
        return;
    }

    estado.textContent = "Cargando producto…";

    try {
        const producto = await consultarProductos(id);

        if (!producto) {
            estado.textContent = "No encontramos ese producto en el menú.";
            return;
        }

        document.querySelector("#nombre-producto").textContent = producto.nombre;
        document.title = `${producto.nombre} | Café Aroma`;

        document.querySelector("#descripcion-producto").textContent = producto.descripcion;
        document.querySelector("#precio-producto").textContent = formatearPrecio(producto.precio);
        document.querySelector("#etiqueta-producto").hidden = !producto.recomendado;

        const imagen = document.querySelector("#imagen-producto");
        imagen.src = new URL(`../assets/img/${producto.imagen}`, import.meta.url).href;
        imagen.alt = producto.alt;
        imagen.width = producto.ancho;
        imagen.height = producto.alto;

        document.querySelector("#volver-menu").href =
            `menu.html#${encodeURIComponent(producto.id)}`;

        document.querySelector("#ficha-producto").hidden = false;
        estado.textContent = "";
    } catch {
        estado.textContent = "No pudimos cargar el producto. Inténtalo de nuevo.";
        reintentar.hidden = false;
    }
}

reintentar.addEventListener("click", cargarFicha);
cargarFicha();
