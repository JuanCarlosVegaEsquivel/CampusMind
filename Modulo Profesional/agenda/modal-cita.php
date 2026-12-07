<!-- Modal para agendar una cita (se usa en Agenda de citas y en el detalle del estudiante) -->
<div class="modal fade" id="citaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title fs-5">Agendar cita</h3>
            <button type="button" class="btn-close" id="closeCitaModal" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
        <form id="citaForm" class="formulario" method="post">
            <div class="grupo-formulario" id="grupoCitaEstudiante">
                <label for="citaEstudiante">Estudiante</label>
                <select id="citaEstudiante" name="seguimiento_id" class="campo" required></select>
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="citaFecha">Fecha</label>
                    <input type="date" id="citaFecha" name="fecha" class="campo" required>
                </div>
                <div class="grupo-formulario">
                    <label for="citaHora">Hora</label>
                    <input type="time" id="citaHora" name="hora" class="campo" step="900" required>
                </div>
            </div>
            <div class="fila-campos">
                <div class="grupo-formulario">
                    <label for="citaModalidad">Modalidad</label>
                    <select id="citaModalidad" name="modalidad" class="campo">
                        <option value="presencial">Presencial</option>
                        <option value="virtual">Virtual</option>
                    </select>
                </div>
                <div class="grupo-formulario">
                    <label for="citaLugar">Lugar</label>
                    <input type="text" id="citaLugar" name="lugar" class="campo" placeholder="Ej: Consultorio 1">
                </div>
            </div>
            <div class="grupo-formulario">
                <label for="citaMotivo">Motivo</label>
                <input type="text" id="citaMotivo" name="motivo" class="campo" maxlength="300" placeholder="Opcional">
            </div>
            <button type="submit" class="btn btn-primario" id="btnGuardarCita">Agendar cita</button>
        </form>
        </div>
    </div>
</div>
</div>
