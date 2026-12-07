<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="titulo-pagina">
      <div class="saludo">
        <p class="fecha">Cuenta de estudiante</p>
        <h1>Crear mi cuenta</h1>
        <p class="resumen">
          Complete sus datos con su correo institucional.
        </p>
      </div>
    </section>

    <div class="columnas formulario-registro">
      <!-- SECCIÓN: FORMULARIO -->
      <article class="panel">
        <form id="formRegistro" class="formulario" novalidate>
          <div class="fila-campos">
            <div class="grupo-formulario">
              <label for="nombre">Nombre</label>
              <input type="text" id="nombre" name="nombre" class="campo" maxlength="60" autocomplete="given-name" />
            </div>
            <div class="grupo-formulario">
              <label for="apellidos">Apellidos</label>
              <input type="text" id="apellidos" name="apellidos" class="campo" maxlength="80" autocomplete="family-name" />
            </div>
          </div>

          <div class="grupo-formulario">
            <label for="correo">Correo institucional</label>
            <input type="email" id="correo" name="correo" class="campo" autocomplete="email" placeholder="nombre@ufide.ac.cr" />
          </div>

          <div class="grupo-formulario">
            <label for="clave">Contraseña</label>
            <div class="campo-con-boton">
              <input type="password" id="clave" name="clave" class="campo" autocomplete="new-password" />
              <button type="button" class="btn-texto btn-mostrar" data-campo="clave">Mostrar</button>
            </div>
          </div>

          <div class="grupo-formulario">
            <label for="confirmar">Repita la contraseña</label>
            <div class="campo-con-boton">
              <input type="password" id="confirmar" name="confirmar" class="campo" autocomplete="new-password" />
              <button type="button" class="btn-texto btn-mostrar" data-campo="confirmar">Mostrar</button>
            </div>
          </div>

          <label class="aceptar" for="acepto">
            <input type="checkbox" id="acepto" name="acepto" />
            <span>
              He leído y acepto la
              <a href="<?= BASE_URL ?>/pagina/privacidad" target="_blank" rel="noopener">política de privacidad y los términos de uso</a>.
            </span>
          </label>

          <p id="mensajeRegistro" class="mensaje" role="alert"></p>

          <div class="acciones">
            <button type="submit" class="btn btn-primario">Crear cuenta</button>
            <a href="<?= BASE_URL ?>/auth/index" class="enlace">Ya tengo cuenta</a>
          </div>
        </form>
      </article>

      <!-- SECCIÓN: REQUISITOS -->
      <article class="panel">
        <div class="panel-titulo">
          <h2>La contraseña debe tener</h2>
        </div>
        <ul class="requisitos">
          <li data-requisito="largo">Al menos 8 caracteres</li>
          <li data-requisito="mayuscula">Una letra mayúscula</li>
          <li data-requisito="numero">Un número</li>
          <li data-requisito="iguales">Coincidir en los dos campos</li>
        </ul>
        <p class="privado">
          Su contraseña se guardará cifrada. Nadie, ni la administración, puede verla.
        </p>
      </article>
    </div>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
