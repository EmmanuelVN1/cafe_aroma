import { consultarProductos } from "./menu.js";
import Swal from "./vendor/sweetalert2.esm.all.min.js";

const form = document.querySelector("#form-producto");
const editor = document.querySelector("#editor-producto");
const lista = document.querySelector("#productos-admin");
const estado = document.querySelector("#estado-admin");
const error = document.querySelector("#error-producto");
const agregar = document.querySelector("#agregar-producto");
let editando = null;
let origen = agregar;
let ocupado = false;

async function cambiarProducto(metodo, id, datos) {
    const url = new URL("../api/productos.php", import.meta.url);
    if (id !== null) url.searchParams.set("id", id);
    const respuesta = await fetch(url, {
        method: metodo,
        headers: { "Content-Type": "application/json", "X-CSRF-Token": form.dataset.csrf },
        body: datos ? JSON.stringify(datos) : undefined
    });
    if (!respuesta.ok) {
        const problema = await respuesta.json();
        throw new Error(problema.error || "No se pudo guardar el cambio.");
    }
}

function abrirEditor(producto, boton) {
    origen = boton;
    editando = producto?.id ?? null;
    form.reset();
    estado.textContent = "";
    error.textContent = "";
    for (const campo of ["nombre", "descripcion", "precio", "imagen", "alt"]) {
        form.elements.namedItem(campo).value = producto?.[campo] ?? "";
    }
    form.elements.slug.value = editando ?? "";
    form.elements.slug.readOnly = editando !== null;
    form.elements.recomendado.checked = producto?.recomendado === true;
    document.querySelector("#titulo-editor").textContent = producto ? "Editar producto" : "Agregar producto";
    editor.hidden = false;
    form.elements.nombre.focus();
}

agregar.addEventListener("click", () => {
    if (!ocupado) abrirEditor(null, agregar);
});

document.querySelector("#cancelar-edicion").addEventListener("click", () => {
    if (ocupado) return;
    editor.hidden = true;
    origen.focus();
});

lista.addEventListener("click", async (evento) => {
    const boton = evento.target.closest("button[data-accion]");
    if (!boton || ocupado) return;
    const fila = boton.closest("li[data-id]");
    ocupado = true;
    try {
        if (boton.dataset.accion === "editar") {
            const producto = await consultarProductos(fila.dataset.id);
            if (!producto) throw new Error("El producto ya no existe. Recarga la lista.");
            abrirEditor(producto, boton);
        } else {
            const respuesta = await Swal.fire({
                title: "¿Eliminar este producto?",
                text: fila.querySelector(".admin__nombre").textContent,
                icon: "warning",
                showCancelButton: true,
                focusCancel: true,
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar",
                background: "var(--color-superficie)",
                color: "var(--color-texto)",
                confirmButtonColor: "#743c28",
                heightAuto: false
            });
            if (respuesta.isConfirmed) {
                await cambiarProducto("DELETE", fila.dataset.id);
                location.reload();
            }
        }
    } catch (problema) {
        estado.textContent = problema.message;
    } finally {
        ocupado = false;
    }
});

form.addEventListener("submit", async (evento) => {
    evento.preventDefault();
    if (ocupado) return;
    error.textContent = "";
    for (const nombre of ["nombre", "slug", "descripcion", "alt"]) {
        const campo = form.elements.namedItem(nombre);
        campo.value = campo.value.trim();
    }
    if (!form.reportValidity()) return;
    const datos = Object.fromEntries(new FormData(form));
    datos.recomendado = form.elements.recomendado.checked;
    if (editando !== null) delete datos.slug;
    ocupado = true;
    const guardar = form.querySelector("button[type=submit]");
    guardar.disabled = true;
    try {
        await cambiarProducto(editando === null ? "POST" : "PUT", editando, datos);
        location.reload();
    } catch (problema) {
        error.textContent = problema.message;
    } finally {
        guardar.disabled = false;
        ocupado = false;
    }
});
