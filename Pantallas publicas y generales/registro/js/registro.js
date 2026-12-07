// ==================== PÚBLICA: REGISTRO ====================

const formRegistro = document.querySelector("#formRegistro");
const nombre = document.querySelector("#nombre");
const apellidos = document.querySelector("#apellidos");
const correo = document.querySelector("#correo");
const clave = document.querySelector("#clave");
const confirmarClave = document.querySelector("#confirmar");
const acepto = document.querySelector("#acepto");

const revisarRequisitos = () => {
  const cumple = revisarClave(clave.value, confirmarClave.value);

  document.querySelectorAll("[data-requisito]").forEach((item) => {
    item.classList.toggle("cumple", cumple[item.dataset.requisito]);
  });

  return cumple;
};

formRegistro.querySelectorAll(".campo").forEach((campo) => {
  campo.addEventListener("input", () => {
    campo.classList.remove("con-error");
    mostrarMensaje("#mensajeRegistro", "", "");
    revisarRequisitos();
  });
});

acepto.addEventListener("change", () => {
  acepto.closest(".aceptar").classList.remove("con-error");
});

const marcarError = (campo, texto) => {
  campo.classList.add("con-error");
  mostrarMensaje("#mensajeRegistro", texto, "error");
  campo.focus();
};

formRegistro.addEventListener("submit", async (event) => {
  event.preventDefault();
  limpiarErrores(formRegistro);
  const cumple = revisarRequisitos();

  if (nombre.value.trim() === "") {
    marcarError(nombre, "Escriba su nombre.");
    return;
  }

  if (apellidos.value.trim() === "") {
    marcarError(apellidos, "Escriba sus apellidos.");
    return;
  }

  if (!esCorreo(correo.value)) {
    marcarError(correo, "Escriba un correo válido, por ejemplo nombre@ufide.ac.cr.");
    return;
  }

  if (!cumple.largo || !cumple.mayuscula || !cumple.numero) {
    marcarError(clave, "La contraseña no cumple todos los requisitos.");
    return;
  }

  if (!cumple.iguales) {
    marcarError(confirmarClave, "Las contraseñas no coinciden.");
    return;
  }

  if (!acepto.checked) {
    acepto.closest(".aceptar").classList.add("con-error");
    mostrarMensaje("#mensajeRegistro", "Debe aceptar la política de privacidad y los términos.", "error");
    acepto.focus();
    return;
  }

  const btnCrear = formRegistro.querySelector("button[type=submit]");
  botonCargando(btnCrear, true, "Creando cuenta...");

  try {
    const response = await fetch(`${BASE_URL}/auth/apiRegistro`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        nombre: nombre.value.trim(),
        apellidos: apellidos.value.trim(),
        correo: correo.value.trim(),
        clave: clave.value,
        confirmar: confirmarClave.value,
        acepto: acepto.checked,
      }),
    });
    const result = await response.json();
    botonCargando(btnCrear, false, "Crear cuenta");

    if (!result.success) {
      mostrarMensaje("#mensajeRegistro", `${result.message}.`, "error");
      return;
    }

    formRegistro.reset();
    mostrarMensaje("#mensajeRegistro", `${result.message}. Lo llevamos a iniciar sesión...`, "exito");
    setTimeout(() => {
      location.href = `${BASE_URL}/auth/index`;
    }, 1500);
  } catch (error) {
    botonCargando(btnCrear, false, "Crear cuenta");
    mostrarMensaje("#mensajeRegistro", "No se logró conectar con el servidor. Intente de nuevo.", "error");
  }
});

formRegistro.addEventListener("reset", () => {
  limpiarErrores(formRegistro);
  document.querySelectorAll(".btn-mostrar").forEach((boton) => {
    document.querySelector(`#${boton.dataset.campo}`).type = "password";
    boton.innerText = "Mostrar";
  });
  setTimeout(revisarRequisitos);
});
