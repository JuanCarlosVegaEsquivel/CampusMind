<?php require_once '../app/views/layouts/header-publico.php'; ?>

    <section class="titulo-pagina">
      <div class="saludo">
        <p class="fecha">Mi cuenta</p>
        <h1>Elegir contraseña nueva</h1>
        <?php if ($data['valido']): ?>
        <p class="resumen">Hola, <?= htmlspecialchars($data['nombre']) ?>. Escriba la contraseña que va a usar de ahora en adelante.</p>
        <?php else: ?>
        <p class="resumen">Este enlace venció o ya se usó.</p>
        <?php endif; ?>
      </div>
    </section>

    <?php if ($data['valido']): ?>
    <div class="columnas formulario-lado">
      <!-- SECCIÓN: FORMULARIO -->
      <article class="panel">
        <form id="formRestablecer" class="formulario" method="post" novalidate>
          <input type="hidden" id="token" value="<?= htmlspecialchars($data['token']) ?>" />

          <div class="grupo-formulario">
            <label for="clave">Contraseña nueva</label>
            <div class="campo-con-boton">
              <input type="password" id="clave" name="clave" class="campo" autocomplete="new-password" />
              <button type="button" class="btn-texto btn-mostrar" data-campo="clave">Mostrar</button>
            </div>
          </div>

          <div class="grupo-formulario">
            <label for="confirmar">Repita la contraseña nueva</label>
            <div class="campo-con-boton">
              <input type="password" id="confirmar" name="confirmar" class="campo" autocomplete="new-password" />
              <button type="button" class="btn-texto btn-mostrar" data-campo="confirmar">Mostrar</button>
            </div>
          </div>

          <p id="mensajeRestablecer" class="mensaje" role="alert"></p>

          <div class="acciones">
            <button type="submit" class="btn btn-primario">Guardar contraseña</button>
            <a href="<?= BASE_URL ?>/auth/index" class="enlace">Volver a iniciar sesión</a>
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
      </article>
    </div>
    <?php else: ?>
    <article class="panel">
      <p>Por seguridad, cada enlace sirve una sola vez y vence en 30 minutos.</p>
      <div class="acciones">
        <a href="<?= BASE_URL ?>/auth/recuperar" class="btn btn-primario">Pedir un enlace nuevo</a>
        <a href="<?= BASE_URL ?>/auth/index" class="btn btn-secundario">Volver a iniciar sesión</a>
      </div>
    </article>
    <?php endif; ?>

<?php require_once '../app/views/layouts/footer-publico.php'; ?>
