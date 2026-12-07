// ==================== PROFESIONAL: ESTUDIANTES EN SEGUIMIENTO ====================

// Texto y color de cada estado del seguimiento
const estadosSeguimiento = {
    nuevo: { texto: "Nuevo", tipo: "pendiente" },
    estable: { texto: "Estable", tipo: "activa" },
    mejorando: { texto: "Mejorando", tipo: "activa" },
    atencion: { texto: "Necesita atención", tipo: "alerta" },
};

// Sello junto a la próxima cita cuando todavía no está confirmada
const sellosCita = {
    pendiente: { texto: "Por confirmar", tipo: "ambar" },
    reprogramar: { texto: "Pide cambio", tipo: "calido" },
};

let estudiantes = [];
const filtroEstudiantes = { grupo: "todas", texto: "" };

document.addEventListener('DOMContentLoaded', () => {
    console.log('seguimiento.js loaded!');

    loadEstudiantes();

    configurarFiltros("#filtrosEstudiantes", (filtro) => {
        filtroEstudiantes.grupo = filtro;
        mostrarEstudiantes();
    });

    document.getElementById('buscarEstudiante').addEventListener('input', (event) => {
        filtroEstudiantes.texto = event.target.value.trim().toLowerCase();
        mostrarEstudiantes();
    });
});

async function loadEstudiantes() {
    const loader = document.getElementById('tableLoader');
    const table = document.getElementById('estudiantesTable');

    loader.classList.remove('d-none');
    table.classList.add('d-none');

    try {

        const response = await fetch(`${BASE_URL}/seguimiento/apiList`);
        estudiantes = await response.json();

        const atencion = estudiantes.filter((estudiante) => estudiante.estado === 'atencion').length;
        const sinCita = estudiantes.filter((estudiante) => !estudiante.proxima_cita).length;
        document.getElementById('resumenSeguimiento').innerHTML =
            `Acompaña a <strong>${plural(estudiantes.length, 'estudiante', 'estudiantes')}</strong>.
             <strong>${atencion}</strong> ${atencion === 1 ? 'necesita' : 'necesitan'} atención y
             <strong>${sinCita}</strong> no ${sinCita === 1 ? 'tiene' : 'tienen'} próxima cita.`;

        mostrarEstudiantes();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar los estudiantes', 'error');
    } finally {
        loader.classList.add('d-none');
        table.classList.remove('d-none');
    }
}

function mostrarEstudiantes() {
    const tbody = document.getElementById('estudiantesBody');
    limpiarTooltips(tbody);
    tbody.innerHTML = '';

    const { grupo, texto } = filtroEstudiantes;
    const visibles = estudiantes.filter((estudiante) => {
        const coincideGrupo = grupo === "todas"
            || (grupo === "atencion" && estudiante.estado === "atencion")
            || (grupo === "sin-cita" && !estudiante.proxima_cita);
        const coincideTexto = estudiante.estudiante.toLowerCase().includes(texto);
        return coincideGrupo && coincideTexto;
    });

    visibles.forEach(estudiante => {
        const estado = estadosSeguimiento[estudiante.estado];
        const sesiones = Number(estudiante.sesiones);

        // Próxima cita, con sello si falta confirmarla
        let celdaCita = '<td class="td-gris">Sin agendar</td>';
        if (estudiante.proxima_cita) {
            const sello = sellosCita[estudiante.proxima_estado];
            const fecha = esHoy(estudiante.proxima_cita)
                ? `Hoy · ${horaCorta(estudiante.proxima_cita)}`
                : fechaHora(estudiante.proxima_cita);
            celdaCita = `<td>${fecha} ${sello ? `<span class="sello ${sello.tipo}">${sello.texto}</span>` : ''}</td>`;
        }

        // Ánimo: solo si lo comparte y tiene registros
        let celdaAnimo = '<td class="animo-vacio">No comparte su ánimo</td>';
        if (Number(estudiante.comparte_animo)) {
            celdaAnimo = estudiante.animo.length > 0
                ? `<td>${crearAnimoConDias(estudiante.animo)}</td>`
                : '<td class="animo-vacio">Aún no hay registros</td>';
        }

        let comparte = '';
        if (Number(estudiante.comparte_animo)) {
            comparte += '<span class="sello neutro">Ánimo</span> ';
        }
        if (Number(estudiante.comparte_calendario)) {
            comparte += '<span class="sello neutro">Calendario</span> ';
        }

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="td-nombre">${escaparHtml(estudiante.estudiante)}</span></td>
            <td>${sesiones}<br><span class="td-sub">desde ${fechaDiaMes(estudiante.created_at)}</span></td>
            ${celdaCita}
            ${celdaAnimo}
            <td>${comparte || '<span class="td-gris">Nada</span>'}</td>
            <td><span class="estado ${estado.tipo}">${estado.texto}</span></td>
            <td class="celda-acciones">
                <a href="${BASE_URL}/seguimiento/detalle/${estudiante.id}" class="btn-texto">Ver detalle</a>
            </td>
        `;

        tbody.appendChild(tr);
    });

    activarTooltips(tbody);
    document.getElementById('estudiantesVacio').classList.toggle('d-none', visibles.length > 0);
    document.getElementById('estudiantesConteo').innerText = textoConteo(
        visibles.length,
        estudiantes.length,
        'estudiantes',
        grupo !== "todas" || texto !== "",
    );
}
