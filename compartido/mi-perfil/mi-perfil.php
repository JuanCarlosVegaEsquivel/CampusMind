<?php require_once '../app/views/layouts/header.php'; ?>

<?php $esEstudiante = $_SESSION['user_rol'] == 'estudiante'; ?>

<section class="titulo-pagina">
    <div class="ficha">
        <span class="inicial" id="perfilInicial"></span>
        <div class="saludo">
            <p class="fecha">Mi cuenta</p>
            <h1 id="perfilNombre"></h1>
            <p class="resumen" id="perfilResumen"></p>
        </div>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: DATOS PERSONALES -->
    <article class="panel">
        <div class="panel-titulo">
            <h2>Datos personales</h2>
        </div>

        <form id="formPerfil" class="formulario" method="post" novalidate>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="perfilNombreCampo">Nombre</label>
                    <input type="text" id="perfilNombreCampo" name="nombre" class="campo" maxlength="60" autocomplete="given-name" required>
                </div>
                <div class="grupo-formulario">
                    <label for="perfilApellidos">Apellidos</label>
                    <input type="text" id="perfilApellidos" name="apellidos" class="campo" maxlength="80" autocomplete="family-name" required>
                </div>
            </div>

            <div class="grupo-formulario">
                <label for="perfilCorreo">Correo</label>
                <input type="email" id="perfilCorreo" class="campo" disabled>
                <span class="ayuda">Es su usuario para entrar. Para cambiarlo, comuníquese con la administración.</span>
            </div>

            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="perfilPronombres">Pronombres (opcional)</label>
                    <select id="perfilPronombres" name="pronombres" class="campo">
                        <option value="">Prefiero no indicarlo</option>
                        <option value="él">Él</option>
                        <option value="ella">Ella</option>
                        <option value="elle">Elle</option>
                    </select>
                    <span class="ayuda">Se usan para saludarle al entrar<?= $esEstudiante ? ' y los ve su profesional' : '' ?>.</span>
                </div>
                <?php if ($esEstudiante): ?>
                <div class="grupo-formulario">
                    <label for="perfilCarrera">Carrera</label>
                    <input type="text" id="perfilCarrera" name="carrera" class="campo" maxlength="80" placeholder="Ej: Ingeniería en Sistemas">
                </div>
                <?php endif; ?>
            </div>

            <p id="mensajePerfil" class="mensaje"></p>

            <div class="acciones">
                <button type="submit" class="btn btn-primario" id="btnGuardarPerfil">Guardar cambios</button>
                <a href="<?= BASE_URL ?>/cuenta/index" class="btn btn-secundario">Cambiar contraseña</a>
            </div>
        </form>
    </article>

    <div class="pila">
        <!-- SECCIÓN: CUENTA -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Su cuenta</h2>
            </div>
            <dl class="lista-datos" id="datosCuenta"></dl>
        </article>

        <?php if ($esEstudiante): ?>
        <!-- SECCIÓN: LO QUE COMPARTE -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Lo que comparte con sus profesionales</h2>
            </div>
            <div id="listaPermisos"></div>
            <p class="privado">
                Usted decide qué ve cada profesional. Puede cambiarlo cuando quiera y el cambio se guarda al momento.
            </p>
        </article>
        <?php endif; ?>
    </div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/compartido/mi-perfil/js/mi-perfil.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
