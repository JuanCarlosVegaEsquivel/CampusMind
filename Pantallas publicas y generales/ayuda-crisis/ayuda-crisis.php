<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="titulo-pagina">
      <div class="saludo">
        <p class="fecha">Disponible desde cualquier pantalla</p>
        <h1>Ayuda en crisis</h1>
        <p class="resumen">
          No tiene que pasar por esto solo o sola. Si siente que no puede más, hay personas
          que pueden escucharle ahora.
        </p>
      </div>
    </section>

    <!-- SECCIÓN: EMERGENCIA -->
    <article class="panel emergencia margen-abajo">
      <div>
        <h2>Riesgo inmediato</h2>
        <p>Si usted o alguien cerca puede hacerse daño en este momento, llame de inmediato.</p>
      </div>
      <a href="tel:911" class="numero-grande">911</a>
    </article>

    <div class="columnas columnas-crisis">
      <!-- SECCIÓN: LÍNEAS -->
      <article class="panel">
        <div class="panel-titulo">
          <h2>Líneas de apoyo en Costa Rica</h2>
        </div>
        <div id="listaLineas"></div>
      </article>

      <!-- SECCIÓN: QUÉ HACER -->
      <article class="panel">
        <div class="panel-titulo">
          <h2>Mientras tanto</h2>
        </div>
        <ul class="requisitos" id="listaConsejos"></ul>
        <p class="privado">
          Si desea hablar con un profesional de su universidad,
          <a href="<?= BASE_URL ?>/auth/index" class="enlace">inicie sesión</a> y solicite una cita.
        </p>
      </article>
    </div>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
