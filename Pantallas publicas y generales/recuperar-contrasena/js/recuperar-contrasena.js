// ==================== PÚBLICA: RECUPERAR CONTRASEÑA ====================

const formRecuperar = document.querySelector("#formRecuperar");
const correo = document.querySelector("#correo");
const enlaceDemo = document.querySelector("#enlaceDemo");
const btnEnviar = formRecuperar.querySelector("button[type=submit]");

correo.addEventListener("input", () => {
  correo.classList.remove("con-error");
  mostrarMensaje("#mensajeRecuperar", "", "");
});

formRecuperar.addEventListener("submit", async (event) => {
  event.preventDefault();
  limpiarErrores(formRecuperar);
  enlaceDemo.classList.add("d-none");

  if (!esCorreo(correo.value)) {
    correo.classList.add("con-error");
    mostrarMensaje("#mensajeRecuperar", "Escriba un correo válido, por ejemplo nombre@ufide.ac.cr.", "error");
    correo.focus();
    return;
  }

  botonCargando(btnEnviar, true, "Enviando...");

  try {
    const response = await fetch(`${BASE_URL}/auth/apiRecuperar`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ correo: correo.value.trim() }),
    });
    const result = await response.json();
    botonCargando(btnEnviar, false, "Enviar enlace");

    if (!result.success) {
      mostrarMensaje("#mensajeRecuperar", `${result.message}.`, "error");
      return;
    }

    mostrarMensaje("#mensajeRecuperar", result.message, "exito");
    formRecuperar.reset();

    // Sin servidor de correo, el enlace se muestra aquí para la demostración
    if (result.enlace) {
      enlaceDemo.querySelector("a").href = result.enlace;
      enlaceDemo.classList.remove("d-none");
    }
  } catch (error) {
    botonCargando(btnEnviar, false, "Enviar enlace");
    mostrarMensaje("#mensajeRecuperar", "No se logró conectar con el servidor. Intente de nuevo.", "error");
  }
});
