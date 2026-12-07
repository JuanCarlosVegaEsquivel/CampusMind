<?php require_once '../app/views/layouts/header.php'; ?>

<!-- SECCIÓN: SALUDO -->
<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>Hola, <?= htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]) ?></h1>
        <p class="resumen" id="resumenPanel"></p>
        <p class="contexto d-none" id="contextoSemana">
            <span class="sello calido">Semana de parciales</span>
            <span>Recuerde dormir bien y tomar pausas entre bloques de estudio.</span>
        </p>
    </div>
    <div class="acciones">
        <a href="<?= BASE_URL ?>/checkin/index" class="btn btn-primario" id="btnCheckin">Hacer el check-in de hoy</a>
        <a href="<?= BASE_URL ?>/miscitas/solicitar" class="btn btn-secundario">Solicitar cita</a>
    </div>
</section>

<div class="datos">
    <div class="dato">
        <span>Check-in de hoy</span><strong id="datoHoy">—</strong>
    </div>
    <div class="dato">
        <span>Días seguidos registrando</span><strong id="datoRacha">—</strong>
    </div>
    <div class="dato">
        <span>Próxima cita</span><strong id="datoCita">—</strong>
    </div>
    <div class="dato">
        <span>Próxima fecha académica</span><strong id="datoEvento">—</strong>
    </div>
</div>

<div class="columnas">
    <div class="pila">
        <!-- SECCIÓN: ÁNIMO DE LA SEMANA -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Su ánimo en los últimos 7 días</h2>
                <a href="<?= BASE_URL ?>/tendencia/index" class="enlace">Ver mis tendencias →</a>
            </div>
            <div id="animoSemana"></div>
            <p class="animo-lectura" id="lecturaAnimo"></p>
        </article>

        <!-- SECCIÓN: PRÓXIMAS FECHAS -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Próximas fechas académicas</h2>
                <a href="<?= BASE_URL ?>/calendario/index" class="enlace">Ir al calendario →</a>
            </div>
            <ul class="eventos" id="listaEventos"></ul>
        </article>
    </div>

    <div class="pila">
        <!-- SECCIÓN: PRÓXIMA CITA -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Su próxima cita</h2>
                <a href="<?= BASE_URL ?>/miscitas/index" class="enlace">Ver mis citas →</a>
            </div>
            <div id="proximaCita"></div>
        </article>

        <!-- SECCIÓN: RECURSOS -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Para cuidarse hoy</h2>
                <a href="<?= BASE_URL ?>/autocuidado/index" class="enlace">Ver todos →</a>
            </div>
            <ul class="lista-recursos" id="listaRecursos"></ul>
        </article>
    </div>
</div>

<div id="panelLoader" class="d-flex justify-content-center py-4">
    <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/panel/js/panel.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
