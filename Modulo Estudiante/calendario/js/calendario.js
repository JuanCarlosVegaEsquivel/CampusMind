// ==================== ESTUDIANTE: CALENDARIO ACADÉMICO ====================

let eventos = [];
let filtroEventos = 'proximas';
let mesVisible = new Date(new Date().getFullYear(), new Date().getMonth(), 1);

// "2026-12-07" de una fecha de JavaScript
const textoFecha = (fecha) => {
    return `${fecha.getFullYear()}-${String(fecha.getMonth() + 1).padStart(2, '0')}-${String(fecha.getDate()).padStart(2, '0')}`;
};

const hoyTexto = textoFecha(new Date());

document.addEventListener('DOMContentLoaded', () => {
    console.log('calendario.js loaded!');

    loadEventos();

    configurarFiltros('#filtrosEventos', (filtro) => {
        filtroEventos = filtro;
        mostrarEventos();
    });

    document.getElementById('btnMesAnterior').addEventListener('click', () => {
        mesVisible.setMonth(mesVisible.getMonth() - 1);
        dibujarMes();
    });

    document.getElementById('btnMesSiguiente').addEventListener('click', () => {
        mesVisible.setMonth(mesVisible.getMonth() + 1);
        dibujarMes();
    });

    document.getElementById('eventoForm').addEventListener('submit', (event) => {
        event.preventDefault();
        guardarEvento();
    });
});

async function loadEventos() {
    const loader = document.getElementById('tableLoader');
    const table = document.getElementById('eventosTable');

    loader.classList.remove('d-none');
    table.classList.add('d-none');

    try {

        const response = await fetch(`${BASE_URL}/calendario/apiList`);
        const datos = await response.json();
        eventos = datos.eventos;

        if (datos.cuatrimestre) {
            document.getElementById('fechaCuatrimestre').innerText = `${datos.cuatrimestre.nombre} · semana ${datos.cuatrimestre.semana}`;
        }

        mostrarResumen();
        mostrarEventos();
        dibujarMes();
        mostrarParciales(datos.evaluaciones);

    } catch(error) {
        mostrarAlerta('Error', 'No se logró cargar su calendario', 'error');
    } finally {
        loader.classList.add('d-none');
        table.classList.remove('d-none');
    }
}

function mostrarResumen() {
    // Lo que viene en las próximas dos semanas
    const limite = new Date();
    limite.setDate(limite.getDate() + 14);
    const pronto = eventos.filter((evento) => evento.fecha >= hoyTexto && evento.fecha <= textoFecha(limite));
    const examenes = pronto.filter((evento) => evento.tipo === 'examen').length;
    const entregas = pronto.filter((evento) => evento.tipo === 'entrega').length;

    document.getElementById('resumenCalendario').innerHTML = pronto.length === 0
        ? 'No tiene fechas en las próximas dos semanas.'
        : `En las próximas dos semanas tiene <strong>${plural(examenes, 'examen', 'exámenes')}</strong> y
           <strong>${plural(entregas, 'entrega', 'entregas')}</strong>.`;
}

function mostrarEventos() {
    const tbody = document.getElementById('eventosBody');
    tbody.innerHTML = '';

    let visibles = eventos.filter((evento) => evento.fecha >= hoyTexto);
    if (filtroEventos === 'examen') {
        visibles = visibles.filter((evento) => evento.tipo === 'examen');
    }
    if (filtroEventos === 'pasadas') {
        visibles = eventos.filter((evento) => evento.fecha < hoyTexto).reverse();
    }

    visibles.forEach((evento) => {
        const tipo = tiposEventoEstudiante[evento.tipo];
        const pasada = evento.fecha < hoyTexto;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${fechaCorta(evento.fecha)}<br><span class="td-sub">${pasada ? textoHace(evento.fecha) : textoFaltan(evento.fecha)}</span></td>
            <td>
                <span class="td-nombre">${escaparHtml(evento.titulo)}</span>
                ${evento.curso ? `<br><span class="td-sub">${escaparHtml(evento.curso)}</span>` : ''}
                ${evento.descripcion ? `<br><span class="td-sub">${escaparHtml(evento.descripcion)}</span>` : ''}
            </td>
            <td><span class="sello ${tipo.tipo}">${tipo.texto}</span></td>
            <td class="celda-acciones">
                <button type="button" class="btn-texto" onclick="editarEvento(${evento.id})">Editar</button>
                <button type="button" class="btn-texto" onclick="eliminarEvento(${evento.id})">Eliminar</button>
            </td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('eventosVacio').classList.toggle('d-none', visibles.length > 0);
    document.getElementById('eventosConteo').innerText = `${plural(visibles.length, 'fecha', 'fechas')} en esta lista`;
}

// Cuadrícula del mes con un punto por cada fecha del calendario
function dibujarMes() {
    const mes = document.getElementById('mes');
    const titulo = mesVisible.toLocaleDateString('es-CR', { month: 'long', year: 'numeric' });
    document.getElementById('tituloMes').innerText = titulo.charAt(0).toUpperCase() + titulo.slice(1);

    let html = '';
    ['L', 'K', 'M', 'J', 'V', 'S', 'D'].forEach((dia) => {
        html += `<span class="mes-dia-semana">${dia}</span>`;
    });

    // Espacios vacíos antes del día 1 (la semana empieza en lunes)
    const espacios = (mesVisible.getDay() + 6) % 7;
    for (let i = 0; i < espacios; i++) {
        html += '<span></span>';
    }

    const diasDelMes = new Date(mesVisible.getFullYear(), mesVisible.getMonth() + 1, 0).getDate();
    for (let dia = 1; dia <= diasDelMes; dia++) {
        const fecha = textoFecha(new Date(mesVisible.getFullYear(), mesVisible.getMonth(), dia));
        const delDia = eventos.filter((evento) => evento.fecha === fecha);
        const puntos = delDia.map((evento) => `<i class="punto ${evento.tipo}"></i>`).join('');
        const nombres = delDia.map((evento) => evento.titulo).join(', ');

        html += `<span class="mes-dia ${fecha === hoyTexto ? 'hoy' : ''}" ${nombres ? `data-bs-toggle="tooltip" data-bs-title="${escaparHtml(nombres)}"` : ''}>
                    ${dia}<span class="puntos">${puntos}</span>
                 </span>`;
    }

    limpiarTooltips(mes);
    mes.innerHTML = html;
    activarTooltips(mes);
}

function mostrarParciales(evaluaciones) {
    const lista = document.getElementById('listaParciales');
    lista.innerHTML = '';

    if (evaluaciones.length === 0) {
        lista.innerHTML = '<li class="td-gris">No hay semanas de parciales registradas.</li>';
        return;
    }

    // Lunes y domingo de esta semana, para saber si los parciales caen en ella
    const lunes = new Date();
    lunes.setDate(lunes.getDate() - ((lunes.getDay() + 6) % 7));
    const domingo = new Date(lunes);
    domingo.setDate(lunes.getDate() + 6);

    evaluaciones.forEach((evaluacion) => {
        const enCurso = evaluacion.fecha_inicio <= textoFecha(domingo) && evaluacion.fecha_fin >= textoFecha(lunes);
        const pasada = evaluacion.fecha_fin < hoyTexto;
        const item = document.createElement('li');
        item.innerHTML = `
            <span class="td-gris">Semana ${evaluacion.semana_inicio}</span>
            <span>${escaparHtml(evaluacion.nombre)}<br><span class="td-sub">${fechaCorta(evaluacion.fecha_inicio)} – ${fechaCorta(evaluacion.fecha_fin)}</span></span>
            ${enCurso ? '<span class="sello calido">Esta semana</span>' : (pasada ? '<span class="sello neutro">Pasó</span>' : '<span class="sello ambar">Próxima</span>')}
        `;
        lista.appendChild(item);
    });
}

// ==================== AGREGAR, EDITAR Y ELIMINAR ====================

function nuevoEvento() {
    const form = document.getElementById('eventoForm');
    form.reset();
    limpiarErrores(form);
    mostrarMensaje('#mensajeEvento', '', '');
    document.getElementById('eventoId').value = '';
    document.getElementById('eventoFecha').value = hoyTexto;
    document.getElementById('tituloEventoModal').innerText = 'Agregar fecha';
    abrirModal(document.getElementById('eventoModal'));
}

function editarEvento(id) {
    const evento = eventos.find((otro) => Number(otro.id) === id);
    if (!evento) {
        return;
    }

    const form = document.getElementById('eventoForm');
    limpiarErrores(form);
    mostrarMensaje('#mensajeEvento', '', '');
    document.getElementById('eventoId').value = evento.id;
    document.getElementById('eventoTitulo').value = evento.titulo;
    document.getElementById('eventoTipo').value = evento.tipo;
    document.getElementById('eventoFecha').value = evento.fecha;
    document.getElementById('eventoCurso').value = evento.curso ?? '';
    document.getElementById('eventoDescripcion').value = evento.descripcion ?? '';
    document.getElementById('tituloEventoModal').innerText = 'Editar fecha';
    abrirModal(document.getElementById('eventoModal'));
}

async function guardarEvento() {
    const form = document.getElementById('eventoForm');
    const boton = document.getElementById('btnGuardarEvento');
    limpiarErrores(form);

    const titulo = document.getElementById('eventoTitulo');
    const fecha = document.getElementById('eventoFecha');
    if (titulo.value.trim() === '' || fecha.value === '') {
        if (titulo.value.trim() === '') titulo.classList.add('con-error');
        if (fecha.value === '') fecha.classList.add('con-error');
        mostrarMensaje('#mensajeEvento', 'El título y la fecha son requeridos', 'error');
        return;
    }

    botonCargando(boton, true, 'Guardando...');

    try {

        const response = await fetch(`${BASE_URL}/calendario/apiStore`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(Object.fromEntries(new FormData(form)))
        });
        const result = await response.json();

        if (result.success) {
            cerrarModal(document.getElementById('eventoModal'));
            mostrarAlerta('Listo', result.message, 'success');
            loadEventos();
        } else {
            mostrarMensaje('#mensajeEvento', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró guardar la fecha', 'error');
    } finally {
        botonCargando(boton, false, 'Guardar fecha');
    }
}

async function eliminarEvento(id) {
    const evento = eventos.find((otro) => Number(otro.id) === id);
    const confirmado = await confirmar({
        titulo: 'Eliminar fecha',
        texto: `¿Quiere eliminar "${evento.titulo}" de su calendario?`,
        boton: 'Eliminar',
        peligro: true,
    });
    if (!confirmado) {
        return;
    }

    try {

        const response = await fetch(`${BASE_URL}/calendario/apiDelete/${id}`, { method: 'POST' });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            loadEventos();
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró eliminar la fecha', 'error');
    }
}
