document.addEventListener('DOMContentLoaded', cargarTalleres);

function cargarTalleres() {
    fetch('../controllers/TallerController.php?accion=listar')
        .then((r) => r.json())
        .then((data) => {
            const contenedor = document.getElementById('talleres-container');
            contenedor.innerHTML = '';

            if (!data.success) {
                mostrarMensaje(data.message || 'Error al cargar los talleres.', 'danger');
                return;
            }

            if (data.data.length === 0) {
                contenedor.innerHTML = '<p class="text-center text-muted">No hay talleres con cupos disponibles en este momento.</p>';
                return;
            }

            data.data.forEach((taller) => {
                contenedor.appendChild(crearTarjetaTaller(taller));
            });
        })
        .catch(() => {
            mostrarMensaje('Error de conexión con el servidor.', 'danger');
        });
}

function crearTarjetaTaller(taller) {
    const col = document.createElement('div');
    col.className = 'col-md-4 mb-4';

    col.innerHTML = `
        <div class="card card-taller shadow-sm">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">${escapeHtml(taller.nombre)}</h5>
                <p class="card-text flex-grow-1">${escapeHtml(taller.descripcion)}</p>
                <p class="text-muted mb-3">Cupos disponibles: <strong>${escapeHtml(String(taller.cupos))}</strong></p>
                <button type="button" class="btn btn-primary mt-auto">Solicitar inscripción</button>
            </div>
        </div>
    `;

    col.querySelector('button').addEventListener('click', (evento) => {
        solicitarInscripcion(taller.id, evento.target);
    });

    return col;
}

function solicitarInscripcion(tallerId, boton) {
    boton.disabled = true;
    boton.textContent = 'Enviando...';

    fetch('../controllers/SolicitudController.php?accion=crear', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'taller_id=' + encodeURIComponent(tallerId)
    })
        .then((r) => r.json())
        .then((data) => {
            mostrarMensaje(data.message, data.success ? 'success' : 'danger');

            if (data.success) {
                cargarTalleres();
            } else {
                boton.disabled = false;
                boton.textContent = 'Solicitar inscripción';
            }
        })
        .catch(() => {
            mostrarMensaje('Error de conexión con el servidor.', 'danger');
            boton.disabled = false;
            boton.textContent = 'Solicitar inscripción';
        });
}

function mostrarMensaje(texto, tipo) {
    const contenedor = document.getElementById('mensaje-container');
    contenedor.innerHTML = `<div class="alert alert-${tipo} mensaje-alerta">${escapeHtml(texto)}</div>`;

    setTimeout(() => {
        contenedor.innerHTML = '';
    }, 4000);
}

function escapeHtml(texto) {
    const div = document.createElement('div');
    div.textContent = texto;
    return div.innerHTML;
}
