<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>Recursos de autocuidado</h1>
        <p class="resumen" id="resumenRecursos"></p>
    </div>
</section>

<div class="columnas con-formulario">
    <!-- SECCIÓN: LISTADO DE RECURSOS -->
    <article class="panel">
        <div class="encabezado-seccion">
            <div id="filtrosRecursos" class="filtros">
                <button type="button" class="btn-filtro activo" data-filtro="todas">Todos</button>
                <!-- Las categorías se cargarán aquí por JS -->
            </div>
        </div>

        <div id="tableLoader" class="d-flex justify-content-center py-4">
        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>
        <table class="d-none" id="recursosTable">
            <thead>
                <tr>
                    <th scope="col">Recurso</th>
                    <th scope="col">Categoría y formato</th>
                    <th scope="col">Consultas</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="celda-acciones"></th>
                </tr>
            </thead>
            <tbody id="recursosBody">
                <!-- Los datos se cargarán aquí por JS -->
            </tbody>
        </table>
        <p id="recursosVacio" class="estado-vacio d-none">No hay recursos en esta categoría.</p>

        <div class="pie-tabla">
            <span id="recursosConteo"></span>
        </div>
    </article>

    <!-- SECCIÓN: FORMULARIO NUEVO/EDITAR RECURSO -->
    <article class="panel">
        <div class="panel-titulo"><h2 id="formTitle">Nuevo recurso</h2></div>

        <form id="formRecurso" class="formulario" method="post" novalidate>
            <input type="hidden" id="recursoId" name="id">
            <div class="grupo-formulario">
                <label for="recursoTitulo">Título</label>
                <input type="text" id="recursoTitulo" name="titulo" class="campo" placeholder="Ej: Respiración cuadrada">
            </div>

            <div class="grupo-formulario">
                <label for="recursoCategoria">Categoría</label>
                <select id="recursoCategoria" name="categoria_id" class="campo">
                    <option value="">Seleccione una categoría</option>
                    <!-- Las categorías se cargarán aquí por JS -->
                </select>
            </div>

            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="recursoFormato">Formato</label>
                    <select id="recursoFormato" name="formato" class="campo">
                        <option value="articulo">Artículo</option>
                        <option value="audio">Audio</option>
                        <option value="video">Video</option>
                        <option value="ejercicio">Ejercicio guiado</option>
                    </select>
                </div>

                <div class="grupo-formulario">
                    <label for="recursoDuracion">Duración (min)</label>
                    <input type="number" id="recursoDuracion" name="duracion" class="campo" min="1" max="120" placeholder="Ej: 5">
                </div>
            </div>

            <div class="grupo-formulario">
                <label for="recursoDescripcion">Descripción corta</label>
                <textarea id="recursoDescripcion" name="descripcion" class="campo" maxlength="200" placeholder="Para qué sirve, en una frase"></textarea>
                <span class="ayuda">Aparece debajo del título en la biblioteca del estudiante.</span>
            </div>

            <div class="grupo-formulario">
                <label for="recursoContenido">Contenido</label>
                <textarea id="recursoContenido" name="contenido" class="campo" placeholder="Pasos o texto completo del recurso"></textarea>
            </div>

            <div class="grupo-formulario">
                <label for="recursoUrl">Enlace del audio o video (opcional)</label>
                <input type="url" id="recursoUrl" name="url" class="campo" placeholder="https://">
            </div>

            <label class="casilla">
                <input type="checkbox" id="recursoPublicar" name="publicado">
                Publicado
            </label>

            <div class="acciones">
                <button type="submit" class="btn btn-primario" id="btnSave">Guardar recurso</button>
                <button type="reset" class="btn btn-secundario" id="btnLimpiar">Limpiar</button>
            </div>
        </form>
    </article>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Administrador/recursos/js/recursos.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
