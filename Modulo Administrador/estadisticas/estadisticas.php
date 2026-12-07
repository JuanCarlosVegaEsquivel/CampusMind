<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" id="semanaCuatrimestre"></p>
        <h1>Resumen y estadísticas</h1>
        <p class="resumen" id="resumenEstadisticas"></p>
        <p class="contexto">
            <span class="sello neutro">Datos anónimos</span>
            Ninguna estadística muestra a un estudiante en particular.
        </p>
    </div>
</section>

<!-- SECCIÓN: GRÁFICOS SEMANALES -->
<div class="columnas mitades margen-abajo">
    <article class="panel">
        <div class="panel-titulo">
            <h2>Ánimo promedio por semana</h2>
            <span class="nota">escala de 1 a 5</span>
        </div>
        <div id="graficoAnimo" class="grafico"></div>
        <div id="etiquetasAnimo" class="etiquetas"></div>
        <div class="leyenda">
            <span>Semana normal</span>
            <span class="marcada">Semana de parciales</span>
        </div>
    </article>

    <article class="panel">
        <div class="panel-titulo">
            <h2>Citas por semana</h2>
            <span class="nota">atendidas</span>
        </div>
        <div id="graficoCitas" class="grafico"></div>
        <div id="etiquetasCitas" class="etiquetas"></div>
        <div class="leyenda">
            <span>Semana normal</span>
            <span class="marcada">Semana de parciales</span>
        </div>
    </article>
</div>

<!-- SECCIÓN: RANKINGS -->
<div class="columnas mitades">
    <article class="panel">
        <div class="panel-titulo">
            <h2>Recursos más consultados</h2>
            <span class="nota">desde que se publicaron</span>
        </div>
        <ul id="rankingRecursos" class="ranking"></ul>
    </article>

    <article class="panel">
        <div class="panel-titulo">
            <h2>Carga de los profesionales</h2>
            <span class="nota">citas esta semana, según el cupo de cada uno</span>
        </div>
        <ul id="rankingCarga" class="ranking"></ul>
        <p class="privado" id="sugerenciaCarga"></p>
    </article>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Administrador/estadisticas/js/estadisticas.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
