<?php require_once '../app/views/layouts/header.php'; ?>

<?php $reprogramar = !empty($data['cita']); ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha">Mis citas</p>
        <h1><?= $reprogramar ? 'Reprogramar cita' : 'Solicitar cita' ?></h1>
        <p class="resumen">
            <?= $reprogramar
                ? 'Elija el nuevo día y la hora. El profesional recibirá su pedido y le confirmará el cambio.'
                : 'Elija con quién quiere hablar, el día y la hora. El profesional le confirmará la cita.' ?>
        </p>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: FORMULARIO -->
    <article class="panel">
        <form id="formSolicitud" class="formulario" method="post" novalidate>

            <?php if (!$reprogramar): ?>
            <fieldset class="grupo-formulario">
                <legend class="etiqueta">1. Profesional</legend>
                <div class="opciones-profesional" id="listaProfesionales">
                    <div class="d-flex justify-content-center py-3">
                        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
                    </div>
                </div>
            </fieldset>
            <?php endif; ?>

            <div class="grupo-formulario">
                <label for="solicitudFecha"><?= $reprogramar ? '1' : '2' ?>. Día</label>
                <input type="date" id="solicitudFecha" name="fecha" class="campo campo-fecha" required>
                <span class="ayuda">Las citas son de lunes a viernes.</span>
            </div>

            <fieldset class="grupo-formulario">
                <legend class="etiqueta"><?= $reprogramar ? '2' : '3' ?>. Hora</legend>
                <div class="horas" id="listaHoras">
                    <p class="td-gris">Elija <?= $reprogramar ? 'un día' : 'el profesional y el día' ?> para ver las horas libres.</p>
                </div>
            </fieldset>

            <?php if (!$reprogramar): ?>
            <div class="grupo-formulario">
                <label for="solicitudModalidad">4. Modalidad</label>
                <select id="solicitudModalidad" name="modalidad" class="campo campo-fecha">
                    <option value="presencial">Presencial</option>
                    <option value="virtual">Virtual</option>
                </select>
            </div>

            <div class="grupo-formulario">
                <label for="solicitudMotivo">5. ¿De qué le gustaría hablar?</label>
                <textarea id="solicitudMotivo" name="motivo" class="campo" maxlength="300" placeholder="Ej: Tengo parciales esta semana y no estoy durmiendo bien"></textarea>
                <span class="ayuda">Solo lo lee el profesional. Hasta 300 caracteres.</span>
            </div>
            <?php endif; ?>

            <p id="mensajeSolicitud" class="mensaje"></p>

            <div class="acciones">
                <button type="submit" class="btn btn-primario" id="btnEnviarSolicitud">
                    <?= $reprogramar ? 'Pedir el cambio' : 'Enviar solicitud' ?>
                </button>
                <a href="<?= BASE_URL ?>/miscitas/index" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </article>

    <!-- SECCIÓN: RESUMEN -->
    <div class="pila">
        <?php if ($reprogramar): ?>
        <article class="panel">
            <div class="panel-titulo">
                <h2>Su cita actual</h2>
            </div>
            <div class="tarjeta-cita <?= htmlspecialchars($data['cita']['estado']) ?>" id="citaActual"></div>
        </article>
        <?php endif; ?>

        <article class="panel">
            <div class="panel-titulo">
                <h2>Lo que va a pedir</h2>
            </div>
            <dl class="resumen-solicitud">
                <dt>Profesional</dt><dd id="resumenProfesional">—</dd>
                <dt>Día</dt><dd id="resumenFecha">—</dd>
                <dt>Hora</dt><dd id="resumenHora">—</dd>
            </dl>
            <p class="privado">
                Si es una emergencia, no espere la cita: use el botón "Ayuda en crisis" de arriba o llame al 911.
            </p>
        </article>
    </div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
    // Cita que se va a reprogramar (null si es una solicitud nueva)
    const CITA = <?= json_encode($reprogramar ? [
        'id' => (int) $data['cita']['id'],
        'profesional_id' => (int) $data['cita']['profesional_id'],
        'fecha_hora' => $data['cita']['fecha_hora'],
        'estado' => $data['cita']['estado'],
        'modalidad' => $data['cita']['modalidad']
    ] : null, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/solicitar-cita/js/solicitar-cita.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
