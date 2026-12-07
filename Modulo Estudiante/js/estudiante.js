// ==================== MÓDULO ESTUDIANTE: DATOS QUE USAN VARIAS PANTALLAS ====================

const tiposEventoEstudiante = {
    examen: { texto: "Examen", tipo: "calido" },
    entrega: { texto: "Entrega", tipo: "ambar" },
    otro: { texto: "Otro", tipo: "neutro" },
};

const formatosRecurso = {
    articulo: "Artículo",
    audio: "Audio",
    video: "Video",
    ejercicio: "Ejercicio guiado",
};

// Texto y color de cada estado de una cita, visto desde el estudiante
const estadosCitaEstudiante = {
    pendiente: { texto: "Esperando confirmación", tipo: "pendiente" },
    confirmada: { texto: "Confirmada", tipo: "activa" },
    reprogramar: { texto: "Pidió otra hora", tipo: "alerta" },
    rechazada: { texto: "No se pudo atender", tipo: "desactivada" },
    cancelada: { texto: "Cancelada", tipo: "desactivada" },
    atendida: { texto: "Atendida", tipo: "activa" },
};

const nombresEstres = { 1: "muy bajo", 2: "bajo", 3: "medio", 4: "alto", 5: "muy alto" };

// "Faltan 3 días", "Mañana", "Hoy"
const textoFaltan = (texto) => {
    const hoy = new Date(new Date().toDateString());
    const dias = Math.round((new Date(crearFecha(texto).toDateString()) - hoy) / 86400000);
    if (dias === 0) {
        return "Hoy";
    }
    if (dias === 1) {
        return "Mañana";
    }
    return `En ${dias} días`;
};

// Lista de fechas académicas (exámenes y entregas)
const crearItemEvento = (evento) => {
    const tipo = tiposEventoEstudiante[evento.tipo];
    return `
        <time datetime="${evento.fecha}">${fechaCorta(evento.fecha)}</time>
        <span>${escaparHtml(evento.titulo)}<br><span class="td-sub">${textoFaltan(evento.fecha)}${evento.curso ? ` · ${escaparHtml(evento.curso)}` : ""}</span></span>
        <span class="sello ${tipo.tipo}">${tipo.texto}</span>
    `;
};
