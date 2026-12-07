<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="titulo-pagina">
      <div class="saludo">
        <p class="fecha">Mi cuenta</p>
        <h1>Recuperar contraseña</h1>
        <p class="resumen">Escriba su correo y le enviaremos un enlace para elegir una contraseña nueva.</p>
      </div>
    </section>

    <div class="columnas formulario-lado">
      <article class="panel">
        <form id="formRecuperar" class="formulario" novalidate>
          <div class="grupo-formulario">
            <label for="correo">Correo institucional</label>
            <input type="email" id="correo" name="correo" class="campo" autocomplete="email" placeholder="nombre@ufide.ac.cr" />
          </div>

          <p id="mensajeRecuperar" class="mensaje" role="alert"></p>

          <!-- El proyecto no envía correos: aquí se muestra el enlace que llegaría al correo -->
          <p id="enlaceDemo" class="privado d-none">
            Demostración (sin servidor de correo):
            <a href="#" class="enlace">abrir el enlace para elegir una contraseña nueva</a>
          </p>

          <div class="acciones">
            <button type="submit" class="btn btn-primario">Enviar enlace</button>
            <a href="<?= BASE_URL ?>/auth/index" class="enlace">Volver a iniciar sesión</a>
          </div>
        </form>
      </article>

      <article class="panel">
        <div class="panel-titulo">
          <h2>Qué pasa después</h2>
        </div>
        <ul class="requisitos pasos-simples">
          <li>Revise su bandeja de entrada y el correo no deseado.</li>
          <li>El enlace vence en 30 minutos.</li>
          <li>Si no llega, puede pedirlo de nuevo.</li>
        </ul>
      </article>
    </div>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
