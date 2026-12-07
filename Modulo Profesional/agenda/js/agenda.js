// ==================== PROFESIONAL: AGENDA DE CITAS ====================

const textosEstadoCita = {
    atendida: "Atendida",
    "en-curso": "En curso",
    confirmada: "Confirmada",
    pendiente: "Por responder",
    reprogramar: "Pide cambio",
};

const textosModalidad = {
    ambas: "Presencial y virtual",
    presencial: "Presencial",
    virtual: "Virtual",
};

// 0 = esta semana, -1 = la anterior, 1 = la siguiente.
// El sábado y el domingo se abre de una vez la semana que viene.
const diaDeHoy = new Date().getDay();
let semanaActual = diaDeHoy === 0 || diaDeHoy === 6 ? 1 : 0;
let horario = null;

document.addEventListener('DOMContentLoaded', () => {
    console.log('agenda.js loaded!');

    loadAgenda();
    loadSolicitudes();

    // ---------- Bloquear un horario ----------
    const bloqueoModal = document.getElementById('bloqueoModal');
    const bloqueoForm = document.getElementById('bloqueoForm');

    document.getElementById('btnBloquear').addEventListener('click', () => {
        bloqueoForm.reset();
        abrirModal(bloqueoModal);
    });

    document.getElementById('closeBloqueoModal').addEventListener('click', () => {
        cerrarModal(bloqueoModal);
    });

    bloqueoForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const data = {
            fecha: document.getElementById('bloqueoFecha').value,
            hora_inicio: document.getElementById('bloqueoInicio').value,
            hora_fin: document.getElementById('bloqueoFin').value,
            motivo: document.getElementById('bloqueoMotivo').value
        };

        await guardar(`${BASE_URL}/agenda/apiBloqueo`, data, 'btnGuardarBloqueo', bloqueoModal);
    });

    // ---------- Cambiar horario ----------
    const horarioModal = document.getElementById('horarioModal');
    const horarioForm = document.getElementById('horarioForm');

    document.getElementById('btnCambiarHorario').addEventListener('click', () => {
        document.getElementById('horaInicio').value = horario.hora_inicio.substring(0, 5);
        document.getElementById('horaFin').value = horario.hora_fin.substring(0, 5);
        document.getElementById('almuerzoInicio').value = horario.almuerzo_inicio.substring(0, 5);
        document.getElementById('almuerzoFin').value = horario.almuerzo_fin.substring(0, 5);
        document.getElementById('duracionCita').value = horario.duracion_cita;
        document.getElementById('horarioModalidadCampo').value = horario.modalidad;
        abrirModal(horarioModal);
    });

    document.getElementById('closeHorarioModal').addEventListener('click', () => {
        cerrarModal(horarioModal);
    });

    horarioForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const data = {
            hora_inicio: document.getElementById('horaInicio').value,
            hora_fin: document.getElementById('horaFin').value,
            almuerzo_inicio: document.getElementById('almuerzoInicio').value,
            almuerzo_fin: document.getElementById('almuerzoFin').value,
            duracion_cita: document.getElementById('duracionCita').value,
            modalidad: document.getElementById('horarioModalidadCampo').value
        };

        await guardar(`${BASE_URL}/agenda/apiHorario`, data, 'btnGuardarHorario', horarioModal);
    });
});

// solicitudes.js y agendar-cita.js las llaman después de guardar algo
function alCambiarSolicitudes() {
    loadAgenda();
}

function alAgendarCita() {
    loadAgenda();
    loadContadorMenu();
}

function cambiarSemana(cambio) {
    semanaActual += cambio;
    loadAgenda();
}

async function guardar(url, data, idBoton, modal) {
    const boton = document.getElementById(idBoton);
    const originalText = boton.textContent;
    botonCargando(boton, true, 'Guardando...');

    try {

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        const result =  await response.json();

        if(result.success) {
            cerrarModal(modal);
            mostrarAlerta('Éxito', result.message, 'success');
            loadAgenda();
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }

    } catch (error) {
        mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
    } finally {
        botonCargando(boton, false, originalText);
    }
}

async function loadAgenda() {
    try {
        const response = await fetch(`${BASE_URL}/agenda/apiSemana/${semanaActual}`);
        const result = await response.json();

        if (!result.success) {
            mostrarAlerta('Aviso', result.message, 'info');
            return;
        }

        const datos = result.data;
        horario = datos.horario;

        mostrarEncabezado(datos);
        dibujarAgenda(datos);
        mostrarHorario(datos.horario);

    } catch (error) {
        mostrarAlerta('Error', 'No se logró cargar la agenda', 'error');
    }
}

function mostrarEncabezado(datos) {
    const semana = datos.semana !== null ? datos.semana + semanaActual : null;
    document.getElementById('semanaCuatrimestre').innerText =
        semana !== null && semana > 0 ? `Semana ${semana} del cuatrimestre` : '';

    // "7 al 11 de diciembre" o "30 de noviembre al 4 de diciembre"
    const primero = crearFecha(datos.dias[0]);
    const ultimo = crearFecha(datos.dias[4]);
    const inicio = primero.getMonth() === ultimo.getMonth() ? primero.getDate() : fechaDiaMes(datos.dias[0]);
    document.getElementById('tituloSemana').innerText = `${inicio} al ${fechaDiaMes(datos.dias[4])}`;

    const citas = datos.citas.filter((cita) => cita.estado !== 'pendiente').length;
    const textosSemana = { '-1': 'La semana pasada tuvo', 0: 'Esta semana tiene', 1: 'La próxima semana tiene' };
    document.getElementById('textoCitas').innerText = textosSemana[semanaActual] ?? 'Esa semana tiene';
    document.getElementById('citasSemana').innerText = plural(citas, 'cita', 'citas');
}

// ==================== CALENDARIO DE LA SEMANA ====================
// Cada fila de la cuadrícula son 30 minutos del horario de atención

function dibujarAgenda(datos) {
    const agenda = document.getElementById('agendaSemana');
    limpiarTooltips(agenda);
    agenda.innerHTML = '';

    const inicio = aMinutos(datos.horario.hora_inicio);
    const fin = aMinutos(datos.horario.hora_fin);
    const filas = Math.ceil((fin - inicio) / 30);
    const filaDe = (minuto) => Math.floor((minuto - inicio) / 30) + 2;

    agenda.style.gridTemplateRows = `48px repeat(${filas}, 34px)`;

    const esquina = document.createElement('div');
    esquina.className = 'agenda-dia esquina';
    agenda.appendChild(esquina);

    datos.dias.forEach((dia, indice) => {
        const encabezado = document.createElement('div');
        encabezado.className = esHoy(dia) ? 'agenda-dia hoy' : 'agenda-dia';
        encabezado.style.gridColumn = indice + 2;
        encabezado.innerHTML = `${formatoFecha(dia, { weekday: 'short' })}<strong>${crearFecha(dia).getDate()}</strong>`;
        agenda.appendChild(encabezado);
    });

    for (let minuto = inicio; minuto < fin; minuto += 60) {
        const etiqueta = document.createElement('div');
        etiqueta.className = 'agenda-hora';
        etiqueta.style.gridRow = `${filaDe(minuto)} / span 2`;
        etiqueta.innerText = textoMinutos(minuto);
        agenda.appendChild(etiqueta);

        datos.dias.forEach((dia, indice) => {
            const celda = document.createElement('div');
            celda.className = 'agenda-celda';
            celda.style.gridColumn = indice + 2;
            celda.style.gridRow = `${filaDe(minuto)} / span 2`;
            agenda.appendChild(celda);
        });
    }

    // Lo que quede fuera del horario de atención no se dibuja
    const dentro = (minuto) => minuto >= inicio && minuto < fin;

    datos.bloqueos.forEach((bloqueo) => {
        const desde = Math.max(aMinutos(bloqueo.hora_inicio), inicio);
        const hasta = Math.min(aMinutos(bloqueo.hora_fin), fin);
        if (!dentro(desde) || hasta <= desde) {
            return;
        }

        const bloque = document.createElement('div');
        bloque.className = 'bloque bloqueado';
        bloque.dataset.bsToggle = 'tooltip';
        bloque.dataset.bsTitle = `Bloqueado de ${horaCorta(bloqueo.hora_inicio)} a ${horaCorta(bloqueo.hora_fin)}`;
        bloque.style.gridColumn = datos.dias.indexOf(bloqueo.fecha) + 2;
        bloque.style.gridRow = `${filaDe(desde)} / span ${Math.max(1, Math.ceil((hasta - desde) / 30))}`;
        bloque.innerHTML = `<strong>Bloqueado</strong>${escaparHtml(bloqueo.motivo || `${horaCorta(bloqueo.hora_inicio)} – ${horaCorta(bloqueo.hora_fin)}`)}`;
        agenda.appendChild(bloque);
    });

    const duracion = datos.horario.duracion_cita;
    const ahora = minutosAhora();

    datos.citas.forEach((cita) => {
        const fecha = cita.fecha_hora.substring(0, 10);
        const minuto = aMinutos(horaCorta(cita.fecha_hora));
        if (!dentro(minuto)) {
            return;
        }

        let estado = cita.estado;
        if (estado === 'confirmada' && esHoy(fecha) && ahora >= minuto && ahora < minuto + duracion) {
            estado = 'en-curso';
        }

        const bloque = document.createElement(cita.seguimiento_id ? 'a' : 'div');
        if (cita.seguimiento_id) {
            bloque.href = `${BASE_URL}/seguimiento/detalle/${cita.seguimiento_id}`;
        }
        bloque.className = `bloque ${estado}`;
        // Tooltip con el motivo y el lugar de la cita
        const lugar = cita.modalidad === 'presencial' ? `Presencial${cita.lugar ? ', ' + cita.lugar : ''}` : 'Virtual';
        bloque.dataset.bsToggle = 'tooltip';
        bloque.dataset.bsTitle = `${cita.estudiante} · ${cita.motivo || 'Sin motivo indicado'} · ${lugar}`;
        bloque.style.gridColumn = datos.dias.indexOf(fecha) + 2;
        bloque.style.gridRow = `${filaDe(minuto)} / span ${Math.max(1, Math.ceil(duracion / 30))}`;
        // En el cuadrito solo cabe el nombre y el primer apellido; el nombre completo va en el tooltip
        const nombreCorto = cita.estudiante.split(' ').slice(0, 2).join(' ');
        bloque.innerHTML = `<strong>${escaparHtml(nombreCorto)}</strong>${horaCorta(cita.fecha_hora)} · ${textosEstadoCita[estado]}`;
        agenda.appendChild(bloque);
    });

    activarTooltips(agenda);
}

// ==================== HORARIO DE ATENCIÓN ====================

function mostrarHorario(horario) {
    document.getElementById('horarioAtencion').innerText = `${horaCorta(horario.hora_inicio)} – ${horaCorta(horario.hora_fin)}`;
    document.getElementById('horarioAlmuerzo').innerText = `${horaCorta(horario.almuerzo_inicio)} – ${horaCorta(horario.almuerzo_fin)}`;
    document.getElementById('horarioDuracion').innerText = `${horario.duracion_cita} minutos`;
    document.getElementById('horarioModalidad').innerText = textosModalidad[horario.modalidad];
}
