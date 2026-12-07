// ==================== PROFESIONAL: SOLICITUDES QUE ESPERAN RESPUESTA ====================
// Se usa en Mi jornada y en Agenda de citas. Cada pantalla puede definir la función
// alCambiarSolicitudes() para recargar sus datos después de aceptar o rechazar.

async function loadSolicitudes() {
    const lista = document.getElementById('listaSolicitudes');

    try {
        const response = await fetch(`${BASE_URL}/cita/apiSolicitudes`);
        const solicitudes = await response.json();

        lista.innerHTML = '';

        if (solicitudes.length === 0) {
            lista.innerHTML = '<p class="td-gris">No hay solicitudes por responder.</p>';
        }

        solicitudes.forEach(solicitud => {
            const esCambio = solicitud.estado === 'reprogramar';
            // En un pedido de cambio se muestra la hora nueva que propone el estudiante
            const fecha = esCambio && solicitud.fecha_propuesta ? solicitud.fecha_propuesta : solicitud.fecha_hora;

            let texto = solicitud.motivo ? `“${escaparHtml(solicitud.motivo)}”` : 'Sin motivo indicado';
            if (esCambio && solicitud.fecha_propuesta) {
                texto = `Pide cambiar su cita del ${fechaHora(solicitud.fecha_hora)}. ${texto}`;
            } else if (esCambio) {
                texto = `Pide cambiar esta cita. ${texto}`;
            } else if (Number(solicitud.primera_vez)) {
                texto = `Primera cita · ${texto}`;
            }

            const item = document.createElement('div');
            item.className = 'solicitud';
            item.innerHTML = `
                <div class="solicitud-cabeza"><strong>${escaparHtml(solicitud.estudiante)}</strong><span>${fechaHora(fecha)}</span></div>
                <p class="cita-texto">${texto}</p>
                <div class="acciones">
                    <button class="btn btn-primario" onclick="responderSolicitud(${solicitud.id}, 'apiAceptar')">Aceptar</button>
                    <button class="btn-texto" onclick="rechazarSolicitud(${solicitud.id}, ${esCambio})">${esCambio ? 'Mantener la hora original' : 'Rechazar'}</button>
                </div>
            `;
            lista.appendChild(item);
        });

        const texto = plural(solicitudes.length, 'solicitud', 'solicitudes');
        document.querySelectorAll('.contador-solicitudes').forEach((contador) => {
            contador.innerText = texto;
        });

    } catch (error) {
        lista.innerHTML = '<p class="td-gris">No se pudieron cargar las solicitudes.</p>';
    }
}

// Rechazar no se puede deshacer, así que se pregunta antes
async function rechazarSolicitud(id, esCambio) {
    const confirmado = await confirmar(esCambio
        ? {
            titulo: 'Mantener la hora original',
            texto: '¿Quiere rechazar la nueva hora que pidió el estudiante? La cita se queda a la hora que ya tenía.',
            boton: 'Sí, mantener la hora',
        }
        : {
            titulo: 'Rechazar solicitud',
            texto: '¿Quiere rechazar esta solicitud de cita? El estudiante verá que no fue aceptada y tendrá que pedir otra.',
            boton: 'Sí, rechazar',
            peligro: true,
        });
    if (confirmado) {
        responderSolicitud(id, 'apiRechazar');
    }
}

async function responderSolicitud(id, accion) {
    try {
        const response = await fetch(`${BASE_URL}/cita/${accion}/${id}`, {
            method: 'POST'
        });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            loadSolicitudes();
            loadContadorMenu();
            if (typeof alCambiarSolicitudes === 'function') {
                alCambiarSolicitudes();
            }
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'Ocurrió un error al responder la solicitud', 'error');
    }
}

async function marcarAtendida(id) {
    const confirmado = await confirmar({
        titulo: 'Marcar atendida',
        texto: '¿Confirma que esta cita ya se atendió? Después no se podrá cambiar.',
        boton: 'Sí, marcar atendida',
    });
    if (!confirmado) {
        return;
    }

    try {
        const response = await fetch(`${BASE_URL}/cita/apiAtendida/${id}`, {
            method: 'POST'
        });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            if (typeof alCambiarSolicitudes === 'function') {
                alCambiarSolicitudes();
            }
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'Ocurrió un error al actualizar la cita', 'error');
    }
}
