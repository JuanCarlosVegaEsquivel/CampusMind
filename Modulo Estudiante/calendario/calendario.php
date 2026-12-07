<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" id="fechaCuatrimestre"></p>
        <h1>Calendario académico</h1>
        <p class="resumen" id="resumenCalendario"></p>
    </div>
    <div class="acciones">
        <button type="button" class="btn btn-primario" onclick="nuevoEvento()">Agregar fecha</button>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: LISTA DE FECHAS -->
    <article class="panel">
        <div class="encabezado-seccion">
            <div id="filtrosEventos" class="filtros">
                <button type="button" class="btn-filtro activo" data-filtro="proximas">Próximas</button>
                <button type="button" class="btn-filtro" data-filtro="examen">Solo exámenes</button>
                <button type="button" class="btn-filtro" data-filtro="pasadas">Pasadas</button>
            </div>
        </div>

        <div id="tableLoader" class="d-flex justify-content-center py-4">
            <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
        </div>

        <table id="eventosTable" class="d-none">
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Qué</th>
                    <th scope="col">Tipo</th>
                    <th scope="col" class="celda-acciones"></th>
                </tr>
            </thead>
            <tbody id="eventosBody"></tbody>
        </table>
        <p id="eventosVacio" class="estado-vacio d-none">No hay fechas en esta lista.</p>

        <div class="pie-tabla">
            <span id="eventosConteo"></span>
        </div>
    </article>

    <div class="pila">
        <!-- SECCIÓN: MES -->
        <article class="panel">
            <div class="panel-titulo">
                <h2 id="tituloMes"></h2>
                <span class="acciones">
                    <button type="button" class="btn-texto" id="btnMesAnterior" aria-label="Mes anterior">← Anterior</button>
                    <button type="button" class="btn-texto" id="btnMesSiguiente" aria-label="Mes siguiente">Siguiente →</button>
                </span>
            </div>
            <div class="mes" id="mes"></div>
            <div class="leyenda">
                <span class="punto examen">Examen</span>
                <span class="punto entrega">Entrega</span>
                <span class="punto otro">Otro</span>
            </div>
        </article>

        <!-- SECCIÓN: SEMANAS DE PARCIALES -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Semanas de parciales</h2>
                <span class="nota">las define la universidad</span>
            </div>
            <ul class="eventos" id="listaParciales"></ul>
        </article>
    </div>
</div>

<!-- Modal para agregar o editar una fecha -->
<div class="modal fade" id="eventoModal" tabindex="-1" aria-labelledby="tituloEventoModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fs-5" id="tituloEventoModal">Agregar fecha</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="eventoForm" class="formulario" method="post" novalidate>
                    <input type="hidden" id="eventoId" name="id">
                    <div class="grupo-formulario">
                        <label for="eventoTitulo">Título</label>
                        <input type="text" id="eventoTitulo" name="titulo" class="campo" maxlength="100" placeholder="Ej: Parcial de Cálculo I" required>
                    </div>
                    <div class="fila-campos">
                        <div class="grupo-formulario">
                            <label for="eventoTipo">Tipo</label>
                            <select id="eventoTipo" name="tipo" class="campo">
                                <option value="examen">Examen</option>
                                <option value="entrega">Entrega</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="grupo-formulario">
                            <label for="eventoFecha">Fecha</label>
                            <input type="date" id="eventoFecha" name="fecha" class="campo" required>
                        </div>
                    </div>
                    <div class="grupo-formulario">
                        <label for="eventoCurso">Curso <span class="ayuda">(opcional)</span></label>
                        <input type="text" id="eventoCurso" name="curso" class="campo" maxlength="80" placeholder="Ej: Cálculo I">
                    </div>
                    <div class="grupo-formulario">
                        <label for="eventoDescripcion">Detalle <span class="ayuda">(opcional)</span></label>
                        <textarea id="eventoDescripcion" name="descripcion" class="campo" maxlength="300" placeholder="Temas, aula, lo que tiene que llevar..."></textarea>
                    </div>
                    <p id="mensajeEvento" class="mensaje"></p>
                    <button type="submit" class="btn btn-primario" id="btnGuardarEvento">Guardar fecha</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/calendario/js/calendario.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
