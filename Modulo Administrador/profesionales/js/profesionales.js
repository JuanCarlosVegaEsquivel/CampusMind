// ==================== ADMINISTRADOR: PROFESIONALES ====================

let profesionales = [];
const filtroProfesionales = { grupo: "todas", texto: "" };

document.addEventListener('DOMContentLoaded', () => {
    console.log('profesionales.js loaded!');

    loadProfesionales();

    const btnNuevoProfesional = document.getElementById('btnNuevoProfesional');
    const modal = document.getElementById('profesionalModal');
    const closeModal = document.getElementById('closeModal');
    const profesionalForm = document.getElementById('profesionalForm');
    const modalTitle = document.getElementById('modalTitle');
    const passwordHelp = document.getElementById('passwordHelp');
    const profPassword = document.getElementById('profPassword');

    btnNuevoProfesional.addEventListener('click', () => {
        modalTitle.textContent = 'Agregar profesional';
        profesionalForm.reset();
        document.getElementById('profesionalId').value = "";
        profPassword.required = true;
        passwordHelp.style.display = 'none';
        abrirModal(modal);
    });

    closeModal.addEventListener('click', () => {
        cerrarModal(modal);
    });

    profesionalForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = document.getElementById('profesionalId').value;
        const data = {
            nombre: document.getElementById('profNombre').value,
            apellidos: document.getElementById('profApellidos').value,
            correo: document.getElementById('profCorreo').value,
            area: document.getElementById('profArea').value,
            especialidad: document.getElementById('profEspecialidad').value,
            colegiado: document.getElementById('profColegiado').value,
            modalidad: document.getElementById('profModalidad').value,
            cupo_semanal: document.getElementById('profCupo').value,
            password: profPassword.value
        };

        const url = id ? `${BASE_URL}/profesional/apiUpdate/${id}` : `${BASE_URL}/profesional/apiStore`;

        const btnSave = document.getElementById('btnSave');
        const originalText = btnSave.textContent;
        botonCargando(btnSave, true, 'Guardando...');

        try {

            const response = await fetch(url, {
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
                loadProfesionales();
            } else {
                mostrarAlerta('Error', result.message, 'error');
            }

        } catch (error) {
            mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            botonCargando(btnSave, false, originalText);
        }

    });

    configurarFiltros("#filtrosProfesionales", (filtro) => {
        filtroProfesionales.grupo = filtro;
        mostrarProfesionales();
    });

    document.getElementById('buscarProfesional').addEventListener('input', (event) => {
        filtroProfesionales.texto = event.target.value.trim().toLowerCase();
        mostrarProfesionales();
    });
});

async function loadProfesionales() {
    const loader = document.getElementById('tableLoader');
    const table = document.getElementById('profesionalesTable');

    loader.classList.remove('d-none');
    table.classList.add('d-none');

    try {

        const response = await fetch(`${BASE_URL}/profesional/apiList`);
        profesionales = await response.json();

        const activos = profesionales.filter((profesional) => Number(profesional.activo) === 1).length;
        document.getElementById('resumenProfesionales').innerHTML =
            `<strong>${plural(activos, 'profesional', 'profesionales')}</strong> ${activos === 1 ? 'atiende' : 'atienden'} estudiantes este cuatrimestre.`;

        mostrarProfesionales();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar los profesionales', 'error');
    } finally {
        loader.classList.add('d-none');
        table.classList.remove('d-none');
    }

}

function mostrarProfesionales() {
    const tbody = document.getElementById('profesionalesBody');
    tbody.innerHTML = '';

    const { grupo, texto } = filtroProfesionales;
    const visibles = profesionales.filter((profesional) => {
        const coincideGrupo = grupo === "todas" || profesional.area === grupo;
        const busqueda = `${profesional.nombre} ${profesional.apellidos} ${profesional.colegiado}`.toLowerCase();
        return coincideGrupo && busqueda.includes(texto);
    });

    visibles.forEach(profesional => {
        const activa = Number(profesional.activo) === 1;
        const citas = Number(profesional.citas_semana);
        const cupo = Number(profesional.cupo_semanal);
        const porcentaje = Math.round((citas / cupo) * 100);

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="td-nombre">${escaparHtml(profesional.nombre)} ${escaparHtml(profesional.apellidos)}</span><br><span class="td-sub">${escaparHtml(profesional.correo)}</span></td>
            <td>${escaparHtml(profesional.especialidad)}</td>
            <td>${escaparHtml(profesional.colegiado)}</td>
            <td>${profesional.estudiantes}</td>
            <td><div class="carga">${crearPista(porcentaje, porcentaje >= 80)}${citas} de ${cupo}</div></td>
            <td><span class="estado ${activa ? 'activa' : 'desactivada'}">${activa ? 'Activa' : 'Desactivada'}</span></td>
            <td class="celda-acciones">
                <button class="btn-texto" onclick="editProfesional(${profesional.id})">Editar</button>
                <button class="btn-texto" onclick="toggleEstado(${profesional.id}, ${activa})">${activa ? 'Desactivar' : 'Activar'}</button>
            </td>
        `;

        tbody.appendChild(tr);
    });

    document.getElementById('profesionalesVacio').classList.toggle('d-none', visibles.length > 0);
    document.getElementById('profesionalesConteo').innerText = textoConteo(
        visibles.length,
        profesionales.length,
        'profesionales',
        grupo !== 'todas' || texto !== '',
    );
}


async function editProfesional(id) {
    try {
        const response = await fetch(`${BASE_URL}/profesional/apiShow/${id}`);
        const result = await response.json();

        if (result.success) {
            const profesional = result.data;
            document.getElementById('profesionalId').value = profesional.id;
            document.getElementById('profNombre').value = profesional.nombre;
            document.getElementById('profApellidos').value = profesional.apellidos;
            document.getElementById('profCorreo').value = profesional.correo;
            document.getElementById('profArea').value = profesional.area;
            document.getElementById('profEspecialidad').value = profesional.especialidad;
            document.getElementById('profColegiado').value = profesional.colegiado;
            document.getElementById('profModalidad').value = profesional.modalidad;
            document.getElementById('profCupo').value = profesional.cupo_semanal;

            const profPassword = document.getElementById('profPassword');
            profPassword.value = '';
            profPassword.required = false;
            document.getElementById('passwordHelp').style.display = 'block';

            document.getElementById('modalTitle').textContent = 'Editar profesional';
            abrirModal(document.getElementById('profesionalModal'));
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'No se pudo cargar el profesional', 'error');
    }
}


async function toggleEstado(id, activa) {
    const confirmado = await confirmar({
        titulo: activa ? '¿Desactivar la cuenta?' : '¿Activar la cuenta?',
        texto: activa ? 'El profesional no podrá iniciar sesión hasta que se active de nuevo.' : 'El profesional podrá volver a iniciar sesión.',
        boton: activa ? 'Sí, desactivar' : 'Sí, activar',
        peligro: activa
    });

    if (!confirmado) {
        return;
    }

    try {
        const response = await fetch(`${BASE_URL}/profesional/apiEstado/${id}`, {
            method: 'POST'
        });
        const resData = await response.json();

        if (resData.success) {
            mostrarAlerta('Listo', resData.message, 'success');
            loadProfesionales();
        } else {
            mostrarAlerta('Error', resData.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'Ocurrió un error al cambiar el estado', 'error');
    }
}
