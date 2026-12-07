// ==================== ESTUDIANTE: MIS CITAS ====================

let citas = [];

document.addEventListener('DOMContentLoaded', () => {
    console.log('mis-citas.js loaded!');
    loadCitas();
});

async function loadCitas() {
    const loader = document.getElementById('citasLoader');

    try {

        const response = await fetch(`${BASE_URL}/miscitas/apiList`);
        citas = await response.json();

        // Próximas: las que todavía no pasan y siguen activas; el resto va al historial
        const proximas = citas
            .filter((cita) => Number(cita.futura) && ['pendiente', 'confirmada', 'reprogramar'].includes(cita.estado))
            .reverse();
        const historial = citas.filter((cita) => !proximas.includes(cita));

        mostrarResumen(proximas, historial);
        mostrarProximas(proximas);
        mostrarHistorial(historial);

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar sus citas', 'error');
    } finally {
        loader.classList.add('d-none');
    }
}

function mostrarResumen(proximas, historial) {
    const porConfirmar = proximas.filter((cita) => cita.estado !== 'confirmada').length;
    const atendidas = historial.filter((cita) => cita.estado === 'atendida').length;

    let texto = proximas.length === 0
        ? 'No tiene citas próximas.'
        : `Tiene <strong>${plural(proximas.length, 'cita próxima', 'citas próximas')}</strong>`;
    if (proximas.length > 0) {
        texto += porConfirmar > 0 ? `, ${porConfirmar} esperando respuesta del profesional.` : '.';
    }
    texto += ` Ha asistido a <strong>${plural(atendidas, 'sesión', 'sesiones')}</strong>.`;
    document.getElementById('resumenCitas').innerHTML = texto;

    document.getElementById('notaProximas').innerText = plural(proximas.length, 'cita', 'citas');
    document.getElementById('notaHistorial').innerText = plural(historial.length, 'cita', 'citas');
}

function mostrarProximas(proximas) {
    const lista = document.getElementById('listaProximas');
    lista.innerHTML = '';

    if (proximas.length === 0) {
        lista.innerHTML = `
            <p class="td-gris mb-3">No tiene citas próximas.</p>
            <a href="${BASE_URL}/miscitas/solicitar" class="btn btn-primario">Solicitar cita</a>`;
        return;
    }

    proximas.forEach((cita) => {
        const estado = estadosCitaEstudiante[cita.estado];
        const lugar = cita.modalidad === 'virtual' ? 'Virtual' : (cita.lugar ? escaparHtml(cita.lugar) : 'Presencial');
        const cuando = esHoy(cita.fecha_hora) ? `Hoy · ${horaCorta(cita.fecha_hora)}` : fechaHora(cita.fecha_hora);

        // Mientras el profesional responde un cambio de hora, no se puede pedir otro
        const puedeReprogramar = cita.estado !== 'reprogramar';

        const tarjeta = document.createElement('div');
        tarjeta.className = `tarjeta-cita ${cita.estado}`;
        tarjeta.innerHTML = `
            <p class="cita-cuando">${cuando}</p>
            <p class="cita-quien">${escaparHtml(cita.profesional)} · ${escaparHtml(cita.especialidad)} · ${lugar}</p>
            ${cita.motivo ? `<p class="cita-motivo">“${escaparHtml(cita.motivo)}”</p>` : ''}
            <span class="estado ${estado.tipo}">${estado.texto}</span>
            ${cita.estado === 'reprogramar' ? `<span class="td-sub ms-2">Pidió cambiarla al ${fechaHora(cita.fecha_propuesta)}</span>` : ''}
            <div class="acciones mt-3">
                ${puedeReprogramar ? `<a href="${BASE_URL}/miscitas/reprogramar/${cita.id}" class="btn btn-secundario">Reprogramar</a>` : ''}
                <button type="button" class="btn-texto" onclick="cancelarCita(${cita.id})">Cancelar cita</button>
            </div>
        `;
        lista.appendChild(tarjeta);
    });
}

function mostrarHistorial(historial) {
    const tbody = document.getElementById('historialBody');
    tbody.innerHTML = '';

    historial.forEach((cita) => {
        // Una cita confirmada que ya pasó pero no se marcó como atendida
        const estado = cita.estado === 'confirmada' || cita.estado === 'pendiente' || cita.estado === 'reprogramar'
            ? { texto: 'Sin registrar', tipo: 'desactivada' }
            : estadosCitaEstudiante[cita.estado];

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${fechaCorta(cita.fecha_hora)}<br><span class="td-sub">${horaCorta(cita.fecha_hora)}</span></td>
            <td>${escaparHtml(cita.profesional)}<br><span class="td-sub">${escaparHtml(cita.especialidad)}</span></td>
            <td><span class="estado ${estado.tipo}">${estado.texto}</span></td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('historialVacio').classList.toggle('d-none', historial.length > 0);
}

async function cancelarCita(id) {
    const cita = citas.find((otra) => Number(otra.id) === id);
    const confirmado = await confirmar({
        titulo: 'Cancelar cita',
        texto: `¿Quiere cancelar la cita del ${fechaHora(cita.fecha_hora)} con ${cita.profesional}? El espacio quedará libre para otro estudiante.`,
        boton: 'Sí, cancelar la cita',
        cancelar: 'No, mantenerla',
        peligro: true,
    });
    if (!confirmado) {
        return;
    }

    try {

        const response = await fetch(`${BASE_URL}/miscitas/apiCancelar/${id}`, { method: 'POST' });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            loadCitas();
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró cancelar la cita', 'error');
    }
}
