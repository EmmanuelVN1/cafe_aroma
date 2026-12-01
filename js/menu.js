const formatoMoneda = new Intl.NumberFormat("es-MX", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
});

export function formatearPrecio(valor) {
    return "$" + formatoMoneda.format(valor) + " MXN";
}

export async function consultarProductos(id = null) {
    const url = new URL("../api/productos.php", import.meta.url);

    if (id !== null) {
        url.searchParams.set("id", id);
    }

    const respuesta = await fetch(url, { cache: "no-store" });
    const datos = await respuesta.json();

    if (id !== null && [400, 404].includes(respuesta.status)) {
        return null;
    }

    if (!respuesta.ok) {
        throw new Error(`HTTP ${respuesta.status}`);
    }

    if (id === null && !Array.isArray(datos)) {
        throw new Error("Se esperaba una lista de productos.");
    }

    return datos;
}

export function iniciarMenu(alCargar) {
    const lista = document.querySelector("#lista-productos");
    const estado = document.querySelector("#estado-menu");
    const reintentar = document.querySelector("#reintentar-menu");
    const buscador = document.querySelector("#buscar-producto");

    if (!lista || !estado || !reintentar || !buscador) {
        return;
    }

    async function cargarProductos() {
        estado.textContent = "Cargando menú...";
        reintentar.hidden = true;
        buscador.disabled = true;
        lista.setAttribute("aria-busy", "true");

        try {
            const productos = await consultarProductos();
            const tarjetas = productos.map((producto) => crearTarjeta(producto, "h2"));
            lista.replaceChildren(...tarjetas);
            const accesos = productos.map((producto) => {
                const item = document.createElement("li");
                const enlace = document.createElement("a");
                enlace.className = "opciones__enlace";
                enlace.href = "#" + producto.id;
                enlace.textContent = producto.nombre;
                item.append(enlace);
                return item;
            });
            document.querySelector("#accesos-productos").replaceChildren(...accesos);

            estado.textContent = productos.length === 0
                ? "Por el momento no hay productos disponibles."
                : "";

            buscador.disabled = productos.length === 0;
            alCargar();

            const destino = document.getElementById(location.hash.slice(1));

            if (destino && destino.classList.contains("producto")) {
                destino.scrollIntoView();
            }
        } catch (error) {
            lista.replaceChildren();
            document.querySelector("#accesos-productos").replaceChildren();
            estado.textContent = "No pudimos cargar el menú. Inténtalo de nuevo.";
            reintentar.hidden = false;
            console.error("Error al cargar el menú:", error);
        } finally {
            lista.setAttribute("aria-busy", "false");
        }
    }

    reintentar.addEventListener("click", cargarProductos);
    cargarProductos();
}

export function crearTarjeta(producto, nivelTitulo) {
    const textos = ["id", "nombre", "descripcion", "imagen", "alt"];

    if (!producto ||
        !textos.every((campo) => typeof producto[campo] === "string") ||
        !Number.isFinite(producto.precio) || producto.precio < 0) {
        throw new Error("Hay un producto con datos incompletos o incorrectos.");
    }

    const tarjeta = document.createElement("li");
    tarjeta.className = "producto";
    tarjeta.id = producto.id;

    const imagen = document.createElement("img");
    imagen.className = "producto__imagen";
    imagen.src = new URL(`../assets/img/${producto.imagen}`, import.meta.url).href;
    imagen.alt = producto.alt;
    imagen.width = producto.ancho;
    imagen.height = producto.alto;
    imagen.loading = "lazy";
    imagen.decoding = "async";
    tarjeta.append(imagen);

    if (producto.recomendado === true) {
        tarjeta.classList.add("producto--recomendado");

        const etiqueta = document.createElement("span");
        etiqueta.className = "producto__etiqueta";
        etiqueta.textContent = "Recomendado";
        tarjeta.append(etiqueta);
    }

    const titulo = document.createElement(nivelTitulo === "h3" ? "h3" : "h2");
    titulo.className = "producto__titulo";
    titulo.textContent = producto.nombre;

    const descripcion = document.createElement("p");
    descripcion.className = "producto__descripcion";
    descripcion.textContent = producto.descripcion;

    const precio = document.createElement("p");
    precio.className = "producto__precio";
    precio.textContent = formatearPrecio(producto.precio);

    const enlace = document.createElement("a");
    const ficha = new URL("../pages/producto.html", import.meta.url);

    ficha.searchParams.set("id", producto.id);
    enlace.href = ficha.href;
    enlace.className = "boton producto__enlace";
    enlace.textContent = "Ver detalles";
    enlace.setAttribute("aria-label", `Ver detalles de ${producto.nombre}`);

    tarjeta.append(titulo, descripcion, precio, enlace);

    return tarjeta;
}
