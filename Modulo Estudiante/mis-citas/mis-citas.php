<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>Mis citas</h1>
        <p class="resumen" id="resumenCitas"></p>
    </div>
    <div class="acciones">
        <a href="<?= BASE_URL ?>/miscitas/solicitar" class="btn btn-primario">Solicitar cita</a>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: PRÓXIMAS CITAS -->
    <article class="panel">
        <div class="panel-titulo">
            <h2>Próximas citas</h2>
            <span class="nota" id="notaProximas"></span>
        </div>
        <div id="citasLoader" class="d-flex justify-content-center py-4">
            <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
        </div>
        <div class="lista-citas" id="listaProximas"></div>
        <p class="privado">
            Las citas que solicita quedan "esperando confirmación" hasta que el profesional las acepte.
        </p>
    </article>

    <!-- SECCIÓN: HISTORIAL -->
    <article class="panel">
        <div class="panel-titulo">
            <h2>Historial</h2>
            <span class="nota" id="notaHistorial"></span>
        </div>
        <table>
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Profesional</th>
                    <th scope="col">Estado</th>
                </tr>
            </thead>
            <tbody id="historialBody"></tbody>
        </table>
        <p id="historialVacio" class="estado-vacio d-none">Todavía no tiene citas pasadas.</p>
    </article>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/mis-citas/js/mis-citas.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
