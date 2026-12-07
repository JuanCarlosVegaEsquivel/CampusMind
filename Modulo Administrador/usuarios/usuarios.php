<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" data-fecha-hoy></p>
        <h1>Personas en la plataforma</h1>
        <p class="resumen" id="resumenUsuarios"></p>
    </div>
    <div class="acciones">
        <button type="button" class="btn btn-primario" id="btnNuevoUsuario">Agregar usuario</button>
    </div>
</section>

<!-- SECCIÓN: ACTIVIDAD DE LA SEMANA -->
<article class="panel margen-abajo">
    <div class="panel-titulo"><h2>Esta semana</h2></div>
    <ul class="actividad" id="listaActividad"></ul>
</article>

<!-- SECCIÓN: LISTADO DE USUARIOS -->
<article class="panel">
    <div class="encabezado-seccion">
        <div id="filtrosUsuarios" class="filtros">
            <button type="button" class="btn-filtro activo" data-filtro="todas">Todas</button>
            <button type="button" class="btn-filtro" data-filtro="estudiante">Estudiantes</button>
            <button type="button" class="btn-filtro" data-filtro="profesional">Profesionales</button>
            <button type="button" class="btn-filtro" data-filtro="administrador">Administradores</button>
        </div>
        <input type="search" id="buscarUsuario" class="buscar" placeholder="Nombre, correo o carné" aria-label="Buscar usuarios">
    </div>

    <div id="tableLoader" class="d-flex justify-content-center py-4">
        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>
    <table class="d-none" id="usersTable">
        <thead>
            <tr>
                <th scope="col">Persona</th>
                <th scope="col">Carné</th>
                <th scope="col">Rol</th>
                <th scope="col">Estado</th>
                <th scope="col">Último ingreso</th>
                <th scope="col" class="celda-acciones"></th>
            </tr>
        </thead>
        <tbody id="usuariosBody">
            <!-- Los datos se cargarán aquí por JS -->
        </tbody>
    </table>
    <p id="usuariosVacio" class="estado-vacio d-none">Ninguna persona coincide con la búsqueda.</p>

    <div class="pie-tabla">
        <span id="usuariosConteo"></span>
    </div>
</article>

<!-- Modal para Nuevo/Editar Usuario -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title fs-5" id="modalTitle">Agregar usuario</h3>
            <button type="button" class="btn-close" id="closeModal" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
        <form id="userForm" class="formulario" method="post">
            <input type="hidden" id="userId" name="id">
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="userNombre">Nombre</label>
                    <input type="text" id="userNombre" name="nombre" class="campo" required>
                </div>
                <div class="grupo-formulario">
                    <label for="userApellidos">Apellidos</label>
                    <input type="text" id="userApellidos" name="apellidos" class="campo" required>
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="userCorreo">Correo</label>
                <input type="email" id="userCorreo" name="correo" class="campo" required placeholder="nombre@ufide.ac.cr">
            </div>
            <div class="grupo-formulario" id="grupoRol">
                <label for="userRol">Rol</label>
                <select id="userRol" name="rol" class="campo">
                    <option value="estudiante">Estudiante</option>
                    <option value="administrador">Administrador</option>
                </select>
                <span class="ayuda">Los profesionales se agregan desde la pantalla Profesionales.</span>
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="userCarne">Carné</label>
                    <input type="text" id="userCarne" class="campo" disabled placeholder="Se asigna solo al guardar">
                    <span class="ayuda">Lo genera el sistema y no se cambia.</span>
                </div>
                <div class="grupo-formulario" id="camposEstudiante">
                    <label for="userCarrera">Carrera</label>
                    <input type="text" id="userCarrera" name="carrera" class="campo">
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="userPassword">Contraseña</label>
                <input type="password" id="userPassword" name="password" class="campo" placeholder="8 caracteres o más, con una mayúscula y un número">
                <span class="ayuda" id="passwordHelp" style="display: none;">Dejar en blanco para mantener la contraseña actual.</span>
            </div>
            <button type="submit" class="btn btn-primario" id="btnSave">Guardar usuario</button>
        </form>
        </div>
    </div>
</div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Administrador/usuarios/js/usuarios.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
