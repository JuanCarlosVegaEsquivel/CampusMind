<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha">Mi cuenta</p>
        <h1>Cambiar contraseña</h1>
        <p class="resumen">Por seguridad, le pediremos su contraseña actual.</p>
    </div>
</section>

<div class="columnas contrasena">
    <!-- SECCIÓN: FORMULARIO -->
    <article class="panel">
        <form id="formContrasena" class="formulario" method="post" novalidate>
            <div class="grupo-formulario">
                <label for="claveActual">Contraseña actual</label>
                <div class="campo-con-boton">
                    <input type="password" id="claveActual" name="actual" class="campo" autocomplete="current-password" />
                    <button type="button" class="btn-texto btn-mostrar" data-campo="claveActual">Mostrar</button>
                </div>
            </div>

            <div class="grupo-formulario">
                <label for="claveNueva">Contraseña nueva</label>
                <div class="campo-con-boton">
                    <input type="password" id="claveNueva" name="nueva" class="campo" autocomplete="new-password" />
                    <button type="button" class="btn-texto btn-mostrar" data-campo="claveNueva">Mostrar</button>
                </div>
            </div>

            <div class="grupo-formulario">
                <label for="claveConfirmar">Repita la contraseña nueva</label>
                <div class="campo-con-boton">
                    <input type="password" id="claveConfirmar" name="confirmar" class="campo" autocomplete="new-password" />
                    <button type="button" class="btn-texto btn-mostrar" data-campo="claveConfirmar">Mostrar</button>
                </div>
            </div>

            <p id="mensajeContrasena" class="mensaje"></p>

            <div class="acciones">
                <button type="submit" class="btn btn-primario" id="btnSave">Guardar contraseña</button>
                <button type="reset" class="btn btn-secundario">Cancelar</button>
            </div>
        </form>
    </article>

    <!-- SECCIÓN: REQUISITOS -->
    <article class="panel">
        <div class="panel-titulo">
            <h2>La contraseña nueva debe tener</h2>
        </div>
        <ul class="requisitos">
            <li data-requisito="largo">Al menos 8 caracteres</li>
            <li data-requisito="mayuscula">Una letra mayúscula</li>
            <li data-requisito="numero">Un número</li>
            <li data-requisito="distinta">Ser distinta de la actual</li>
            <li data-requisito="iguales">Coincidir en los dos campos</li>
        </ul>
        <p class="privado">
            La próxima vez que inicie sesión deberá usar la contraseña nueva.
        </p>
    </article>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/compartido/cambiar-contrasena/js/cambiar-contrasena.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
