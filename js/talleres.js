const mensaje = document.getElementById("mensaje");
const listaTalleres = document.getElementById("lista-talleres");

function mostrarMensaje(texto, tipo) {
    mensaje.textContent = texto;
    mensaje.className = "alert alert-" + tipo + " mensaje-alerta";
    mensaje.classList.remove("d-none");
}

async function cargarTalleres() {
    try {
        const res = await fetch("../controllers/TallerController.php?accion=listar");
        const data = await res.json();

        listaTalleres.innerHTML = "";

        if (!data.ok) {
            mostrarMensaje(data.mensaje, "danger");
            return;
        }

        if (!data.data || data.data.length === 0) {
            listaTalleres.innerHTML = '<div class="col-12"><div class="alert alert-info">No hay talleres con cupos disponibles.</div></div>';
            return;
        }

        data.data.forEach(function (taller) {
            const col = document.createElement("div");
            col.className = "col-md-6 col-lg-4";

            col.innerHTML =
                '<div class="card card-taller shadow-sm">' +
                    '<div class="card-body d-flex flex-column">' +
                        '<h2 class="h5 card-title"></h2>' +
                        '<p class="card-text flex-grow-1"></p>' +
                        '<p class="mb-3"><strong>Cupos:</strong> <span class="cupos"></span></p>' +
                        '<button type="button" class="btn btn-primary btn-solicitar">Solicitar inscripción</button>' +
                    '</div>' +
                '</div>';

            col.querySelector(".card-title").textContent = taller.nombre;
            col.querySelector(".card-text").textContent = taller.descripcion;
            col.querySelector(".cupos").textContent = taller.cupos;

            col.querySelector(".btn-solicitar").addEventListener("click", function () {
                solicitarTaller(taller.id);
            });

            listaTalleres.appendChild(col);
        });
    } catch (error) {
        mostrarMensaje("Error al cargar los talleres.", "danger");
    }
}

async function solicitarTaller(tallerId) {
    try {
        const res = await fetch("../controllers/TallerController.php?accion=solicitar", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                taller_id: tallerId
            })
        });

        const data = await res.json();

        if (data.ok) {
            mostrarMensaje(data.mensaje, "success");
            cargarTalleres();
        } else {
            mostrarMensaje(data.mensaje, "danger");
        }
    } catch (error) {
        mostrarMensaje("Error al enviar la solicitud.", "danger");
    }
}

cargarTalleres();
