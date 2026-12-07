<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" id="semanaCuatrimestre"></p>
        <h1>Agenda de citas</h1>
        <p class="resumen">
            <span id="textoCitas">Esta semana tiene</span> <strong id="citasSemana"></strong> y
            <strong class="contador-solicitudes"></strong> por
            responder.
        </p>
    </div>
    <div class="acciones">
        <button type="button" class="btn btn-secundario" id="btnBloquear">
            Bloquear un horario
        </button>
        <button type="button" class="btn btn-primario" onclick="abrirAgendarCita()">
            Agendar cita
        </button>
    </div>
</section>

<div class="columnas angosta">
    <!-- SECCIÓN: CALENDARIO DE LA SEMANA -->
    <article class="panel">
        <div class="agenda-controles">
            <h2 id="tituloSemana"></h2>
            <button type="button" class="btn btn-secundario" onclick="cambiarSemana(-1)">
                ← Semana anterior
            </button>
            <button type="button" class="btn btn-secundario" onclick="cambiarSemana(1)">
                Semana siguiente →
            </button>
        </div>

        <div id="agendaSemana" class="agenda"></div>

        <div class="leyenda-estados">
            <span><i class="confirmada"></i>Confirmada</span>
            <span><i class="en-curso"></i>En curso</span>
            <span><i class="atendida"></i>Atendida</span>
            <span><i class="pendiente"></i>Solicitud por responder</span>
            <span><i class="reprogramar"></i>Pide reprogramar</span>
            <span><i class="bloqueado"></i>Bloqueado</span>
        </div>
    </article>

    <div class="pila">
        <!-- SECCIÓN: SOLICITUDES POR RESPONDER -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Por responder</h2>
                <span class="nota contador-solicitudes"></span>
            </div>
            <div id="listaSolicitudes"></div>
        </article>

        <!-- SECCIÓN: HORARIO DE ATENCIÓN -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Su horario</h2>
                <button type="button" class="btn-texto" id="btnCambiarHorario">Cambiar</button>
            </div>
            <ul class="horario">
                <li>Lunes a viernes <span id="horarioAtencion"></span></li>
                <li>Almuerzo <span id="horarioAlmuerzo"></span></li>
                <li>Duración de cada cita <span id="horarioDuracion"></span></li>
                <li>Modalidad <span id="horarioModalidad"></span></li>
            </ul>
        </article>
    </div>
</div>

<!-- Modal para bloquear un horario -->
<div class="modal fade" id="bloqueoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title fs-5">Bloquear un horario</h3>
            <button type="button" class="btn-close" id="closeBloqueoModal" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
        <form id="bloqueoForm" class="formulario" method="post">
            <div class="grupo-formulario">
                <label for="bloqueoFecha">Fecha</label>
                <input type="date" id="bloqueoFecha" name="fecha" class="campo" required>
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="bloqueoInicio">Desde</label>
                    <input type="time" id="bloqueoInicio" name="hora_inicio" class="campo" step="900" required>
                </div>
                <div class="grupo-formulario">
                    <label for="bloqueoFin">Hasta</label>
                    <input type="time" id="bloqueoFin" name="hora_fin" class="campo" step="900" required>
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="bloqueoMotivo">Motivo</label>
                <input type="text" id="bloqueoMotivo" name="motivo" class="campo" maxlength="100" placeholder="Ej: Reunión de equipo">
                <span class="ayuda">Los estudiantes no podrán pedir cita en ese espacio.</span>
            </div>
            <button type="submit" class="btn btn-primario" id="btnGuardarBloqueo">Bloquear horario</button>
        </form>
        </div>
    </div>
</div>
</div>

<!-- Modal para cambiar el horario de atención -->
<div class="modal fade" id="horarioModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title fs-5">Cambiar horario</h3>
            <button type="button" class="btn-close" id="closeHorarioModal" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
        <form id="horarioForm" class="formulario" method="post">
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="horaInicio">Entrada</label>
                    <input type="time" id="horaInicio" name="hora_inicio" class="campo" step="900" required>
                </div>
                <div class="grupo-formulario">
                    <label for="horaFin">Salida</label>
                    <input type="time" id="horaFin" name="hora_fin" class="campo" step="900" required>
                </div>
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="almuerzoInicio">Almuerzo desde</label>
                    <input type="time" id="almuerzoInicio" name="almuerzo_inicio" class="campo" step="900" required>
                </div>
                <div class="grupo-formulario">
                    <label for="almuerzoFin">Almuerzo hasta</label>
                    <input type="time" id="almuerzoFin" name="almuerzo_fin" class="campo" step="900" required>
                </div>
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="duracionCita">Duración de cada cita</label>
                    <input type="number" id="duracionCita" name="duracion_cita" class="campo" min="15" max="120" step="15" required>
                </div>
                <div class="grupo-formulario">
                    <label for="horarioModalidadCampo">Modalidad</label>
                    <select id="horarioModalidadCampo" name="modalidad" class="campo">
                        <option value="ambas">Presencial y virtual</option>
                        <option value="presencial">Presencial</option>
                        <option value="virtual">Virtual</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primario" id="btnGuardarHorario">Guardar horario</button>
        </form>
        </div>
    </div>
</div>
</div>

<!-- Modal de una cita de la agenda: ver al estudiante, cambiarle la hora o cancelarla -->
<div class="modal fade" id="gestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title fs-5" id="gestionTitulo">Cita</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
            <p class="mb-1" id="gestionCuando"></p>
            <p class="td-sub mb-2" id="gestionDetalle"></p>
            <a href="#" class="enlace" id="gestionVerEstudiante">Ver al estudiante</a>
            <p class="td-gris mt-3 mb-0 d-none" id="gestionAviso"></p>

            <form id="moverForm" class="formulario mt-3 d-none" method="post">
                <h4 class="fs-6 mb-2">Cambiar la hora</h4>
                <div class="fila-campos">
                    <div class="grupo-formulario">
                        <label for="moverFecha">Fecha</label>
                        <input type="date" id="moverFecha" name="fecha" class="campo" required>
                    </div>
                    <div class="grupo-formulario">
                        <label for="moverHora">Hora</label>
                        <input type="time" id="moverHora" name="hora" class="campo" step="900" required>
                    </div>
                </div>
                <span class="ayuda" id="moverAyuda">La cita queda confirmada a la nueva hora y el estudiante la ve en Mis citas.</span>
                <div class="acciones">
                    <button type="submit" class="btn btn-primario" id="btnMoverCita">Guardar nueva hora</button>
                    <button type="button" class="btn btn-outline-danger" id="btnCancelarCita">Cancelar la cita</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<?php require_once '../Modulo Profesional/agenda/modal-cita.php'; ?>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/agenda/js/solicitudes.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/agenda/js/agendar-cita.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/agenda/js/agenda.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
