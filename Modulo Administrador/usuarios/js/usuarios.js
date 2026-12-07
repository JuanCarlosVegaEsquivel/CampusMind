// ==================== ADMINISTRADOR: USUARIOS ====================

const roles = {
    estudiante: { texto: "Estudiante", sello: "sello neutro" },
    profesional: { texto: "Profesional", sello: "sello" },
    administrador: { texto: "Administrador", sello: "sello calido" },
};

let usuarios = [];
const filtroUsuarios = { grupo: "todas", texto: "" };

document.addEventListener('DOMContentLoaded', () => {
    console.log('usuarios.js loaded!');

    loadUsers();
    loadActividad();

    const btnNuevoUsuario = document.getElementById('btnNuevoUsuario');
    const modal = document.getElementById('userModal');
    const closeModal = document.getElementById('closeModal');
    const userForm = document.getElementById('userForm');
    const modalTitle = document.getElementById('modalTitle');
    const passwordHelp = document.getElementById('passwordHelp');
    const userPassword = document.getElementById('userPassword');
    const userRol = document.getElementById('userRol');

    btnNuevoUsuario.addEventListener('click', () => {
        modalTitle.textContent = 'Agregar usuario';
        userForm.reset();
        document.getElementById('userId').value = "";
        document.getElementById('grupoRol').classList.remove('d-none');
        userPassword.required = true;
        passwordHelp.style.display = 'none';
        mostrarCamposEstudiante('estudiante');
        abrirModal(modal);
    });

    closeModal.addEventListener('click', () => {
        cerrarModal(modal);
    });

    userRol.addEventListener('change', () => {
        mostrarCamposEstudiante(userRol.value);
    });

    userForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = document.getElementById('userId').value;
        const data = {
            nombre: document.getElementById('userNombre').value,
            apellidos: document.getElementById('userApellidos').value,
            correo: document.getElementById('userCorreo').value,
            rol: userRol.value,
            carne: document.getElementById('userCarne').value,
            carrera: document.getElementById('userCarrera').value,
            password: userPassword.value
        };

        const url = id ? `${BASE_URL}/usuario/apiUpdate/${id}` : `${BASE_URL}/usuario/apiStore`;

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
                loadUsers();
                loadActividad();
            } else {
                mostrarAlerta('Error', result.message, 'error');
            }

        } catch (error) {
            mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            botonCargando(btnSave, false, originalText);
        }

    });

    configurarFiltros("#filtrosUsuarios", (filtro) => {
        filtroUsuarios.grupo = filtro;
        mostrarUsuarios();
    });

    document.getElementById('buscarUsuario').addEventListener('input', (event) => {
        filtroUsuarios.texto = event.target.value.trim().toLowerCase();
        mostrarUsuarios();
    });
});

function mostrarCamposEstudiante(rol) {
    document.getElementById('camposEstudiante').classList.toggle('d-none', rol !== 'estudiante');
}

async function loadUsers() {
    const loader = document.getElementById('tableLoader');
    const table = document.getElementById('usersTable');

    loader.classList.remove('d-none');
    table.classList.add('d-none');

    try {

        const response = await fetch(`${BASE_URL}/usuario/apiList`);
        usuarios = await response.json();
        mostrarResumen();
        mostrarUsuarios();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar los usuarios', 'error');
    } finally {
        loader.classList.add('d-none');
        table.classList.remove('d-none');
    }

}

function mostrarResumen() {
    const activos = (rol) => usuarios.filter((usuario) => usuario.rol === rol && Number(usuario.activo) === 1).length;

    document.getElementById('resumenUsuarios').innerHTML =
        `Hay <strong>${plural(activos('estudiante'), 'estudiante', 'estudiantes')}</strong>,
         <strong>${plural(activos('profesional'), 'profesional', 'profesionales')}</strong> y
         <strong>${plural(activos('administrador'), 'administrador', 'administradores')}</strong> con la cuenta activa.`;
}

function mostrarUsuarios() {
    const tbody = document.getElementById('usuariosBody');
    tbody.innerHTML = '';

    const { grupo, texto } = filtroUsuarios;
    const visibles = usuarios.filter((usuario) => {
        const coincideGrupo = grupo === "todas" || usuario.rol === grupo;
        const busqueda = `${usuario.nombre} ${usuario.apellidos} ${usuario.correo} ${usuario.carne ?? ''}`.toLowerCase();
        return coincideGrupo && busqueda.includes(texto);
    });

    visibles.forEach(usuario => {
        const activa = Number(usuario.activo) === 1;
        const identificacion = usuario.rol === 'profesional' ? (usuario.colegiado ? `Col. ${usuario.colegiado}` : '') : (usuario.carne ?? '');

        const botonEstado = usuario.rol === 'administrador'
            ? ''
            : `<button class="btn-texto" onclick="toggleEstado(${usuario.id}, ${activa})">${activa ? 'Desactivar' : 'Activar'}</button>`;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="td-nombre">${escaparHtml(usuario.nombre)} ${escaparHtml(usuario.apellidos)}</span><br><span class="td-sub">${escaparHtml(usuario.correo)}</span></td>
            <td class="${identificacion ? '' : 'td-gris'}">${escaparHtml(identificacion) || '—'}</td>
            <td><span class="${roles[usuario.rol].sello}">${roles[usuario.rol].texto}</span></td>
            <td><span class="estado ${activa ? 'activa' : 'desactivada'}">${activa ? 'Activa' : 'Desactivada'}</span></td>
            <td class="${activa ? '' : 'td-gris'}">${textoHace(usuario.ultimo_ingreso)}</td>
            <td class="celda-acciones">
                <button class="btn-texto" onclick="editUser(${usuario.id})">Editar</button>
                ${botonEstado}
            </td>
        `;

        tbody.appendChild(tr);
    });

    document.getElementById('usuariosVacio').classList.toggle('d-none', visibles.length > 0);
    document.getElementById('usuariosConteo').innerText = textoConteo(
        visibles.length,
        usuarios.length,
        'personas',
        grupo !== 'todas' || texto !== '',
    );
}

async function loadActividad() {
    const lista = document.getElementById('listaActividad');

    try {
        const response = await fetch(`${BASE_URL}/usuario/apiActividad`);
        const actividad = await response.json();
        const { nuevos, desactivados, recursos } = actividad;

        const totalNuevos = Number(nuevos.total);
        const textoNuevos = totalNuevos === 0
            ? 'No se registraron estudiantes nuevos'
            : `${plural(totalNuevos, 'estudiante nuevo se registró', 'estudiantes nuevos se registraron')}`;
        const subNuevos = totalNuevos === 0 ? '' : 'Desde el lunes';

        let textoDesactivados = 'No se desactivó ninguna cuenta';
        let subDesactivados = '';
        if (desactivados.length === 1) {
            textoDesactivados = `Se desactivó la cuenta de ${escaparHtml(desactivados[0].nombre)} ${escaparHtml(desactivados[0].apellidos)}`;
            subDesactivados = textoHace(desactivados[0].fecha_desactivacion);
        } else if (desactivados.length > 1) {
            textoDesactivados = `Se desactivaron ${desactivados.length} cuentas`;
            subDesactivados = `La última: ${escaparHtml(desactivados[0].nombre)} ${escaparHtml(desactivados[0].apellidos)}`;
        }

        const totalRecursos = Number(recursos.total);
        const textoRecursos = totalRecursos === 0
            ? 'No se agregaron recursos de autocuidado'
            : `Se ${totalRecursos === 1 ? 'agregó 1 recurso' : `agregaron ${totalRecursos} recursos`} de autocuidado`;
        const subRecursos = recursos.autores ? `Por ${escaparHtml(recursos.autores)}` : '';

        lista.innerHTML = `
            <li>${textoNuevos}<span class="td-sub">${subNuevos}</span></li>
            <li>${textoDesactivados}<span class="td-sub">${subDesactivados}</span></li>
            <li>${textoRecursos}<span class="td-sub">${subRecursos}</span></li>
        `;
    } catch (error) {
        lista.innerHTML = '<li>No se pudo cargar la actividad de la semana</li>';
    }
}


async function editUser(id) {
    try {
        const response = await fetch(`${BASE_URL}/usuario/apiShow/${id}`);
        const result = await response.json();

        if (result.success) {
            const user = result.data;
            document.getElementById('userId').value = user.id;
            document.getElementById('userNombre').value = user.nombre;
            document.getElementById('userApellidos').value = user.apellidos;
            document.getElementById('userCorreo').value = user.correo;
            document.getElementById('userCarne').value = user.carne ?? '';
            document.getElementById('userCarrera').value = user.carrera ?? '';

            // El rol no se cambia al editar
            document.getElementById('grupoRol').classList.add('d-none');
            mostrarCamposEstudiante(user.rol);

            const userPassword = document.getElementById('userPassword');
            userPassword.value = '';
            userPassword.required = false;
            document.getElementById('passwordHelp').style.display = 'block';

            document.getElementById('modalTitle').textContent = 'Editar usuario';
            abrirModal(document.getElementById('userModal'));
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'No se pudo cargar el usuario', 'error');
    }
}


async function toggleEstado(id, activa) {
    const confirmado = await confirmar({
        titulo: activa ? '¿Desactivar la cuenta?' : '¿Activar la cuenta?',
        texto: activa ? 'La persona no podrá iniciar sesión hasta que se active de nuevo.' : 'La persona podrá volver a iniciar sesión.',
        boton: activa ? 'Sí, desactivar' : 'Sí, activar',
        peligro: activa
    });

    if (!confirmado) {
        return;
    }

    try {
        const response = await fetch(`${BASE_URL}/usuario/apiEstado/${id}`, {
            method: 'POST'
        });
        const resData = await response.json();

        if (resData.success) {
            mostrarAlerta('Listo', resData.message, 'success');
            loadUsers();
                loadActividad();
        } else {
            mostrarAlerta('Error', resData.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'Ocurrió un error al cambiar el estado', 'error');
    }
}
