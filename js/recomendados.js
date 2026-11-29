import { consultarProductos, crearTarjeta } from "./menu.js";

const lista = document.querySelector("#lista-recomendados");
const estado = document.querySelector("#estado-recomendados");
const reintentar = document.querySelector("#reintentar-recomendados");

async function cargarRecomendados() {
    estado.textContent = "Cargando recomendados…";
    reintentar.hidden = true;
    lista.setAttribute("aria-busy", "true");

    try {
        const productos = await consultarProductos();

        const tarjetas = productos
            .filter((producto) => producto.recomendado === true)
            .map((producto) => crearTarjeta(producto, "h3"));

        lista.replaceChildren(...tarjetas);

        estado.textContent = tarjetas.length
            ? ""
            : "Por ahora no hay productos recomendados.";
    } catch {
        lista.replaceChildren();
        estado.textContent = "No pudimos cargar los recomendados. Inténtalo de nuevo.";
        reintentar.hidden = false;
    } finally {
        lista.setAttribute("aria-busy", "false");
    }
}

reintentar.addEventListener("click", cargarRecomendados);
cargarRecomendados();