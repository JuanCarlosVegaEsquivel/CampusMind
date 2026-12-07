// ==================== ESTUDIANTE: MIS TENDENCIAS ====================

let datosTendencia = null;
let medida = 'animo';

const textosMedida = {
    animo: { nombre: 'Ánimo', nombres: nombresAnimo },
    estres: { nombre: 'Estrés', nombres: nombresEstres },
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('tendencias.js loaded!');

    loadTendencias();

    configurarFiltros('#filtrosTendencia', (filtro) => {
        medida = filtro;
        dibujarGraficos();
    });
});

async function loadTendencias() {
    try {

        const response = await fetch(`${BASE_URL}/tendencia/apiDatos`);
        datosTendencia = await response.json();

        mostrarResumen();
        dibujarGraficos();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar sus tendencias', 'error');
    }
}

// Los últimos 14 días, de hace 13 días hasta hoy, en formato "2026-12-07"
function ultimosDias() {
    const dias = [];
    for (let i = 13; i >= 0; i--) {
        const dia = new Date();
        dia.setDate(dia.getDate() - i);
        dias.push(`${dia.getFullYear()}-${String(dia.getMonth() + 1).padStart(2, '0')}-${String(dia.getDate()).padStart(2, '0')}`);
    }
    return dias;
}

const promedio = (valores) => {
    if (valores.length === 0) {
        return null;
    }
    return Math.round((valores.reduce((suma, valor) => suma + valor, 0) / valores.length) * 10) / 10;
};

function mostrarResumen() {
    const { dias, semanas, cuatrimestre } = datosTendencia;

    if (cuatrimestre) {
        document.getElementById('fechaCuatrimestre').innerText = `${cuatrimestre.nombre} · semana ${cuatrimestre.semana}`;
    }

    const animo = promedio(dias.map((registro) => Number(registro.animo)));
    const estres = promedio(dias.map((registro) => Number(registro.estres)));

    document.getElementById('datoAnimo').innerText = animo === null ? 'Sin registros' : `${animo} de 5`;
    document.getElementById('datoEstres').innerText = estres === null ? 'Sin registros' : `${estres} de 5`;
    document.getElementById('datoDias').innerText = `${dias.length} de 14`;

    // La semana con el ánimo promedio más bajo
    if (semanas.length > 0) {
        const peor = semanas.reduce((menor, semana) => Number(semana.animo) < Number(menor.animo) ? semana : menor);
        document.getElementById('datoSemana').innerText = `Semana ${peor.semana} · ánimo ${peor.animo}`;
    }

    const resumen = document.getElementById('resumenTendencias');
    if (dias.length === 0) {
        resumen.innerHTML = 'Todavía no tiene registros en las últimas dos semanas. <a href="' + BASE_URL + '/checkin/index">Haga su check-in de hoy</a>.';
        return;
    }
    const lectura = leerAnimo(dias.map((registro) => Number(registro.animo)));
    resumen.innerText = `En las últimas dos semanas registró ${plural(dias.length, 'día', 'días')}. ${lectura.texto}`;
}

function dibujarGraficos() {
    const { dias, examenes, semanas, evaluaciones, cuatrimestre } = datosTendencia;
    const textos = textosMedida[medida];

    // ---- Últimos 14 días ----
    const fechas = ultimosDias();
    const porFecha = {};
    dias.forEach((registro) => {
        porFecha[registro.fecha] = Number(registro[medida]);
    });
    const fechasExamen = examenes.map((examen) => examen.fecha);

    dibujarBarras('#graficoDias', '#etiquetasDias', fechas.map((dia) => String(crearFecha(dia).getDate())), fechas.map((dia) => porFecha[dia] ?? null), {
        minimo: 0,
        maximo: 5,
        marcados: fechas.map((dia, indice) => fechasExamen.includes(dia) ? indice : -1).filter((indice) => indice >= 0),
    });

    document.getElementById('tituloDias').innerText = `${textos.nombre} de las últimas dos semanas`;
    document.getElementById('rangoDias').innerText =
        `${formatoFecha(fechas[0], { day: 'numeric', month: 'short' })} – ${formatoFecha(fechas[13], { day: 'numeric', month: 'short' })}`;

    const lectura = document.getElementById('lecturaDias');
    if (examenes.length > 0) {
        const ultimo = examenes[examenes.length - 1];
        lectura.innerText = `Marcado en rojo: ${ultimo.titulo} (${fechaDiaMes(ultimo.fecha)}).`;
    } else {
        lectura.innerText = '';
    }

    // ---- Por semana del cuatrimestre ----
    document.getElementById('tituloSemanas').innerText = `${textos.nombre} promedio por semana del cuatrimestre`;

    if (!cuatrimestre) {
        document.getElementById('notaSemanas').innerText = 'No hay un cuatrimestre en curso';
        return;
    }

    const totalSemanas = Number(cuatrimestre.semana);
    const porSemana = {};
    semanas.forEach((semana) => {
        porSemana[semana.semana] = Number(semana[medida]);
    });

    // Semanas que tienen parciales
    const semanasParciales = [];
    evaluaciones.forEach((evaluacion) => {
        for (let semana = Number(evaluacion.semana_inicio); semana <= Number(evaluacion.semana_fin); semana++) {
            semanasParciales.push(semana);
        }
    });

    const numeros = Array.from({ length: totalSemanas }, (_, indice) => indice + 1);
    dibujarBarras('#graficoSemanas', '#etiquetasSemanas', numeros.map((semana) => `S${semana}`), numeros.map((semana) => porSemana[semana] ?? null), {
        minimo: 0,
        maximo: 5,
        marcados: numeros.map((semana, indice) => semanasParciales.includes(semana) ? indice : -1).filter((indice) => indice >= 0),
    });

    document.getElementById('notaSemanas').innerText = `${plural(semanas.length, 'semana con registros', 'semanas con registros')} de ${totalSemanas}`;
}
