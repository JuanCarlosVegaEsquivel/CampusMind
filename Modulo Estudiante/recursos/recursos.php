<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha">Autocuidado</p>
        <h1>Recursos de autocuidado</h1>
        <p class="resumen" id="resumenRecursos"></p>
    </div>
</section>

<!-- SECCIÓN: FILTROS Y RECURSOS -->
<article class="panel margen-abajo">
    <div class="encabezado-seccion">
        <div id="filtrosRecursos" class="filtros"></div>
        <input
            type="search"
            id="buscarRecurso"
            class="buscar"
            placeholder="Buscar un recurso"
            aria-label="Buscar recurso"
        />
    </div>
</article>

<div id="recursosLoader" class="d-flex justify-content-center py-4">
    <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
</div>

<div class="tarjetas" id="listaRecursos"></div>
<p id="recursosVacio" class="estado-vacio d-none">Ningún recurso coincide con la búsqueda.</p>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/recursos/js/recursos.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
