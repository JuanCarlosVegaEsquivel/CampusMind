// ==================== AVISO FLOTANTE ====================

const aviso = document.querySelector("#aviso");
let temporizadorAviso;

const mostrarAviso = (texto) => {
  aviso.innerText = texto;
  aviso.classList.add("visible");
  clearTimeout(temporizadorAviso);
  temporizadorAviso = setTimeout(() => {
    aviso.classList.remove("visible");
  }, 2400);
};

// ==================== AYUDA EN CRISIS ====================

const btnCrisis = document.querySelector("#btnCrisis");
const panelCrisis = document.querySelector("#panelCrisis");

if (btnCrisis) {
  btnCrisis.addEventListener("click", () => {
    panelCrisis.classList.toggle("d-none");
    const abierto = !panelCrisis.classList.contains("d-none");
    btnCrisis.setAttribute("aria-expanded", abierto);
  });
}

// ==================== BOTÓN VOLVER ====================

const btnVolver = document.querySelector("#btnVolver");
const nombrePagina = document.body.dataset.pagina;

const leerHistorial = () => {
  return JSON.parse(sessionStorage.getItem("historial") || "[]");
};

const guardarHistorial = (historial) => {
  sessionStorage.setItem("historial", JSON.stringify(historial));
};

const mostrarBotonVolver = () => {
  const historial = leerHistorial();

  while (historial.length > 0 && historial[historial.length - 1].url === location.href) {
    historial.pop();
  }
  guardarHistorial(historial);

  const anterior = historial[historial.length - 1];

  if (anterior) {
    btnVolver.innerText = `← Volver a ${anterior.nombre}`;
    btnVolver.classList.remove("d-none");
  }
};

btnVolver.addEventListener("click", () => {
  const historial = leerHistorial();
  const anterior = historial.pop();
  guardarHistorial(historial);
  location.href = anterior.url;
});

// ==================== ENLACES DE OTRAS PARTES DEL EQUIPO ====================

document.addEventListener("click", (event) => {
  if (event.target.closest(".otra-parte")) {
    event.preventDefault();
    mostrarAviso("Esta pantalla la diseña otra parte del equipo");
    return;
  }

  const enlace = event.target.closest("a[href]");
  if (!enlace || enlace.getAttribute("href") === "#") {
    return;
  }

  if (enlace.classList.contains("menu-item")) {
    guardarHistorial([]);
  } else {
    const historial = leerHistorial();
    historial.push({ nombre: nombrePagina, url: location.href });
    guardarHistorial(historial);
  }
});

// ==================== FUNCIONES DE APOYO ====================

const mostrarMensaje = (idMensaje, texto, tipo) => {
  const mensaje = document.querySelector(idMensaje);
  mensaje.innerText = texto;
  mensaje.className = `mensaje ${tipo}`;
};

const limpiarErrores = (form) => {
  form.querySelectorAll(".campo").forEach((campo) => {
    campo.classList.remove("con-error");
  });
};

const configurarFiltros = (idFiltros, alCambiar) => {
  const botones = document.querySelectorAll(`${idFiltros} .btn-filtro`);

  botones.forEach((boton) => {
    boton.setAttribute("aria-pressed", boton.classList.contains("activo"));

    boton.addEventListener("click", () => {
      botones.forEach((otro) => {
        otro.classList.remove("activo");
        otro.setAttribute("aria-pressed", "false");
      });
      boton.classList.add("activo");
      boton.setAttribute("aria-pressed", "true");
      alCambiar(boton.dataset.filtro);
    });
  });
};

const textoConteo = (visibles, total, nombre, filtrado) => {
  if (filtrado) {
    return `${visibles} en esta página`;
  }
  return `Mostrando ${visibles} de ${total} ${nombre}`;
};

const crearPista = (porcentaje, alta) => {
  return `<div class="pista ${alta ? "alta" : ""}"><span style="width: ${Math.min(porcentaje, 100)}%;"></span></div>`;
};

const crearAnimo = (valores) => {
  let cuadros = "";
  valores.forEach((valor) => {
    cuadros += `<span class="a${valor}"></span>`;
  });
  return `<div class="animo">${cuadros}</div>`;
};

const dibujarBarras = (idGrafico, idEtiquetas, etiquetas, valores, opciones) => {
  const { minimo, maximo, marcados } = opciones;
  const grafico = document.querySelector(idGrafico);
  const contenedorEtiquetas = document.querySelector(idEtiquetas);
  grafico.innerHTML = "";
  contenedorEtiquetas.innerHTML = "";

  valores.forEach((valor, indice) => {
    const marcada = marcados.includes(indice);
    const altura = valor === null ? 0 : ((valor - minimo) / (maximo - minimo)) * 100;

    const columna = document.createElement("div");
    columna.className = marcada ? "columna marcada" : "columna";
    columna.innerHTML = `<span class="columna-valor">${valor === null ? "—" : valor}</span>
                         <span class="columna-relleno" style="height: ${Math.max(altura, 3)}%"></span>`;
    grafico.append(columna);

    const etiqueta = document.createElement("span");
    etiqueta.innerText = etiquetas[indice];
    if (marcada) {
      etiqueta.className = "marcada";
    }
    contenedorEtiquetas.append(etiqueta);
  });
};

// Evita que un texto escrito por un usuario se interprete como HTML
const escaparHtml = (texto) => {
  const div = document.createElement("div");
  div.innerText = texto ?? "";
  return div.innerHTML;
};

const plural = (cantidad, singular, varios) => {
  return `${cantidad} ${cantidad === 1 ? singular : varios}`;
};

// ==================== FECHAS ====================

// Convierte "2026-12-08" o "2026-12-08 11:00:00" (formato de MySQL) en una fecha de JavaScript
const crearFecha = (texto) => {
  return new Date(texto.length === 10 ? `${texto}T00:00:00` : texto.replace(" ", "T"));
};

const formatoFecha = (texto, opciones) => {
  return crearFecha(texto).toLocaleDateString("es-CR", opciones).replace(/\./g, "").replace(",", "");
};

// "lun 9 nov"
const fechaCorta = (texto) => {
  return formatoFecha(texto, { weekday: "short", day: "numeric", month: "short" });
};

// "9 de noviembre"
const fechaDiaMes = (texto) => {
  return formatoFecha(texto, { day: "numeric", month: "long" });
};

// "8:00" a partir de "08:00:00" o de "2026-12-08 08:00:00"
const horaCorta = (texto) => {
  const hora = texto.length > 8 ? texto.substring(11, 16) : texto.substring(0, 5);
  return hora.replace(/^0/, "");
};

// "mar 8 dic · 11:00"
const fechaHora = (texto) => {
  return `${fechaCorta(texto)} · ${horaCorta(texto)}`;
};

const esHoy = (texto) => {
  return crearFecha(texto).toDateString() === new Date().toDateString();
};

// "Hoy, 7:52", "Ayer", "Hace 3 días", "Hace 2 meses"
const textoHace = (texto) => {
  if (!texto) {
    return "Nunca";
  }
  const fecha = crearFecha(texto);
  const hoy = new Date();
  const dias = Math.floor((new Date(hoy.toDateString()) - new Date(fecha.toDateString())) / 86400000);

  if (dias === 0) {
    return `Hoy, ${horaCorta(texto)}`;
  }
  if (dias === 1) {
    return "Ayer";
  }
  if (dias < 30) {
    return `Hace ${dias} días`;
  }
  const meses = Math.floor(dias / 30);
  return meses === 1 ? "Hace 1 mes" : `Hace ${meses} meses`;
};

// "08:30:00" -> 510 minutos desde la medianoche
const aMinutos = (texto) => {
  const partes = texto.split(":");
  return Number(partes[0]) * 60 + Number(partes[1]);
};

// 510 -> "8:30"
const textoMinutos = (minutos) => {
  return `${Math.floor(minutos / 60)}:${String(minutos % 60).padStart(2, "0")}`;
};

// Minutos que van del día de hoy, según la hora de la computadora
const minutosAhora = () => {
  const ahora = new Date();
  return ahora.getHours() * 60 + ahora.getMinutes();
};

// ==================== LECTURA DEL ÁNIMO (escala de 1 a 5) ====================

const nombresAnimo = { 1: "muy bajo", 2: "bajo", 3: "regular", 4: "bien", 5: "muy bien" };

// Frase corta sobre cómo viene el ánimo; alerta = true si conviene ponerle atención
const leerAnimo = (valores) => {
  if (valores.length === 0) {
    return { texto: "No ha registrado su ánimo en estos días.", alerta: false };
  }

  // Cuántos días seguidos ha bajado, contando desde el último registro
  let bajando = 0;
  for (let i = valores.length - 1; i > 0 && valores[i] < valores[i - 1]; i--) {
    bajando++;
  }

  const ultimo = valores[valores.length - 1];
  const primero = valores[0];

  if (bajando >= 2) {
    return { texto: `Su ánimo viene bajando hace ${bajando} días.`, alerta: true };
  }
  if (ultimo <= 2) {
    return { texto: "Su último registro de ánimo fue bajo.", alerta: true };
  }
  if (ultimo > primero) {
    return { texto: "Su ánimo viene mejorando.", alerta: false };
  }
  if (ultimo < primero) {
    return { texto: "Su ánimo bajó un poco en estos días.", alerta: false };
  }
  return { texto: "Su ánimo se ha mantenido estable.", alerta: false };
};

const mostrarFechaDeHoy = () => {
  const texto = new Date().toLocaleDateString("es-CR", { weekday: "long", day: "numeric", month: "long" }).replace(",", "");
  document.querySelectorAll("[data-fecha-hoy]").forEach((elemento) => {
    elemento.innerText = texto.charAt(0).toUpperCase() + texto.slice(1);
  });
};

// ==================== COMPONENTES DE BOOTSTRAP ====================

// Aviso que aparece arriba a la derecha y se cierra solo (toast de Bootstrap).
// tipo: 'success', 'error' o 'info'
const estilosAviso = {
  success: { clase: "text-bg-success", icono: "✓" },
  error: { clase: "text-bg-danger", icono: "!" },
  info: { clase: "text-bg-secondary", icono: "i" },
};

function mostrarAlerta(titulo, mensaje, tipo = "info") {
  const estilo = estilosAviso[tipo] ?? estilosAviso.info;
  const aviso = document.createElement("div");
  aviso.className = `toast align-items-center border-0 ${estilo.clase}`;
  aviso.setAttribute("role", tipo === "error" ? "alert" : "status");
  aviso.setAttribute("aria-live", tipo === "error" ? "assertive" : "polite");
  aviso.setAttribute("aria-atomic", "true");
  aviso.innerHTML = `
    <div class="d-flex">
      <div class="toast-body">
        <strong class="me-1">${estilo.icono} ${escaparHtml(titulo)}.</strong> ${escaparHtml(mensaje)}
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
    </div>`;

  document.getElementById("contenedorAvisos").appendChild(aviso);
  aviso.addEventListener("hidden.bs.toast", () => aviso.remove());
  bootstrap.Toast.getOrCreateInstance(aviso, { delay: tipo === "error" ? 7000 : 4000 }).show();
}

// Pregunta antes de una acción (modal de Bootstrap). Devuelve true si la persona confirma.
function confirmar({ titulo, texto, boton, peligro = false }) {
  const modal = document.getElementById("modalConfirmar");
  const btnConfirmar = document.getElementById("btnConfirmar");
  document.getElementById("tituloConfirmar").innerText = titulo;
  document.getElementById("textoConfirmar").innerText = texto;
  btnConfirmar.innerText = boton;
  btnConfirmar.className = `btn ${peligro ? "btn-danger" : "btn-primario"}`;

  return new Promise((resolver) => {
    let confirmado = false;
    btnConfirmar.onclick = () => {
      confirmado = true;
      bootstrap.Modal.getOrCreateInstance(modal).hide();
    };
    modal.addEventListener("hidden.bs.modal", () => resolver(confirmado), { once: true });
    bootstrap.Modal.getOrCreateInstance(modal).show();
  });
}

const abrirModal = (modal) => bootstrap.Modal.getOrCreateInstance(modal).show();
const cerrarModal = (modal) => bootstrap.Modal.getOrCreateInstance(modal).hide();

// Botón de guardar: muestra un spinner de Bootstrap mientras espera al servidor
const botonCargando = (boton, cargando, texto) => {
  boton.disabled = cargando;
  boton.innerHTML = cargando
    ? `<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>${texto}`
    : texto;
};

// Quita los tooltips antes de volver a dibujar una lista, para que no queden pegados
const limpiarTooltips = (contenedor) => {
  contenedor.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((elemento) => {
    bootstrap.Tooltip.getInstance(elemento)?.dispose();
  });
};

// Activa los tooltips de Bootstrap de los elementos que se acaban de dibujar
const activarTooltips = (contenedor = document) => {
  contenedor.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((elemento) => {
    bootstrap.Tooltip.getOrCreateInstance(elemento);
  });
};

// Cuadros de ánimo con un tooltip que dice el día y cómo se sintió
const crearAnimoConDias = (registros, grande = false) => {
  const descripcion = registros.map((registro) => nombresAnimo[registro.animo]).join(", ");
  let cuadros = "";
  registros.forEach((registro) => {
    const texto = `${fechaCorta(registro.fecha)}: ${nombresAnimo[registro.animo]}`;
    cuadros += `<span class="a${registro.animo}" data-bs-toggle="tooltip" data-bs-title="${texto}"></span>`;
  });
  return `<div class="animo${grande ? " grande" : ""}" aria-label="Ánimo de los últimos días: ${descripcion}">${cuadros}</div>`;
};

// ==================== CONTADOR DE SOLICITUDES DEL MENÚ ====================

async function loadContadorMenu() {
  const contador = document.getElementById("contadorMenu");
  if (!contador) {
    return;
  }

  try {
    const response = await fetch(`${BASE_URL}/cita/apiPendientes`);
    const result = await response.json();
    contador.innerText = result.total;
    contador.classList.toggle("d-none", result.total === 0);
  } catch (error) {
    contador.classList.add("d-none");
  }
}

// ==================== INICIO ====================

mostrarBotonVolver();
mostrarFechaDeHoy();
loadContadorMenu();
