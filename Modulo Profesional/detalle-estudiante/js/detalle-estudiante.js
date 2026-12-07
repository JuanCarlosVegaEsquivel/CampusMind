// ==================== PROFESIONAL: DETALLE DEL ESTUDIANTE ====================

const tiposEvento = {
    examen: { texto: "Examen", tipo: "calido" },
    entrega: { texto: "Entrega", tipo: "ambar" },
    otro: { texto: "Otro", tipo: "neutro" },
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('detalle-estudiante.js loaded!');

    loadDetalle();

    const formNota = document.getElementById('formNota');
    const notaTexto = document.getElementById('notaTexto');

    formNota.addEventListener('submit', async (e) => {
        e.preventDefault();

        const data = {
            texto: notaTexto.value.trim()
        };

        if (data.texto.length < 10) {
            notaTexto.classList.add('con-error');
            mostrarMensaje('#mensajeNota', 'Escriba al menos una oración para guardar la nota.', 'error');
            return;
        }

        const btnGuardarNota = document.getElementById('btnGuardarNota');
        const originalText = btnGuardarNota.textContent;
        botonCargando(btnGuardarNota, true, 'Guardando...');

        try {

            const response = await fetch(`${BASE_URL}/seguimiento/apiNota/${SEGUIMIENTO_ID}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result =  await response.json();

            if(result.success) {
                formNota.reset();
                mostrarMensaje('#mensajeNota', `${result.message}.`, 'exito');
                loadDetalle();
            } else {
                mostrarAlerta('Error', result.message, 'error');
            }

        } catch (error) {
            mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            botonCargando(btnGuardarNota, false, originalText);
        }
    });

    notaTexto.addEventListener('input', () => {
        notaTexto.classList.remove('con-error');
        mostrarMensaje('#mensajeNota', '', '');
    });
});

// agendar-cita.js la llama después de guardar la cita
function alAgendarCita() {
    loadDetalle();
}

async function loadDetalle() {
    try {
        const response = await fetch(`${BASE_URL}/seguimiento/apiDetalle/${SEGUIMIENTO_ID}`);
        const result = await response.json();

        if (!result.success) {
            mostrarAlerta('Error', result.message, 'error');
            return;
        }

        const datos = result.data;
        mostrarFicha(datos.seguimiento, datos.resumen);
        mostrarAnimo(datos.seguimiento, datos.animo, datos.examenes);
        mostrarEventos(datos.seguimiento, datos.eventos);
        mostrarNotas(datos.notas);

    } catch (error) {
        mostrarAlerta('Error', 'No se logró cargar el detalle del estudiante', 'error');
    }
}

// ==================== FICHA Y DATOS ====================

function mostrarFicha(seguimiento, resumen) {
    document.getElementById('fichaInicial').innerText = seguimiento.estudiante.charAt(0);
    document.getElementById('fichaNombre').innerText = seguimiento.estudiante;
    // Los pronombres que el estudiante eligió en Mi perfil (si los indicó)
    if (seguimiento.pronombres) {
        const pronombres = document.createElement('small');
        pronombres.className = 'fs-6 fw-normal text-body-secondary ms-2';
        pronombres.innerText = `(${seguimiento.pronombres})`;
        document.getElementById('fichaNombre').appendChild(pronombres);
    }

    // Lo que el estudiante le comparte y lo que no
    let permisos = '<span class="td-gris">Le comparte:</span> ';
    const noComparte = ['sus notas personales'];

    if (Number(seguimiento.comparte_animo)) {
        permisos += '<span class="sello">Registro de ánimo</span> ';
    } else {
        noComparte.unshift('su ánimo');
    }
    if (Number(seguimiento.comparte_calendario)) {
        permisos += '<span class="sello">Calendario académico</span> ';
    } else {
        noComparte.unshift('su calendario');
    }
    if (!Number(seguimiento.comparte_animo) && !Number(seguimiento.comparte_calendario)) {
        permisos += '<span class="td-gris">nada todavía</span> ';
    }
    permisos += `<span class="td-gris">· No comparte ${noComparte.join(' ni ')}</span>`;
    document.getElementById('fichaPermisos').innerHTML = permisos;

    document.getElementById('datoCarrera').innerText = seguimiento.carrera || 'Sin indicar';
    document.getElementById('datoDesde').innerText = fechaDiaMes(seguimiento.created_at);

    const sesiones = Number(resumen.sesiones);
    let textoSesiones = 'Ninguna todavía';
    if (sesiones > 0) {
        textoSesiones = `${sesiones}, la última ${esHoy(resumen.ultima) ? 'hoy' : 'el ' + fechaDiaMes(resumen.ultima)}`;
    }
    document.getElementById('datoSesiones').innerText = textoSesiones;

    document.getElementById('datoProxima').innerText = resumen.proxima ? fechaHora(resumen.proxima) : 'Sin agendar';
}

// ==================== GRÁFICO DE ÁNIMO ====================

// Fecha "AAAA-MM-DD" de hace $atras días, según la computadora
function fechaHaceDias(atras) {
    const fecha = new Date();
    fecha.setDate(fecha.getDate() - atras);
    const mes = String(fecha.getMonth() + 1).padStart(2, '0');
    const dia = String(fecha.getDate()).padStart(2, '0');
    return `${fecha.getFullYear()}-${mes}-${dia}`;
}

function mostrarAnimo(seguimiento, animo, examenes) {
    const lectura = document.getElementById('lecturaAnimo');
    const panelGrafico = document.getElementById('panelGrafico');

    // Los 14 días que se muestran, del más viejo a hoy
    const dias = [];
    for (let atras = 13; atras >= 0; atras--) {
        dias.push(fechaHaceDias(atras));
    }
    document.getElementById('rangoAnimo').innerText =
        `${formatoFecha(dias[0], { day: 'numeric', month: 'short' })} – ${formatoFecha(dias[13], { day: 'numeric', month: 'short' })}`;

    if (!Number(seguimiento.comparte_animo)) {
        panelGrafico.classList.add('d-none');
        lectura.className = 'animo-lectura nota-grafico';
        lectura.innerText = 'El estudiante no le comparte su registro de ánimo.';
        return;
    }
    panelGrafico.classList.remove('d-none');

    const porFecha = {};
    animo.forEach((registro) => {
        porFecha[registro.fecha] = Number(registro.animo);
    });
    const valores = dias.map((dia) => porFecha[dia] ?? null);

    const fechasExamen = examenes.map((examen) => examen.fecha);
    const marcados = dias
        .map((dia, indice) => fechasExamen.includes(dia) ? indice : -1)
        .filter((indice) => indice >= 0);

    dibujarBarras('#graficoAnimo', '#etiquetasAnimo', dias.map((dia) => String(crearFecha(dia).getDate())), valores, {
        minimo: 0,
        maximo: 5,
        marcados: marcados,
    });

    // Lectura corta del ánimo; si bajó, se relaciona con el último examen
    const resultado = leerAnimo(valores.filter((valor) => valor !== null));
    let texto = resultado.texto;
    if (resultado.alerta && examenes.length > 0) {
        const ultimo = examenes[examenes.length - 1];
        texto += ` Tuvo ${ultimo.titulo.charAt(0).toLowerCase() + ultimo.titulo.slice(1)} el ${fechaDiaMes(ultimo.fecha)}.`;
    }
    lectura.className = `animo-lectura nota-grafico ${resultado.alerta ? 'alerta' : ''}`;
    lectura.innerText = texto;
}

// ==================== CALENDARIO ACADÉMICO ====================

function mostrarEventos(seguimiento, eventos) {
    const lista = document.getElementById('listaEventos');
    lista.innerHTML = '';

    if (!Number(seguimiento.comparte_calendario)) {
        lista.innerHTML = '<li class="td-gris">El estudiante no le comparte su calendario académico.</li>';
        return;
    }

    if (eventos.length === 0) {
        lista.innerHTML = '<li class="td-gris">No tiene fechas próximas en su calendario.</li>';
        return;
    }

    eventos.forEach((evento) => {
        const tipo = tiposEvento[evento.tipo];
        const item = document.createElement('li');
        item.innerHTML = `
            <time datetime="${evento.fecha}">${fechaCorta(evento.fecha)}</time>
            <span>${escaparHtml(evento.titulo)}</span>
            <span class="sello ${tipo.tipo}">${tipo.texto}</span>
        `;
        lista.appendChild(item);
    });
}

// ==================== NOTAS DE SEGUIMIENTO ====================

function mostrarNotas(notas) {
    const lista = document.getElementById('listaNotas');
    lista.innerHTML = '';

    if (notas.length === 0) {
        lista.innerHTML = '<p class="td-gris">Todavía no hay notas de este estudiante.</p>';
        return;
    }

    notas.forEach((nota) => {
        let sesion = ' · sin cita';
        if (nota.modalidad === 'virtual') {
            sesion = ' · sesión virtual';
        } else if (nota.modalidad === 'presencial') {
            sesion = ' · presencial';
        }

        const item = document.createElement('div');
        item.className = 'nota-seguimiento';
        item.innerHTML = `<div class="nota-cabeza"><strong>${fechaDiaMes(nota.created_at)}${sesion}</strong><span>${escaparHtml(nota.autor)}</span></div>
                          <p class="nota-texto"></p>`;
        item.querySelector('.nota-texto').innerText = nota.texto;
        lista.appendChild(item);
    });
}
