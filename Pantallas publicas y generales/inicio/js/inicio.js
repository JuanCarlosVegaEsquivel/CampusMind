// ==================== PÚBLICA: INICIO ====================

const funciones = [
  {
    titulo: "Check-in diario",
    texto: "Registre su ánimo y su nivel de estrés en menos de un minuto, con una nota opcional.",
  },
  {
    titulo: "Mis tendencias",
    texto: "Vea gráficos por semana y por cuatrimestre para identificar sus períodos de mayor estrés.",
  },
  {
    titulo: "Calendario académico",
    texto: "Anote exámenes y entregas: CampusMind los relaciona con su ánimo y le sugiere recursos antes.",
  },
  {
    titulo: "Recursos de autocuidado",
    texto: "Respiración, manejo del estrés, higiene del sueño y organización del tiempo, con favoritos.",
  },
  {
    titulo: "Citas con profesionales",
    texto: "Solicite, reprograme o cancele citas con orientación o psicología de su universidad.",
  },
  {
    titulo: "Ayuda en crisis",
    texto: "Un botón siempre visible con las líneas de atención inmediata, desde cualquier pantalla.",
  },
];

const pasos = [
  { titulo: "Cree su cuenta", texto: "Use su correo y una contraseña segura." },
  { titulo: "Registre cómo se siente", texto: "Un check-in rápido cada día basta para ver patrones." },
  { titulo: "Reciba apoyo a tiempo", texto: "Consulte recursos o agende una cita antes de que el estrés se acumule." },
];

const privacidad = [
  "Sus check-ins y sus notas solo los ve usted.",
  "Usted decide qué profesional puede ver su ánimo y su calendario, y puede quitar el permiso cuando quiera.",
  "Las estadísticas de la universidad son anónimas: nadie ve sus datos uno por uno.",
];

const mostrarFunciones = () => {
  const lista = document.querySelector("#listaFunciones");
  funciones.forEach(({ titulo, texto }) => {
    const tarjeta = document.createElement("article");
    tarjeta.className = "panel tarjeta";
    tarjeta.innerHTML = `<h3>${titulo}</h3><p>${texto}</p>`;
    lista.append(tarjeta);
  });
};

const mostrarPasos = () => {
  const lista = document.querySelector("#listaPasos");
  pasos.forEach(({ titulo, texto }) => {
    const paso = document.createElement("li");
    paso.innerHTML = `<strong>${titulo}</strong><span>${texto}</span>`;
    lista.append(paso);
  });
};

const mostrarPrivacidad = () => {
  const lista = document.querySelector("#listaPrivacidad");
  privacidad.forEach((texto) => {
    const item = document.createElement("li");
    item.innerText = texto;
    lista.append(item);
  });
};

// ==================== INICIO ====================

mostrarFunciones();
mostrarPasos();
mostrarPrivacidad();
