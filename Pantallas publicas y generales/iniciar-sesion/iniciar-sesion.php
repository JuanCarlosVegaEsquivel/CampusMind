<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="titulo-pagina">
      <div class="saludo">
        <p class="fecha">Mi cuenta</p>
        <h1>Iniciar sesión</h1>
        <p class="resumen">Entre con su correo institucional para continuar a su espacio.</p>
      </div>
    </section>

    <div class="columnas formulario-lado">
      <!-- SECCIÓN: FORMULARIO -->
      <article class="panel">
        <form id="formLogin" class="formulario" novalidate>
          <div class="grupo-formulario">
            <label for="correo">Correo institucional</label>
            <input type="email" id="correo" name="correo" class="campo" autocomplete="username" placeholder="nombre@ufide.ac.cr" />
          </div>

          <div class="grupo-formulario">
            <label for="clave">Contraseña</label>
            <div class="campo-con-boton">
              <input type="password" id="clave" name="clave" class="campo" autocomplete="current-password" />
              <button type="button" class="btn-texto btn-mostrar" data-campo="clave">Mostrar</button>
            </div>
          </div>

          <p id="mensajeLogin" class="mensaje" role="alert"></p>

          <div class="acciones">
            <button type="submit" class="btn btn-primario">Iniciar sesión</button>
            <a href="<?= BASE_URL ?>/auth/recuperar" class="enlace">¿Olvidó su contraseña?</a>
          </div>
        </form>
      </article>

      <!-- SECCIÓN: AYUDA -->
      <article class="panel">
        <div class="panel-titulo">
          <h2>¿Primera vez aquí?</h2>
        </div>
        <p>Cree una cuenta de estudiante en un par de minutos.</p>
        <p class="acciones-lado"><a href="<?= BASE_URL ?>/auth/registro" class="btn btn-secundario">Crear mi cuenta</a></p>
        <p class="privado">
          Las cuentas de profesionales las crea la administración de la plataforma.
        </p>
      </article>
    </div>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
