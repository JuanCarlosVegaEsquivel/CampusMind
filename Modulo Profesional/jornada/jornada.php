<?php require_once '../app/views/layouts/header.php'; ?>

<!-- SECCIÓN: SALUDO Y SEMANA -->
<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1 id="saludo"></h1>
        <p class="resumen">
            Hoy tiene <a href="<?= BASE_URL ?>/agenda/index" id="sesionesHoy"></a>,
            <a href="<?= BASE_URL ?>/agenda/index" class="contador-solicitudes"></a> esperando
            respuesta y
            <a href="<?= BASE_URL ?>/seguimiento/index" id="totalCompartieron"></a> que le
            compartieron registros esta semana.
        </p>
        <p class="contexto d-none" id="contextoSemana">
            <span class="sello" id="selloSemana"></span>
            <span id="textoSemana"></span>
        </p>
    </div>

    <div>
        <p class="semana-titulo">Su semana</p>
        <div class="semana" id="semana"></div>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: LA JORNADA DE HOY -->
    <article class="panel cuaderno">
        <div class="panel-titulo">
            <h2>La jornada de hoy</h2>
            <a href="<?= BASE_URL ?>/agenda/index" class="enlace">Ver agenda completa →</a>
        </div>

        <div id="jornadaHoy">
            <div id="tableLoader" class="d-flex justify-content-center py-4">
        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>
        </div>
    </article>

    <div class="pila">
        <!-- SECCIÓN: SOLICITUDES QUE ESPERAN RESPUESTA -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Esperan respuesta</h2>
                <span class="nota contador-solicitudes"></span>
            </div>
            <div id="listaSolicitudes"></div>
        </article>

        <!-- SECCIÓN: LO QUE LE COMPARTIERON -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Le compartieron</h2>
                <span class="nota">últimos 7 días</span>
            </div>

            <div id="listaCompartieron"></div>

            <p class="privado">
                Solo ve lo que cada estudiante decidió compartir con usted.
            </p>
        </article>
    </div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/agenda/js/solicitudes.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/jornada/js/jornada.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
