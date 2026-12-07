<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>Estudiantes en seguimiento</h1>
        <p class="resumen" id="resumenSeguimiento"></p>
    </div>
</section>

<!-- SECCIÓN: LISTADO DE ESTUDIANTES -->
<article class="panel">
    <div class="encabezado-seccion">
        <div id="filtrosEstudiantes" class="filtros">
            <button type="button" class="btn-filtro activo" data-filtro="todas">
                Todos
            </button>
            <button type="button" class="btn-filtro" data-filtro="atencion">
                Necesitan atención
            </button>
            <button type="button" class="btn-filtro" data-filtro="sin-cita">
                Sin próxima cita
            </button>
        </div>
        <input
            type="search"
            id="buscarEstudiante"
            class="buscar"
            placeholder="Nombre del estudiante"
            aria-label="Buscar estudiante"
        />
    </div>

    <div id="tableLoader" class="d-flex justify-content-center py-4">
        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>

    <table id="estudiantesTable" class="d-none">
        <thead>
            <tr>
                <th scope="col">Estudiante</th>
                <th scope="col">Sesiones</th>
                <th scope="col">Próxima cita</th>
                <th scope="col">Ánimo (7 días)</th>
                <th scope="col">Le comparte</th>
                <th scope="col">Estado</th>
                <th scope="col" class="celda-acciones"></th>
            </tr>
        </thead>
        <tbody id="estudiantesBody"></tbody>
    </table>
    <p id="estudiantesVacio" class="estado-vacio d-none">
        Ningún estudiante coincide con la búsqueda.
    </p>

    <div class="pie-tabla">
        <span id="estudiantesConteo"></span>
    </div>
    <p class="privado">
        Solo aparecen los datos que cada estudiante decidió compartir. Puede
        retirar el permiso en cualquier momento.
    </p>
</article>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/seguimiento/js/seguimiento.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
