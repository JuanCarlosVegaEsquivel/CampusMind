<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <!-- SECCIÓN: PRESENTACIÓN -->
    <section class="presentacion">
      <div>
        <p class="fecha">Plataforma de bienestar para estudiantes universitarios</p>
        <h1>Cuidar cómo se siente también es parte de estudiar.</h1>
        <p class="resumen">
          CampusMind le ayuda a registrar su estado de ánimo, notar cuándo el
          estrés académico sube y llegar a tiempo a los recursos o al
          profesional que necesita.
        </p>
        <div class="acciones acciones-presentacion">
          <a href="<?= BASE_URL ?>/auth/registro" class="btn btn-primario">Crear mi cuenta</a>
          <a href="<?= BASE_URL ?>/auth/index" class="btn btn-secundario">Iniciar sesión</a>
        </div>
        <p class="privado">
          Solo ve su información quien usted decide.
        </p>
      </div>

      <aside class="panel nota-crisis" aria-label="Ayuda inmediata">
        <div class="panel-titulo">
          <h2>¿Necesita ayuda ahora?</h2>
        </div>
        <p>Si usted o alguien cerca está en riesgo inmediato, llame al <strong>911</strong>.</p>
        <p>Para hablar con una persona profesional en psicología, llame al <strong>1322</strong>.</p>
        <p class="privado"><a href="<?= BASE_URL ?>/pagina/ayuda" class="enlace">Ver todas las líneas de apoyo</a></p>
      </aside>
    </section>

    <!-- SECCIÓN: QUÉ OFRECE -->
    <section class="margen-abajo">
      <div class="panel-titulo">
        <h2>Qué puede hacer en CampusMind</h2>
      </div>
      <div class="rejilla-tarjetas" id="listaFunciones"></div>
    </section>

    <!-- SECCIÓN: CÓMO FUNCIONA Y PRIVACIDAD -->
    <div class="columnas columnas-inicio">
      <article class="panel">
        <div class="panel-titulo">
          <h2>Cómo funciona</h2>
          <span class="nota">tres pasos</span>
        </div>
        <ol class="pasos" id="listaPasos"></ol>
      </article>

      <article class="panel">
        <div class="panel-titulo">
          <h2>Su información es suya</h2>
        </div>
        <ul class="requisitos puntos" id="listaPrivacidad"></ul>
        <p class="privado">
          <a href="<?= BASE_URL ?>/pagina/privacidad" class="enlace">Leer la política de privacidad</a>
        </p>
      </article>
    </div>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
