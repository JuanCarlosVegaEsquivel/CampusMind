// ==================== ESTUDIANTE: SOLICITAR O REPROGRAMAR CITA ====================

let profesionales = [];
const solicitud = { profesional: null, fecha: '', hora: '' };

const nombresModalidad = { presencial: 'Presencial', virtual: 'Virtual', ambas: 'Presencial o virtual' };

// "2026-12-07" de una fecha de JavaScript
const textoFecha = (fecha) => {
    return `${fecha.getFullYear()}-${String(fecha.getMonth() + 1).padStart(2, '0')}-${String(fecha.getDate()).padStart(2, '0')}`;
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('solicitar-cita.js loaded!');

    // No se puede elegir un día que ya pasó
    const campoFecha = document.getElementById('solicitudFecha');
    campoFecha.min = textoFecha(new Date());
    campoFecha.addEventListener('change', () => {
        solicitud.fecha = campoFecha.value;
        loadHoras();
    });

    loadProfesionales();

    document.getElementById('formSolicitud').addEventListener('submit', (event) => {
        event.preventDefault();
        enviarSolicitud();
    });
});

async function loadProfesionales() {
    try {

        const response = await fetch(`${BASE_URL}/miscitas/apiProfesionales`);
        profesionales = await response.json();

        if (CITA) {
            // Al reprogramar, el profesional es el mismo de la cita
            solicitud.profesional = profesionales.find((profesional) => Number(profesional.id) === CITA.profesional_id);
            mostrarCitaActual();
            actualizarResumen();
            return;
        }

        mostrarProfesionales();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar los profesionales', 'error');
    }
}

function mostrarProfesionales() {
    const lista = document.getElementById('listaProfesionales');
    lista.innerHTML = '';

    if (profesionales.length === 0) {
        lista.innerHTML = '<p class="td-gris">No hay profesionales disponibles en este momento.</p>';
        return;
    }

    profesionales.forEach((profesional) => {
        const id = `profesional${profesional.id}`;
        lista.insertAdjacentHTML('beforeend', `
            <input type="radio" class="btn-check" name="profesional_id" id="${id}" value="${profesional.id}" autocomplete="off">
            <label class="btn btn-secundario opcion-profesional" for="${id}">
                <span class="inicial">${escaparHtml(profesional.nombre.charAt(0))}</span>
                <span>
                    <strong>${escaparHtml(profesional.nombre)} ${escaparHtml(profesional.apellidos)}</strong><br>
                    <span class="td-sub">${escaparHtml(profesional.especialidad)} · ${nombresModalidad[profesional.modalidad]}</span><br>
                    <span class="td-sub">Atiende de ${horaCorta(profesional.hora_inicio)} a ${horaCorta(profesional.hora_fin)} · sesiones de ${profesional.duracion_cita} min</span>
                </span>
            </label>`);
    });

    lista.querySelectorAll('input[name="profesional_id"]').forEach((opcion) => {
        opcion.addEventListener('change', () => {
            solicitud.profesional = profesionales.find((profesional) => profesional.id == opcion.value);
            ajustarModalidad();
            actualizarResumen();
            loadHoras();
        });
    });
}

// Solo se ofrecen las modalidades en las que atiende el profesional
function ajustarModalidad() {
    const select = document.getElementById('solicitudModalidad');
    const modalidad = solicitud.profesional.modalidad;
    select.querySelectorAll('option').forEach((opcion) => {
        opcion.disabled = modalidad !== 'ambas' && opcion.value !== modalidad;
    });
    if (select.selectedOptions[0].disabled) {
        select.value = modalidad;
    }
}

function mostrarCitaActual() {
    const lugar = CITA.modalidad === 'virtual' ? 'Virtual' : 'Presencial';
    const estado = estadosCitaEstudiante[CITA.estado];
    document.getElementById('citaActual').innerHTML = `
        <p class="cita-cuando">${fechaHora(CITA.fecha_hora)}</p>
        <p class="cita-quien">${escaparHtml(solicitud.profesional.nombre)} ${escaparHtml(solicitud.profesional.apellidos)} · ${lugar}</p>
        <span class="estado ${estado.tipo}">${estado.texto}</span>`;
}

async function loadHoras() {
    const lista = document.getElementById('listaHoras');
    solicitud.hora = '';
    actualizarResumen();

    if (!solicitud.profesional || !solicitud.fecha) {
        return;
    }

    lista.innerHTML = `<div class="spinner-border spinner-border-sm text-success" role="status"><span class="visually-hidden">Cargando...</span></div>`;

    try {

        const response = await fetch(`${BASE_URL}/miscitas/apiHorarios/${solicitud.profesional.id}/${solicitud.fecha}`);
        const result = await response.json();

        if (!result.success) {
            lista.innerHTML = `<p class="mensaje error">${escaparHtml(result.message)}</p>`;
            return;
        }

        if (result.horas.length === 0) {
            lista.innerHTML = '<p class="td-gris">No quedan horas libres ese día. Pruebe con otro día.</p>';
            return;
        }

        lista.innerHTML = '';
        result.horas.forEach((hora) => {
            const id = `hora${hora.replace(':', '')}`;
            lista.insertAdjacentHTML('beforeend', `
                <input type="radio" class="btn-check" name="hora" id="${id}" value="${hora}" autocomplete="off">
                <label class="btn btn-secundario" for="${id}">${horaCorta(hora)}</label>`);
        });

        lista.querySelectorAll('input[name="hora"]').forEach((opcion) => {
            opcion.addEventListener('change', () => {
                solicitud.hora = opcion.value;
                actualizarResumen();
            });
        });

    } catch(error) {
        lista.innerHTML = '<p class="mensaje error">No se lograron cargar las horas</p>';
    }
}

function actualizarResumen() {
    const profesional = solicitud.profesional;
    document.getElementById('resumenProfesional').innerText = profesional
        ? `${profesional.nombre} ${profesional.apellidos} (${profesional.especialidad})`
        : '—';
    document.getElementById('resumenFecha').innerText = solicitud.fecha
        ? formatoFecha(solicitud.fecha, { weekday: 'long', day: 'numeric', month: 'long' })
        : '—';
    document.getElementById('resumenHora').innerText = solicitud.hora ? horaCorta(solicitud.hora) : '—';
}

async function enviarSolicitud() {
    const boton = document.getElementById('btnEnviarSolicitud');
    const textoBoton = boton.innerText;

    if (!solicitud.profesional) {
        mostrarMensaje('#mensajeSolicitud', 'Elija el profesional', 'error');
        return;
    }
    if (!solicitud.fecha || !solicitud.hora) {
        mostrarMensaje('#mensajeSolicitud', 'Elija el día y la hora', 'error');
        return;
    }

    let url = `${BASE_URL}/miscitas/apiStore`;
    let datos = {
        profesional_id: solicitud.profesional.id,
        fecha: solicitud.fecha,
        hora: solicitud.hora,
    };

    if (CITA) {
        url = `${BASE_URL}/miscitas/apiReprogramar/${CITA.id}`;
    } else {
        const motivo = document.getElementById('solicitudMotivo');
        if (motivo.value.trim().length < 5) {
            motivo.classList.add('con-error');
            mostrarMensaje('#mensajeSolicitud', 'Cuéntele brevemente al profesional el motivo de la cita', 'error');
            return;
        }
        motivo.classList.remove('con-error');
        datos.modalidad = document.getElementById('solicitudModalidad').value;
        datos.motivo = motivo.value;
    }

    mostrarMensaje('#mensajeSolicitud', '', '');
    botonCargando(boton, true, 'Enviando...');

    try {

        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            // Se espera un momento para que se lea el aviso
            setTimeout(() => {
                location.href = `${BASE_URL}/miscitas/index`;
            }, 1500);
        } else {
            mostrarMensaje('#mensajeSolicitud', result.message, 'error');
            botonCargando(boton, false, textoBoton);
            loadHoras();
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró enviar la solicitud', 'error');
        botonCargando(boton, false, textoBoton);
    }
}
