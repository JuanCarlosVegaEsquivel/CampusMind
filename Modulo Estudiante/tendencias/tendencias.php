<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" id="fechaCuatrimestre"></p>
        <h1>Mis tendencias</h1>
        <p class="resumen" id="resumenTendencias"></p>
    </div>
    <div id="filtrosTendencia" class="filtros">
        <button type="button" class="btn-filtro activo" data-filtro="animo">Ánimo</button>
        <button type="button" class="btn-filtro" data-filtro="estres">Estrés</button>
    </div>
</section>

<div class="datos">
    <div class="dato">
        <span>Ánimo promedio (14 días)</span><strong id="datoAnimo">—</strong>
    </div>
    <div class="dato">
        <span>Estrés promedio (14 días)</span><strong id="datoEstres">—</strong>
    </div>
    <div class="dato">
        <span>Días registrados</span><strong id="datoDias">—</strong>
    </div>
    <div class="dato">
        <span>Semana más difícil</span><strong id="datoSemana">—</strong>
    </div>
</div>

<div class="pila">
    <!-- SECCIÓN: ÚLTIMAS DOS SEMANAS -->
    <article class="panel">
        <div class="panel-titulo">
            <h2 id="tituloDias">Ánimo de las últimas dos semanas</h2>
            <span class="nota" id="rangoDias"></span>
        </div>
        <div id="graficoDias" class="grafico"></div>
        <div id="etiquetasDias" class="etiquetas"></div>
        <div class="leyenda">
            <span>Registro diario (1 a 5)</span>
            <span class="marcada">Día con examen en su calendario</span>
        </div>
        <p class="animo-lectura mt-3" id="lecturaDias"></p>
    </article>

    <!-- SECCIÓN: POR SEMANA DEL CUATRIMESTRE -->
    <article class="panel">
        <div class="panel-titulo">
            <h2 id="tituloSemanas">Ánimo promedio por semana del cuatrimestre</h2>
            <span class="nota" id="notaSemanas"></span>
        </div>
        <div id="graficoSemanas" class="grafico"></div>
        <div id="etiquetasSemanas" class="etiquetas"></div>
        <div class="leyenda">
            <span>Promedio de la semana</span>
            <span class="marcada">Semana de parciales</span>
        </div>
        <p class="privado">
            Estos gráficos son solo para usted. Le ayudan a ver si las semanas de evaluación le afectan y a
            buscar apoyo a tiempo.
        </p>
    </article>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/tendencias/js/tendencias.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
