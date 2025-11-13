// script.js

document.addEventListener("DOMContentLoaded", () => {
    const frmProducto   = document.getElementById("frmProducto");
    const btnAccion     = document.getElementById("btnAccion");
    const btnNuevo      = document.getElementById("btnNuevo");
    const btnBuscar     = document.getElementById("btnBuscar");
    const tbodyProductos = document.getElementById("tbodyProductos");

    const inputId       = document.getElementById("id");
    const inputCodigo   = document.getElementById("codigo");
    const inputProducto = document.getElementById("producto");
    const inputPrecio   = document.getElementById("precio");
    const inputCantidad = document.getElementById("cantidad");
    const inputCodigoBuscar = document.getElementById("codigoBuscar");

    // Cargar lista al iniciar
    ListarProductos();

    // Evento submit del formulario
    frmProducto.addEventListener("submit", async (e) => {
        e.preventDefault();

        let accion = "";
        if (inputId.value) {
            accion = "Modificar";
        } else {
            accion = "Guardar";
        }

        await enviarAccion(accion);
    });

    // Botón Nuevo
    btnNuevo.addEventListener("click", () => {
        limpiarFormulario();
    });

    // Botón Buscar
    btnBuscar.addEventListener("click", async () => {
        const codigo = inputCodigoBuscar.value.trim();
        if (!codigo) {
            Swal.fire("Atención", "Ingrese un código para buscar", "warning");
            return;
        }

        const formData = new FormData();
        formData.append("Accion", "Buscar");
        formData.append("codigo", codigo);

        try {
            const resp = await fetch("registrar.php", {
                method: "POST",
                body: formData
            });
            const data = await resp.json();
            manejarRespuesta("Buscar", data);
        } catch (error) {
            Swal.fire("Error", error.message, "error");
        }
    });

    // Función para enviar Guardar / Modificar
    async function enviarAccion(accion) {
        const formData = new FormData(frmProducto);
        formData.append("Accion", accion);

        try {
            const resp = await fetch("registrar.php", {
                method: "POST",
                body: formData
            });

            const data = await resp.json();
            manejarRespuesta(accion, data);

        } catch (error) {
            Swal.fire("Error", error.message, "error");
        }
    }

    // switch en JS para manejar respuestas según la acción
    function manejarRespuesta(accion, data) {
        switch (accion) {
            case "Guardar":
                if (data.success) {
                    Swal.fire("Éxito", data.message, "success");
                    limpiarFormulario();
                    ListarProductos();
                } else {
                    mostrarErrores(data);
                }
                break;

            case "Modificar":
                if (data.success) {
                    Swal.fire("Éxito", data.message, "success");
                    limpiarFormulario();
                    ListarProductos();
                } else {
                    mostrarErrores(data);
                }
                break;

            case "Buscar":
                if (data.success && data.data) {
                    const p = data.data;
                    inputId.value       = p.id;
                    inputCodigo.value   = p.codigo;
                    inputProducto.value = p.producto;
                    inputPrecio.value   = p.precio;
                    inputCantidad.value = p.cantidad;
                    btnAccion.textContent = "Actualizar";
                    Swal.fire("Encontrado", data.message, "success");
                } else {
                    Swal.fire("Información", data.message || "No se encontró", "info");
                }
                break;

            case "Listar":
                // Se maneja dentro de ListarProductos
                break;

            default:
                Swal.fire("Atención", data.message || "Acción no reconocida", "warning");
                break;
        }
    }

    // Mostrar errores de validación
    function mostrarErrores(data) {
        let msg = data.message || "Ocurrió un error";
        if (data.errors) {
            const detalle = Object.values(data.errors).join("\n");
            msg += "\n" + detalle;
        }
        Swal.fire("Error", msg, "error");
    }

    // Limpiar formulario
    function limpiarFormulario() {
        frmProducto.reset();
        inputId.value = "";
        btnAccion.textContent = "Registrar";
    }

    // Listar productos
    async function ListarProductos() {
        const formData = new FormData();
        formData.append("Accion", "Listar");

        try {
            const resp = await fetch("registrar.php", {
                method: "POST",
                body: formData
            });

            const data = await resp.json();

            if (data.success && Array.isArray(data.data)) {
                tbodyProductos.innerHTML = "";

                data.data.forEach(prod => {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>${prod.id}</td>
                        <td>${prod.codigo}</td>
                        <td>${prod.producto}</td>
                        <td>${prod.precio}</td>
                        <td>${prod.cantidad}</td>
                        <td>
                            <button class="btn btn-sm btn-warning btn-editar">
                                Editar
                            </button>
                        </td>
                    `;
                    // Evento para botón Editar (cargar en el formulario)
                    tr.querySelector(".btn-editar").addEventListener("click", () => {
                        inputId.value       = prod.id;
                        inputCodigo.value   = prod.codigo;
                        inputProducto.value = prod.producto;
                        inputPrecio.value   = prod.precio;
                        inputCantidad.value = prod.cantidad;
                        btnAccion.textContent = "Actualizar";
                        window.scrollTo({ top: 0, behavior: "smooth" });
                    });

                    tbodyProductos.appendChild(tr);
                });
            } else {
                tbodyProductos.innerHTML = "";
            }

        } catch (error) {
            console.error(error);
            Swal.fire("Error", "No se pudo listar los productos", "error");
        }
    }
});
