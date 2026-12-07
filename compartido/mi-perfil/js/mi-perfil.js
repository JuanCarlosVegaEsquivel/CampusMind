// ==================== COMPARTIDO: MI PERFIL ====================

const nombresRolPerfil = { estudiante: 'Estudiante', profesional: 'Profesional', administrador: 'Administrador' };
const areasProfesional = { psicologia: 'Psicología', orientacion: 'Orientación' };
const modalidadesProfesional = { presencial: 'Presencial', virtual: 'Virtual', ambas: 'Presencial y virtual' };

document.addEventListener('DOMContentLoaded', () => {
    console.log('mi-perfil.js loaded!');

    loadPerfil();

    document.getElementById('formPerfil').addEventListener('submit', (event) => {
        event.preventDefault();
        guardarPerfil();
    });
});

async function loadPerfil() {
    try {

        const response = await fetch(`${BASE_URL}/perfil/apiPerfil`);
        const datos = await response.json();

        mostrarPerfil(datos.usuario, datos.profesional);
        if (document.getElementById('listaPermisos')) {
            mostrarPermisos(datos.seguimientos);
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró cargar su perfil', 'error');
    }
}

function mostrarPerfil(usuario, profesional) {
    document.getElementById('perfilInicial').innerText = usuario.nombre.charAt(0);
    document.getElementById('perfilNombre').innerText = `${usuario.nombre} ${usuario.apellidos}`;
    document.getElementById('perfilResumen').innerText = profesional
        ? `${profesional.especialidad} · ${usuario.correo}`
        : `${usuario.carrera ?? nombresRolPerfil[usuario.rol]} · ${usuario.correo}`;

    document.getElementById('perfilNombreCampo').value = usuario.nombre;
    document.getElementById('perfilApellidos').value = usuario.apellidos;
    document.getElementById('perfilCorreo').value = usuario.correo;
    document.getElementById('perfilPronombres').value = usuario.pronombres ?? '';
    if (document.getElementById('perfilCarrera')) {
        document.getElementById('perfilCarrera').value = usuario.carrera ?? '';
    }

    // Datos de la cuenta que no se cambian aquí (el carné lo genera el sistema)
    const filas = [
        ['Rol', nombresRolPerfil[usuario.rol]],
        ['Carné', usuario.carne ?? 'Sin asignar'],
        ['Miembro desde', fechaDiaMes(usuario.created_at) + ` de ${crearFecha(usuario.created_at).getFullYear()}`],
        ['Último ingreso', textoHace(usuario.ultimo_ingreso)],
    ];
    if (profesional) {
        filas.push(['Área', areasProfesional[profesional.area]]);
        filas.push(['Colegiado', profesional.colegiado]);
        filas.push(['Modalidad', modalidadesProfesional[profesional.modalidad]]);
        filas.push(['Horario', `${horaCorta(profesional.hora_inicio)} a ${horaCorta(profesional.hora_fin)}`]);
    }

    document.getElementById('datosCuenta').innerHTML = filas
        .map(([nombre, valor]) => `<dt>${nombre}</dt><dd>${escaparHtml(valor)}</dd>`)
        .join('');
}

function mostrarPermisos(seguimientos) {
    const lista = document.getElementById('listaPermisos');
    lista.innerHTML = '';

    if (seguimientos.length === 0) {
        lista.innerHTML = '<p class="td-gris">Todavía no lo acompaña ningún profesional. Aparecerán aquí después de su primera cita.</p>';
        return;
    }

    seguimientos.forEach((seguimiento) => {
        const item = document.createElement('div');
        item.className = 'permiso';
        item.innerHTML = `
            <p><strong>${escaparHtml(seguimiento.profesional)}</strong><br><span class="td-sub">${escaparHtml(seguimiento.especialidad)}</span></p>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="animo${seguimiento.id}" ${Number(seguimiento.comparte_animo) ? 'checked' : ''}>
                <label class="form-check-label" for="animo${seguimiento.id}">Mi registro de ánimo</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="calendario${seguimiento.id}" ${Number(seguimiento.comparte_calendario) ? 'checked' : ''}>
                <label class="form-check-label" for="calendario${seguimiento.id}">Mi calendario académico</label>
            </div>`;
        lista.appendChild(item);

        item.querySelectorAll('.form-check-input').forEach((interruptor) => {
            interruptor.addEventListener('change', () => guardarPermisos(seguimiento.id));
        });
    });
}

async function guardarPermisos(id) {
    const animo = document.getElementById(`animo${id}`);
    const calendario = document.getElementById(`calendario${id}`);

    try {

        const response = await fetch(`${BASE_URL}/perfil/apiPermisos/${id}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ comparte_animo: animo.checked, comparte_calendario: calendario.checked })
        });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron guardar los permisos', 'error');
    }
}

async function guardarPerfil() {
    const form = document.getElementById('formPerfil');
    const boton = document.getElementById('btnGuardarPerfil');
    limpiarErrores(form);

    const nombre = document.getElementById('perfilNombreCampo');
    const apellidos = document.getElementById('perfilApellidos');
    if (nombre.value.trim() === '' || apellidos.value.trim() === '') {
        if (nombre.value.trim() === '') nombre.classList.add('con-error');
        if (apellidos.value.trim() === '') apellidos.classList.add('con-error');
        mostrarMensaje('#mensajePerfil', 'El nombre y los apellidos son requeridos', 'error');
        return;
    }

    mostrarMensaje('#mensajePerfil', '', '');
    botonCargando(boton, true, 'Guardando...');

    try {

        const response = await fetch(`${BASE_URL}/perfil/apiUpdate`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(Object.fromEntries(new FormData(form)))
        });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            // Se recarga para que el nombre de la barra superior también cambie
            setTimeout(() => location.reload(), 1200);
        } else {
            mostrarMensaje('#mensajePerfil', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró guardar el perfil', 'error');
    } finally {
        botonCargando(boton, false, 'Guardar cambios');
    }
}
