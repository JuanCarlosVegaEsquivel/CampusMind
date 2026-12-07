<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <?php if ($data['denegado']): ?>
    <section class="error-caja">
      <p class="error-codigo denegado">403</p>
      <h1>Acceso denegado</h1>
      <p class="resumen">
        Su cuenta no tiene permiso para ver esta pantalla. Si cree que es un error, inicie sesión con la cuenta correcta.
      </p>
    <?php else: ?>
    <section class="error-caja">
      <p class="error-codigo">404</p>
      <h1>Esta página no existe</h1>
      <p class="resumen">
        Puede que el enlace esté mal escrito o que la página ya no esté disponible.
      </p>
    <?php endif; ?>
      <div class="acciones">
        <a href="<?= BASE_URL ?>/pagina/inicio" class="btn btn-primario">Ir al inicio</a>
        <a href="<?= BASE_URL ?>/auth/index" class="btn btn-secundario">Iniciar sesión</a>
      </div>
    </section>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
