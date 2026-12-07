<?php require_once '../app/views/layouts/header.php'; ?>

<?php
// Opciones de 1 a 5 para el ánimo y el estrés
$opcionesAnimo = [1 => 'Muy bajo', 2 => 'Bajo', 3 => 'Regular', 4 => 'Bien', 5 => 'Muy bien'];
$opcionesEstres = [1 => 'Muy bajo', 2 => 'Bajo', 3 => 'Medio', 4 => 'Alto', 5 => 'Muy alto'];
?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>¿Cómo se siente hoy?</h1>
        <p class="resumen" id="resumenCheckin">Registrar su día le toma menos de un minuto y le ayuda a notar cómo cambia su ánimo.</p>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: FORMULARIO DEL CHECK-IN -->
    <article class="panel">
        <div class="panel-titulo">
            <h2 id="tituloFormulario">Registro de hoy</h2>
            <span class="nota" id="notaGuardado"></span>
        </div>

        <form id="formCheckin" class="formulario" method="post" novalidate>
            <fieldset class="grupo-formulario">
                <legend class="etiqueta">Su ánimo</legend>
                <div class="escala">
                    <?php foreach ($opcionesAnimo as $valor => $texto): ?>
                    <input type="radio" class="btn-check" name="animo" id="animo<?= $valor ?>" value="<?= $valor ?>" autocomplete="off">
                    <label class="btn btn-secundario" for="animo<?= $valor ?>">
                        <span class="cuadro a<?= $valor ?>"></span><?= $texto ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset class="grupo-formulario">
                <legend class="etiqueta">Su nivel de estrés</legend>
                <div class="escala">
                    <?php foreach ($opcionesEstres as $valor => $texto): ?>
                    <input type="radio" class="btn-check" name="estres" id="estres<?= $valor ?>" value="<?= $valor ?>" autocomplete="off">
                    <label class="btn btn-secundario" for="estres<?= $valor ?>">
                        <span class="cuadro e<?= $valor ?>"></span><?= $texto ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div class="grupo-formulario">
                <label for="checkinNota">¿Algo que quiera anotar? <span class="ayuda">(opcional)</span></label>
                <textarea id="checkinNota" name="nota" class="campo" maxlength="500" placeholder="Ej: Dormí poco por estudiar para el parcial"></textarea>
                <span class="ayuda"><span id="contadorNota">0</span> de 500 caracteres</span>
            </div>

            <p id="mensajeCheckin" class="mensaje"></p>

            <div class="acciones">
                <button type="submit" class="btn btn-primario" id="btnGuardarCheckin">Guardar registro</button>
            </div>
        </form>

        <p class="privado">
            Sus registros son privados. Un profesional solo los ve si usted decide compartírselos desde Mi perfil.
        </p>
    </article>

    <!-- SECCIÓN: ÚLTIMOS REGISTROS -->
    <article class="panel">
        <div class="panel-titulo">
            <h2>Sus últimos registros</h2>
            <span class="nota" id="notaRacha"></span>
        </div>

        <div id="historialLoader" class="d-flex justify-content-center py-4">
            <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
        </div>
        <ul class="historial" id="listaHistorial"></ul>

        <a href="<?= BASE_URL ?>/tendencia/index" class="enlace">Ver mis tendencias →</a>
    </article>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/checkin/js/checkin.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
