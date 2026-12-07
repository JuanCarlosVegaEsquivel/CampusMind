// ==================== PÚBLICA: INICIAR SESIÓN ====================

const formLogin = document.querySelector("#formLogin");
const correo = document.querySelector("#correo");
const clave = document.querySelector("#clave");
const btnEntrar = formLogin.querySelector("button[type=submit]");

[correo, clave].forEach((campo) => {
  campo.addEventListener("input", () => {
    campo.classList.remove("con-error");
    mostrarMensaje("#mensajeLogin", "", "");
  });
});

formLogin.addEventListener("submit", async (event) => {
  event.preventDefault();
  limpiarErrores(formLogin);

  if (!esCorreo(correo.value)) {
    correo.classList.add("con-error");
    mostrarMensaje("#mensajeLogin", "Escriba un correo válido, por ejemplo nombre@ufide.ac.cr.", "error");
    correo.focus();
    return;
  }

  if (clave.value === "") {
    clave.classList.add("con-error");
    mostrarMensaje("#mensajeLogin", "Escriba su contraseña.", "error");
    clave.focus();
    return;
  }

  botonCargando(btnEntrar, true, "Entrando...");

  try {
    const response = await fetch(`${BASE_URL}/auth/apiLogin`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ correo: correo.value.trim(), clave: clave.value }),
    });
    const result = await response.json();

    if (!result.success) {
      botonCargando(btnEntrar, false, "Iniciar sesión");
      mostrarMensaje("#mensajeLogin", `${result.message}.`, "error");
      clave.value = "";
      clave.focus();
      return;
    }

    mostrarMensaje("#mensajeLogin", `${result.message}. Entrando a su espacio...`, "exito");
    setTimeout(() => {
      location.href = result.url;
    }, 700);
  } catch (error) {
    botonCargando(btnEntrar, false, "Iniciar sesión");
    mostrarMensaje("#mensajeLogin", "No se logró conectar con el servidor. Intente de nuevo.", "error");
  }
});
