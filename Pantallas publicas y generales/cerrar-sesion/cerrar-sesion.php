<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="error-caja">
      <p class="fecha">Hasta pronto</p>
      <h1>Su sesión se cerró</h1>
      <p class="resumen">
        Por seguridad, si está en un computador compartido cierre también la ventana del navegador.
      </p>
      <div class="acciones">
        <a href="<?= BASE_URL ?>/auth/index" class="btn btn-primario">Iniciar sesión de nuevo</a>
        <a href="<?= BASE_URL ?>/pagina/inicio" class="btn btn-secundario">Ir al inicio</a>
      </div>
      <p class="privado">
        Si necesita ayuda ahora, el botón <strong>Ayuda en crisis</strong> sigue disponible arriba.
      </p>
    </section>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
