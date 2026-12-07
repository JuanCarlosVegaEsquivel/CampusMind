// ==================== PROFESIONAL: AGENDAR UNA CITA ====================
// Se usa en Agenda de citas y en el detalle del estudiante. Cada pantalla puede
// definir la función alAgendarCita() para recargar sus datos después de guardar.

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('citaModal');
    const citaForm = document.getElementById('citaForm');
    const citaModalidad = document.getElementById('citaModalidad');

    document.getElementById('closeCitaModal').addEventListener('click', () => {
        cerrarModal(modal);
    });

    // El lugar solo aplica a las citas presenciales
    citaModalidad.addEventListener('change', () => {
        document.getElementById('citaLugar').disabled = citaModalidad.value === 'virtual';
    });

    citaForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const data = {
            seguimiento_id: document.getElementById('citaEstudiante').value,
            fecha: document.getElementById('citaFecha').value,
            hora: document.getElementById('citaHora').value,
            modalidad: citaModalidad.value,
            lugar: citaModalidad.value === 'presencial' ? document.getElementById('citaLugar').value : '',
            motivo: document.getElementById('citaMotivo').value
        };

        const btnGuardarCita = document.getElementById('btnGuardarCita');
        const originalText = btnGuardarCita.textContent;
        botonCargando(btnGuardarCita, true, 'Guardando...');

        try {

            const response = await fetch(`${BASE_URL}/cita/apiStore`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result =  await response.json();

            if(result.success) {
                cerrarModal(modal);
                mostrarAlerta('Éxito', result.message, 'success');
                if (typeof alAgendarCita === 'function') {
                    alAgendarCita();
                }
            } else {
                mostrarAlerta('Error', result.message, 'error');
            }

        } catch (error) {
            mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            botonCargando(btnGuardarCita, false, originalText);
        }
    });
});

// Abre el modal. Si se recibe un seguimiento, el estudiante ya queda elegido.
async function abrirAgendarCita(seguimientoId = null) {
    const citaForm = document.getElementById('citaForm');
    const select = document.getElementById('citaEstudiante');
    citaForm.reset();
    document.getElementById('citaLugar').disabled = false;

    try {
        const response = await fetch(`${BASE_URL}/seguimiento/apiList`);
        const seguimientos = await response.json();

        select.innerHTML = '<option value="">Seleccione un estudiante</option>';
        seguimientos.forEach(seguimiento => {
            const opcion = document.createElement('option');
            opcion.value = seguimiento.id;
            opcion.innerText = seguimiento.estudiante;
            select.appendChild(opcion);
        });
    } catch (error) {
        mostrarAlerta('Error', 'No se lograron cargar los estudiantes', 'error');
        return;
    }

    if (seguimientoId) {
        select.value = seguimientoId;
    }
    document.getElementById('grupoCitaEstudiante').classList.toggle('d-none', seguimientoId !== null);

    abrirModal(document.getElementById('citaModal'));
}
