// ==================== GENERAL: CERRAR SESIÓN ====================

// Al cerrar sesión se borra lo que la aplicación guardó en esta pestaña.
window.addEventListener("load", () => {
  sessionStorage.clear();
});
