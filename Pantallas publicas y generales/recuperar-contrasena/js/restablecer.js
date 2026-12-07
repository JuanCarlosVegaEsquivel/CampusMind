// ==================== PÚBLICA: ELEGIR CONTRASEÑA NUEVA ====================

const formRestablecer = document.querySelector("#formRestablecer");

// Si el enlace venció la pantalla no trae formulario
if (formRestablecer) {
  const clave = document.querySelector("#clave");
  const confirmar = document.querySelector("#confirmar");
  const btnGuardar = formRestablecer.querySelector("button[type=submit]");

  const revisarRequisitos = () => {
    const cumple = revisarClave(clave.value, confirmar.value);
    document.querySelectorAll("[data-requisito]").forEach((item) => {
      item.classList.toggle("cumple", cumple[item.dataset.requisito]);
    });
    return cumple;
  };

  [clave, confirmar].forEach((campo) => {
    campo.addEventListener("input", () => {
      campo.classList.remove("con-error");
      mostrarMensaje("#mensajeRestablecer", "", "");
      revisarRequisitos();
    });
  });

  formRestablecer.addEventListener("submit", async (event) => {
    event.preventDefault();
    limpiarErrores(formRestablecer);
    const cumple = revisarRequisitos();

    if (!cumple.largo || !cumple.mayuscula || !cumple.numero) {
      clave.classList.add("con-error");
      mostrarMensaje("#mensajeRestablecer", "La contraseña no cumple todos los requisitos.", "error");
      clave.focus();
      return;
    }

    if (!cumple.iguales) {
      confirmar.classList.add("con-error");
      mostrarMensaje("#mensajeRestablecer", "Las contraseñas no coinciden.", "error");
      confirmar.focus();
      return;
    }

    botonCargando(btnGuardar, true, "Guardando...");

    try {
      const response = await fetch(`${BASE_URL}/auth/apiRestablecer`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          token: document.querySelector("#token").value,
          nueva: clave.value,
          confirmar: confirmar.value,
        }),
      });
      const result = await response.json();

      if (!result.success) {
        botonCargando(btnGuardar, false, "Guardar contraseña");
        mostrarMensaje("#mensajeRestablecer", `${result.message}.`, "error");
        return;
      }

      mostrarMensaje("#mensajeRestablecer", `${result.message}.`, "exito");
      setTimeout(() => {
        location.href = `${BASE_URL}/auth/index`;
      }, 1500);
    } catch (error) {
      botonCargando(btnGuardar, false, "Guardar contraseña");
      mostrarMensaje("#mensajeRestablecer", "No se logró conectar con el servidor. Intente de nuevo.", "error");
    }
  });
}
