// ==================== PROFESIONAL: MI JORNADA ====================

document.addEventListener('DOMContentLoaded', () => {
    console.log('jornada.js loaded!');

    loadJornada();
    loadSolicitudes();
});

// solicitudes.js la llama después de aceptar, rechazar o marcar una cita
function alCambiarSolicitudes() {
    loadJornada();
}

async function loadJornada() {
    try {
        const response = await fetch(`${BASE_URL}/jornada/apiResumen`);
        const result = await response.json();

        if (!result.success) {
            mostrarAlerta('Aviso', result.message, 'info');
            return;
        }

        const datos = result.data;
        mostrarSaludo(datos);
        mostrarSemana(datos);
        mostrarJornadaHoy(datos);
        mostrarCompartieron(datos.compartieron);

    } catch (error) {
        mostrarAlerta('Error', 'No se logró cargar su jornada', 'error');
    }
}

function mostrarSaludo(datos) {
    const hora = new Date().getHours();
    let saludo = 'Buenas noches';
    if (hora < 12) {
        saludo = 'Buenos días';
    } else if (hora < 18) {
        saludo = 'Buenas tardes';
    }
    document.getElementById('saludo').innerText = `${saludo}, ${datos.nombre}.`;

    const sesiones = datos.citasHoy.filter((cita) => cita.estado !== 'reprogramar').length;
    document.getElementById('sesionesHoy').innerText = plural(sesiones, 'sesión', 'sesiones');

    const conRegistros = datos.compartieron.filter((seguimiento) => seguimiento.animo.length > 0).length;
    document.getElementById('totalCompartieron').innerText = plural(conRegistros, 'estudiante', 'estudiantes');

    if (datos.semana === null) {
        return;
    }

    // Contexto de la semana según las fechas de evaluación del cuatrimestre
    const sello = document.getElementById('selloSemana');
    sello.innerText = `Semana ${datos.semana}`;
    sello.className = datos.enEvaluacion ? 'sello ambar' : 'sello neutro';

    let texto = 'Semana normal del cuatrimestre.';
    const proxima = datos.evaluaciones.find((evaluacion) => crearFecha(evaluacion.fecha_inicio) > new Date());
    if (datos.enEvaluacion) {
        texto = 'Temporada de parciales: es normal que lleguen más solicitudes que de costumbre.';
    } else if (proxima) {
        texto = `${proxima.nombre} empiezan el ${fechaDiaMes(proxima.fecha_inicio)}.`;
    }
    document.getElementById('textoSemana').innerText = texto;
    document.getElementById('contextoSemana').classList.remove('d-none');
}

function mostrarSemana(datos) {
    const semana = document.getElementById('semana');
    semana.innerHTML = '';

    datos.dias.forEach((dia) => {
        const enParciales = datos.evaluaciones.some((evaluacion) => {
            return dia.fecha >= evaluacion.fecha_inicio && dia.fecha <= evaluacion.fecha_fin;
        });

        const clases = ['dia'];
        if (esHoy(dia.fecha)) {
            clases.push('hoy');
        }
        if (enParciales) {
            clases.push('parciales');
        }

        const elemento = document.createElement('div');
        elemento.className = clases.join(' ');
        elemento.innerHTML = `
            <span class="dia-nombre">${formatoFecha(dia.fecha, { weekday: 'short' })}</span>
            <span class="dia-numero">${crearFecha(dia.fecha).getDate()}</span>
            <span class="dia-carga">${plural(dia.citas, 'sesión', 'sesiones')}</span>
            ${enParciales ? '<span class="dia-marca">parciales</span>' : ''}
        `;
        semana.appendChild(elemento);
    });
}

// ==================== LA JORNADA DE HOY ====================

function mostrarJornadaHoy(datos) {
    const horario = datos.horario;
    const inicio = aMinutos(horario.hora_inicio);
    const fin = aMinutos(horario.hora_fin);
    const almuerzoInicio = aMinutos(horario.almuerzo_inicio);
    const almuerzoFin = aMinutos(horario.almuerzo_fin);
    const bloqueosHoy = datos.bloqueos.filter((bloqueo) => esHoy(bloqueo.fecha));
    const jornada = document.getElementById('jornadaHoy');

    // Sábado o domingo: solo se atiende de lunes a viernes
    const diaSemana = new Date().getDay();
    if ((diaSemana === 0 || diaSemana === 6) && datos.citasHoy.length === 0) {
        jornada.innerHTML = '<div class="alert alert-secondary mb-0" role="status">Hoy es fin de semana: no tiene sesiones. Su próxima jornada es el lunes.</div>';
        return;
    }

    // Cada fila del cuaderno: { minuto, html }
    const filas = [];

    datos.citasHoy.forEach((cita) => {
        filas.push({ minuto: aMinutos(horaCorta(cita.fecha_hora)), html: crearSesion(cita, horario.duracion_cita) });
    });

    filas.push({ minuto: almuerzoInicio, html: '<span class="hora-libre">Almuerzo</span>' });

    bloqueosHoy.forEach((bloqueo) => {
        const motivo = bloqueo.motivo ? ` · ${escaparHtml(bloqueo.motivo)}` : '';
        filas.push({
            minuto: aMinutos(bloqueo.hora_inicio),
            html: `<span class="hora-libre">Bloqueado hasta las ${horaCorta(bloqueo.hora_fin)}${motivo}</span>`
        });
    });

    // Las horas en las que no hay nada quedan como espacio libre
    const ocupado = (desde, hasta) => {
        const citas = datos.citasHoy.some((cita) => {
            const minuto = aMinutos(horaCorta(cita.fecha_hora));
            return minuto < hasta && minuto + horario.duracion_cita > desde;
        });
        const bloqueado = bloqueosHoy.some((bloqueo) => {
            return aMinutos(bloqueo.hora_inicio) < hasta && aMinutos(bloqueo.hora_fin) > desde;
        });
        return citas || bloqueado || (almuerzoInicio < hasta && almuerzoFin > desde);
    };

    for (let minuto = inicio; minuto < fin; minuto += 60) {
        if (!ocupado(minuto, Math.min(minuto + 60, fin))) {
            filas.push({ minuto: minuto, html: '<span class="hora-libre">Espacio libre</span>' });
        }
    }

    filas.sort((a, b) => a.minuto - b.minuto);
    filas.push({ minuto: fin, html: '<span class="hora-libre">Fin de la jornada</span>' });

    jornada.innerHTML = '';

    filas.forEach((fila) => {
        const hora = document.createElement('div');
        hora.className = 'hora';
        hora.innerHTML = `<span class="hora-etiqueta">${textoMinutos(fila.minuto)}</span>${fila.html}`;
        jornada.appendChild(hora);
    });
}

function crearSesion(cita, duracion) {
    const inicio = aMinutos(horaCorta(cita.fecha_hora));
    const fin = inicio + duracion;
    const ahora = minutosAhora();
    const enlace = cita.seguimiento_id ? `${BASE_URL}/seguimiento/detalle/${cita.seguimiento_id}` : null;

    let clase = '';
    let acciones = '';

    if (cita.estado === 'atendida') {
        clase = 'atendida';
        if (Number(cita.tiene_nota)) {
            acciones = '<span class="sello neutro">Atendida</span>';
        } else {
            acciones = `<span class="sello calido">Falta la nota</span>
                        ${enlace ? `<a href="${enlace}" class="btn-texto">Escribir nota</a>` : ''}`;
        }
    } else if (cita.estado === 'reprogramar') {
        acciones = '<span class="sello ambar">Pide cambio</span>';
    } else if (ahora >= inicio && ahora < fin) {
        clase = 'en-curso';
        acciones = `<span class="sello">En curso</span>
                    ${enlace ? `<a href="${enlace}" class="btn-texto">Abrir notas</a>` : ''}
                    <button class="btn-texto" onclick="marcarAtendida(${cita.id})">Marcar atendida</button>`;
    } else if (ahora >= fin) {
        acciones = `<button class="btn-texto" onclick="marcarAtendida(${cita.id})">Marcar atendida</button>`;
    } else if (Number(cita.primera_vez)) {
        acciones = '<span class="sello neutro">Primera vez</span>';
    } else if (enlace) {
        acciones = `<a href="${enlace}" class="btn-texto">Ver lo compartido</a>`;
    }

    const lugar = cita.modalidad === 'presencial'
        ? `Presencial${cita.lugar ? ', ' + escaparHtml(cita.lugar) : ''}`
        : 'Virtual';

    return `
        <div class="sesion ${clase}">
            <div>
                <p class="sesion-nombre">${escaparHtml(cita.estudiante)}</p>
                <p class="sesion-dato">${textoMinutos(inicio)} – ${textoMinutos(fin)}</p>
            </div>
            <div>
                <p class="sesion-motivo">${escaparHtml(cita.motivo || 'Sin motivo indicado')}</p>
                <p class="sesion-dato">${lugar}</p>
            </div>
            <div class="sesion-acciones">${acciones}</div>
        </div>
    `;
}

// ==================== LO QUE LE COMPARTIERON ====================

function mostrarCompartieron(compartieron) {
    const lista = document.getElementById('listaCompartieron');
    limpiarTooltips(lista);
    lista.innerHTML = '';

    if (compartieron.length === 0) {
        lista.innerHTML = '<p class="td-gris">Ningún estudiante le comparte su ánimo todavía.</p>';
        return;
    }

    compartieron.forEach((seguimiento) => {
        const valores = seguimiento.animo.map((registro) => Number(registro.animo));
        const lectura = leerAnimo(valores);

        const item = document.createElement('div');
        item.className = 'compartido';
        item.innerHTML = `
            <div class="compartido-cabeza">
                <strong>${escaparHtml(seguimiento.estudiante)}</strong>
                <a href="${BASE_URL}/seguimiento/detalle/${seguimiento.seguimiento_id}" class="enlace">Ver detalle</a>
            </div>
            ${valores.length ? crearAnimoConDias(seguimiento.animo, true) : ''}
            <p class="animo-lectura ${lectura.alerta ? 'alerta' : ''}">${lectura.texto}</p>
        `;
        lista.appendChild(item);
    });
    activarTooltips(lista);
}
