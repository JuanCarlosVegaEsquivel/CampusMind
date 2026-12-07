<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="titulo-pagina">
      <div class="saludo">
        <p class="fecha">Última actualización: 9 de noviembre de 2026</p>
        <h1>Privacidad y términos de uso</h1>
        <p class="resumen">
          CampusMind maneja información sensible. Aquí explicamos qué guardamos, para qué
          y quién puede verlo.
        </p>
      </div>
    </section>

    <div class="columnas columnas-legal">
      <!-- SECCIÓN: ÍNDICE -->
      <nav class="panel indice" aria-label="Contenido de esta página">
        <div class="panel-titulo">
          <h2>Contenido</h2>
        </div>
        <ol id="listaIndice"></ol>
      </nav>

      <!-- SECCIÓN: TEXTO -->
      <article class="panel texto-legal" id="textoLegal"></article>
    </div>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
