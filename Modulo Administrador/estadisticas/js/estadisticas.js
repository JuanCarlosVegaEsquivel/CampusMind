// ==================== ADMINISTRADOR: RESUMEN Y ESTADÍSTICAS ====================

document.addEventListener('DOMContentLoaded', () => {
    console.log('estadisticas.js loaded!');

    loadEstadisticas();
});

async function loadEstadisticas() {
    try {
        const response = await fetch(`${BASE_URL}/estadistica/apiResumen`);
        const result = await response.json();

        if (!result.success) {
            mostrarAlerta('Aviso', result.message, 'info');
            return;
        }

        const datos = result.data;
        mostrarResumen(datos);
        mostrarGraficos(datos);
        mostrarRankingRecursos(datos.recursos);
        mostrarRankingCarga(datos.carga);

    } catch (error) {
        mostrarAlerta('Error', 'No se lograron cargar las estadísticas', 'error');
    }
}

function mostrarResumen(datos) {
    document.getElementById('semanaCuatrimestre').innerText = `Semana ${datos.semana} del cuatrimestre`;

    // Compara el ánimo de esta semana con el de la semana pasada
    const promedios = datos.semanas.map((semana) => semana.animo);
    const actual = promedios[promedios.length - 1];
    const anterior = promedios[promedios.length - 2];

    let tendencia = '';
    if (actual !== null && anterior !== null && anterior !== undefined) {
        if (actual < anterior) {
            tendencia = 'El ánimo promedio bajó respecto a la semana pasada';
        } else if (actual > anterior) {
            tendencia = 'El ánimo promedio subió respecto a la semana pasada';
        } else {
            tendencia = 'El ánimo promedio se mantuvo igual que la semana pasada';
        }
        tendencia += datos.enEvaluacion ? ', en plena época de parciales.' : '.';
    }

    document.getElementById('resumenEstadisticas').innerHTML =
        `Esta semana hubo <strong>${plural(datos.registrosSemana, 'registro de ánimo', 'registros de ánimo')}</strong> y
         <strong>${plural(datos.citasSemana, 'cita', 'citas')}</strong>. ${tendencia}`;
}

function mostrarGraficos(datos) {
    const etiquetas = datos.semanas.map((semana) => `S${semana.semana}`);
    const marcados = datos.semanas
        .map((semana, indice) => datos.semanasEvaluacion.includes(semana.semana) ? indice : -1)
        .filter((indice) => indice >= 0);

    const citas = datos.semanas.map((semana) => semana.citas);

    dibujarBarras("#graficoAnimo", "#etiquetasAnimo", etiquetas, datos.semanas.map((semana) => semana.animo), {
        minimo: 0,
        maximo: 5,
        marcados: marcados,
    });
    dibujarBarras("#graficoCitas", "#etiquetasCitas", etiquetas, citas, {
        minimo: 0,
        maximo: Math.max(...citas, 1) + 1,
        marcados: marcados,
    });
}

function mostrarRankingRecursos(recursos) {
    const ranking = document.getElementById('rankingRecursos');
    ranking.innerHTML = '';

    if (recursos.length === 0) {
        ranking.innerHTML = '<li class="td-gris">Todavía no se ha consultado ningún recurso.</li>';
        return;
    }

    const maximo = recursos[0].consultas;

    recursos.forEach((recurso, indice) => {
        const porcentaje = Math.round((recurso.consultas / maximo) * 100);
        const texto = indice === 0 ? `${recurso.consultas} consultas` : recurso.consultas;

        const item = document.createElement('li');
        item.innerHTML = `<div class="ranking-cabeza"><strong>${escaparHtml(recurso.titulo)}</strong><span>${texto}</span></div>
                          ${crearPista(porcentaje, false)}`;
        ranking.appendChild(item);
    });
}

function mostrarRankingCarga(carga) {
    const ranking = document.getElementById('rankingCarga');
    ranking.innerHTML = '';

    carga.forEach((profesional) => {
        const porcentaje = Math.round((profesional.citas / profesional.cupo) * 100);

        const item = document.createElement('li');
        item.innerHTML = `<div class="ranking-cabeza"><strong>${escaparHtml(profesional.nombre)}</strong><span>${profesional.citas} de ${profesional.cupo}</span></div>
                          ${crearPista(porcentaje, porcentaje >= 80)}`;
        ranking.appendChild(item);
    });

    // Sugerencia: quién está cerca de su límite y a quién se le pueden asignar solicitudes
    const llenos = carga.filter((profesional) => profesional.citas / profesional.cupo >= 0.8);
    const libres = carga
        .filter((profesional) => profesional.citas / profesional.cupo < 0.5)
        .map((profesional) => profesional.nombre);

    let sugerencia = 'Ningún profesional está cerca de su límite de citas esta semana.';
    if (llenos.length > 0) {
        const nombres = llenos.map((profesional) => profesional.nombre).join(' y ');
        sugerencia = `${nombres} ${llenos.length === 1 ? 'está' : 'están'} cerca de su límite.`;
        if (libres.length > 0) {
            sugerencia += ` Se podrían asignar las nuevas solicitudes a ${libres.join(' o ')}.`;
        }
    }
    document.getElementById('sugerenciaCarga').innerText = sugerencia;
}
