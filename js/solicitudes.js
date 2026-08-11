const mensaje = document.getElementById("mensaje");
const listaSolicitudes = document.getElementById("lista-solicitudes");

function mostrarMensaje(texto, tipo) {
    mensaje.textContent = texto;
    mensaje.className = "alert alert-" + tipo + " mensaje-alerta";
    mensaje.classList.remove("d-none");
}

async function cargarSolicitudes() {
    try {
        const res = await fetch("../controllers/SolicitudController.php?accion=listarPendientes");
        const data = await res.json();

        listaSolicitudes.innerHTML = "";

        if (!data.ok) {
            mostrarMensaje(data.mensaje, "danger");
            return;
        }

        if (!data.data || data.data.length === 0) {
            listaSolicitudes.innerHTML = '<tr><td colspan="4" class="text-center">No hay solicitudes pendientes.</td></tr>';
            return;
        }

        data.data.forEach(function (solicitud) {
            const tr = document.createElement("tr");

            tr.innerHTML =
                '<td class="usuario"></td>' +
                '<td class="taller"></td>' +
                '<td class="estado"></td>' +
                '<td>' +
                    '<button type="button" class="btn btn-success btn-sm me-2 btn-aprobar">Aprobar</button>' +
                    '<button type="button" class="btn btn-danger btn-sm btn-rechazar">Rechazar</button>' +
                '</td>';

            tr.querySelector(".usuario").textContent = solicitud.usuario;
            tr.querySelector(".taller").textContent = solicitud.taller;
            tr.querySelector(".estado").textContent = solicitud.estado;

            tr.querySelector(".btn-aprobar").addEventListener("click", function () {
                procesarSolicitud(solicitud.id, "aprobar");
            });

            tr.querySelector(".btn-rechazar").addEventListener("click", function () {
                procesarSolicitud(solicitud.id, "rechazar");
            });

            listaSolicitudes.appendChild(tr);
        });
    } catch (error) {
        mostrarMensaje("Error al cargar las solicitudes.", "danger");
    }
}

async function procesarSolicitud(solicitudId, accion) {
    try {
        const res = await fetch("../controllers/SolicitudController.php?accion=" + accion, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                solicitud_id: solicitudId
            })
        });

        const data = await res.json();

        if (data.ok) {
            mostrarMensaje(data.mensaje, "success");
            cargarSolicitudes();
        } else {
            mostrarMensaje(data.mensaje, "danger");
            cargarSolicitudes();
        }
    } catch (error) {
        mostrarMensaje("Error al procesar la solicitud.", "danger");
    }
}

cargarSolicitudes();
