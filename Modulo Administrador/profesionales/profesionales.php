<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>Profesionales</h1>
        <p class="resumen" id="resumenProfesionales"></p>
    </div>
    <div class="acciones">
        <button type="button" class="btn btn-primario" id="btnNuevoProfesional">Agregar profesional</button>
    </div>
</section>

<!-- SECCIÓN: LISTADO DE PROFESIONALES -->
<article class="panel">
    <div class="encabezado-seccion">
        <div id="filtrosProfesionales" class="filtros">
            <button type="button" class="btn-filtro activo" data-filtro="todas">Todos</button>
            <button type="button" class="btn-filtro" data-filtro="psicologia">Psicología</button>
            <button type="button" class="btn-filtro" data-filtro="orientacion">Orientación</button>
        </div>
        <input type="search" id="buscarProfesional" class="buscar" placeholder="Nombre o colegiado" aria-label="Buscar profesional">
    </div>

    <div id="tableLoader" class="d-flex justify-content-center py-4">
        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>
    <table class="d-none" id="profesionalesTable">
        <thead>
            <tr>
                <th scope="col">Profesional</th>
                <th scope="col">Especialidad</th>
                <th scope="col">Colegiado</th>
                <th scope="col">Estudiantes</th>
                <th scope="col">Citas esta semana</th>
                <th scope="col">Estado</th>
                <th scope="col" class="celda-acciones"></th>
            </tr>
        </thead>
        <tbody id="profesionalesBody">
            <!-- Los datos se cargarán aquí por JS -->
        </tbody>
    </table>
    <p id="profesionalesVacio" class="estado-vacio d-none">Ningún profesional coincide con la búsqueda.</p>

    <div class="pie-tabla">
        <span id="profesionalesConteo"></span>
    </div>
</article>

<!-- Modal para Nuevo/Editar Profesional -->
<div class="modal fade" id="profesionalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title fs-5" id="modalTitle">Agregar profesional</h3>
            <button type="button" class="btn-close" id="closeModal" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
        <form id="profesionalForm" class="formulario" method="post">
            <input type="hidden" id="profesionalId" name="id">
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="profNombre">Nombre</label>
                    <input type="text" id="profNombre" name="nombre" class="campo" required>
                </div>
                <div class="grupo-formulario">
                    <label for="profApellidos">Apellidos</label>
                    <input type="text" id="profApellidos" name="apellidos" class="campo" required>
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="profCorreo">Correo</label>
                <input type="email" id="profCorreo" name="correo" class="campo" required placeholder="nombre@campusmind.cr">
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="profArea">Área</label>
                    <select id="profArea" name="area" class="campo">
                        <option value="psicologia">Psicología</option>
                        <option value="orientacion">Orientación</option>
                    </select>
                </div>
                <div class="grupo-formulario">
                    <label for="profColegiado">Colegiado</label>
                    <input type="text" id="profColegiado" name="colegiado" class="campo" required>
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="profEspecialidad">Especialidad</label>
                <input type="text" id="profEspecialidad" name="especialidad" class="campo" required placeholder="Ej: Psicología clínica">
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="profModalidad">Modalidad</label>
                    <select id="profModalidad" name="modalidad" class="campo">
                        <option value="ambas">Presencial y virtual</option>
                        <option value="presencial">Presencial</option>
                        <option value="virtual">Virtual</option>
                    </select>
                </div>
                <div class="grupo-formulario">
                    <label for="profCupo">Citas por semana</label>
                    <input type="number" id="profCupo" name="cupo_semanal" class="campo" min="1" max="60" value="30">
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="profPassword">Contraseña</label>
                <input type="password" id="profPassword" name="password" class="campo" placeholder="8 caracteres o más, con una mayúscula y un número">
                <span class="ayuda" id="passwordHelp" style="display: none;">Dejar en blanco para mantener la contraseña actual.</span>
            </div>
            <button type="submit" class="btn btn-primario" id="btnSave">Guardar profesional</button>
        </form>
        </div>
    </div>
</div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Administrador/profesionales/js/profesionales.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
