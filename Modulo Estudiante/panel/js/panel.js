// ==================== ESTUDIANTE: PANEL PRINCIPAL ====================

document.addEventListener('DOMContentLoaded', () => {
    console.log('panel.js loaded!');
    loadPanel();
});

async function loadPanel() {
    const loader = document.getElementById('panelLoader');

    try {

        const response = await fetch(`${BASE_URL}/estudiante/apiPanel`);
        const datos = await response.json();

        mostrarResumen(datos);
        mostrarDatos(datos);
        mostrarAnimo(datos.animo);
        mostrarEventos(datos.eventos);
        mostrarCita(datos.cita);
        mostrarRecursos(datos.recursos);

    } catch(error) {
        mostrarAlerta('Error', 'No se logró cargar su panel', 'error');
    } finally {
        loader.classList.add('d-none');
    }
}

function mostrarResumen(datos) {
    const resumen = document.getElementById('resumenPanel');
    let texto = datos.hoy
        ? 'Ya registró cómo se siente hoy. ¡Gracias por tomarse ese momento!'
        : 'Todavía no ha registrado cómo se siente hoy. Le toma menos de un minuto.';

    if (datos.cuatrimestre) {
        texto += ` Va en la <strong>semana ${datos.cuatrimestre.semana}</strong> del ${escaparHtml(datos.cuatrimestre.nombre)}.`;
    }
    resumen.innerHTML = texto;

    document.getElementById('contextoSemana').classList.toggle('d-none', !datos.parciales);

    // Si ya hizo el check-in, el botón lleva a editarlo
    if (datos.hoy) {
        const boton = document.getElementById('btnCheckin');
        boton.innerText = 'Editar el check-in de hoy';
        boton.className = 'btn btn-secundario';
    }
}

function mostrarDatos(datos) {
    document.getElementById('datoHoy').innerText = datos.hoy
        ? `Hecho · ánimo ${nombresAnimo[datos.hoy.animo]}`
        : 'Pendiente';
    document.getElementById('datoRacha').innerText = plural(Number(datos.racha), 'día', 'días');
    document.getElementById('datoCita').innerText = datos.cita
        ? (esHoy(datos.cita.fecha_hora) ? `Hoy · ${horaCorta(datos.cita.fecha_hora)}` : fechaHora(datos.cita.fecha_hora))
        : 'Sin agendar';
    document.getElementById('datoEvento').innerText = datos.eventos.length > 0
        ? `${fechaCorta(datos.eventos[0].fecha)} · ${datos.eventos[0].curso ?? tiposEventoEstudiante[datos.eventos[0].tipo].texto}`
        : 'Ninguna';
}

function mostrarAnimo(animo) {
    const contenedor = document.getElementById('animoSemana');
    const lectura = document.getElementById('lecturaAnimo');

    if (animo.length === 0) {
        contenedor.innerHTML = '<p class="td-gris">Aún no tiene registros esta semana.</p>';
        lectura.innerText = '';
        return;
    }

    contenedor.innerHTML = crearAnimoConDias(animo, true);
    activarTooltips(contenedor);

    const resultado = leerAnimo(animo.map((registro) => Number(registro.animo)));
    lectura.className = `animo-lectura ${resultado.alerta ? 'alerta' : ''}`;
    lectura.innerText = resultado.texto;
    if (resultado.alerta) {
        lectura.innerText += ' Si lo necesita, puede pedir una cita con un profesional.';
    }
}

function mostrarEventos(eventos) {
    const lista = document.getElementById('listaEventos');
    lista.innerHTML = '';

    if (eventos.length === 0) {
        lista.innerHTML = '<li class="td-gris">No tiene fechas próximas. Puede agregarlas en su calendario.</li>';
        return;
    }

    eventos.forEach((evento) => {
        const item = document.createElement('li');
        item.innerHTML = crearItemEvento(evento);
        lista.appendChild(item);
    });
}

function mostrarCita(cita) {
    const contenedor = document.getElementById('proximaCita');

    if (!cita) {
        contenedor.innerHTML = `
            <p class="td-gris mb-3">No tiene citas próximas.</p>
            <a href="${BASE_URL}/miscitas/solicitar" class="btn btn-primario">Solicitar cita</a>`;
        return;
    }

    const estado = estadosCitaEstudiante[cita.estado];
    const lugar = cita.modalidad === 'virtual' ? 'Virtual' : (cita.lugar ? escaparHtml(cita.lugar) : 'Presencial');
    contenedor.innerHTML = `
        <div class="tarjeta-cita ${cita.estado}">
            <p class="cita-cuando">${esHoy(cita.fecha_hora) ? `Hoy · ${horaCorta(cita.fecha_hora)}` : fechaHora(cita.fecha_hora)}</p>
            <p class="cita-quien">${escaparHtml(cita.profesional)} · ${escaparHtml(cita.especialidad)} · ${lugar}</p>
            <span class="estado ${estado.tipo}">${estado.texto}</span>
        </div>`;
}

function mostrarRecursos(recursos) {
    const lista = document.getElementById('listaRecursos');
    lista.innerHTML = '';

    if (recursos.length === 0) {
        lista.innerHTML = '<li class="td-gris">Todavía no hay recursos publicados.</li>';
        return;
    }

    recursos.forEach((recurso) => {
        const item = document.createElement('li');
        item.innerHTML = `
            <a href="${BASE_URL}/autocuidado/detalle/${recurso.id}">${escaparHtml(recurso.titulo)}</a>
            ${Number(recurso.favorito) ? '<span class="sello neutro ms-1">Favorito</span>' : ''}
            <p>${formatosRecurso[recurso.formato]} · ${recurso.duracion} min · ${escaparHtml(recurso.categoria)}</p>`;
        lista.appendChild(item);
    });
}
