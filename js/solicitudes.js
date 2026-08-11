document.addEventListener('DOMContentLoaded', cargarSolicitudes);

function cargarSolicitudes() {
    fetch('../controllers/SolicitudController.php?accion=listar')
        .then((r) => r.json())
        .then((data) => {
            const tbody = document.getElementById('solicitudes-tbody');
            tbody.innerHTML = '';

            if (!data.success) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Error al cargar las solicitudes.</td></tr>';
                mostrarMensaje(data.message || 'Error al cargar las solicitudes.', 'danger');
                return;
            }

            if (data.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No hay solicitudes pendientes.</td></tr>';
                return;
            }

            data.data.forEach((solicitud) => {
                tbody.appendChild(crearFilaSolicitud(solicitud));
            });
        })
        .catch(() => {
            mostrarMensaje('Error de conexión con el servidor.', 'danger');
        });
}

function crearFilaSolicitud(solicitud) {
    const tr = document.createElement('tr');

    tr.innerHTML = `
        <td>${escapeHtml(solicitud.usuario)}</td>
        <td>${escapeHtml(solicitud.taller)}</td>
        <td><span class="badge bg-warning text-dark">${escapeHtml(solicitud.estado)}</span></td>
        <td>
            <button type="button" class="btn btn-sm btn-success me-1" data-accion="aprobar">Aprobar</button>
            <button type="button" class="btn btn-sm btn-danger" data-accion="rechazar">Rechazar</button>
        </td>
    `;

    tr.querySelectorAll('button').forEach((boton) => {
        boton.addEventListener('click', () => {
            resolverSolicitud(solicitud.id, boton.dataset.accion, tr);
        });
    });

    return tr;
}

function resolverSolicitud(id, accion, fila) {
    fila.querySelectorAll('button').forEach((b) => (b.disabled = true));

    fetch('../controllers/SolicitudController.php?accion=' + encodeURIComponent(accion), {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'solicitud_id=' + encodeURIComponent(id)
    })
        .then((r) => r.json())
        .then((data) => {
            mostrarMensaje(data.message, data.success ? 'success' : 'danger');
            cargarSolicitudes();
        })
        .catch(() => {
            mostrarMensaje('Error de conexión con el servidor.', 'danger');
            fila.querySelectorAll('button').forEach((b) => (b.disabled = false));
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
