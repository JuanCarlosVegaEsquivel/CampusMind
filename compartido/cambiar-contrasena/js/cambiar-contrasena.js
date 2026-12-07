// ==================== COMPARTIDA: CAMBIAR CONTRASEÑA ====================

document.addEventListener('DOMContentLoaded', () => {
    console.log('cambiar-contrasena.js loaded!');

    const formContrasena = document.getElementById('formContrasena');
    const claveActual = document.getElementById('claveActual');
    const claveNueva = document.getElementById('claveNueva');
    const claveConfirmar = document.getElementById('claveConfirmar');

    [claveActual, claveNueva, claveConfirmar].forEach((campo) => {
        campo.addEventListener('input', () => {
            campo.classList.remove('con-error');
            mostrarMensaje('#mensajeContrasena', '', '');
            revisarRequisitos();
        });
    });

    document.querySelectorAll('.btn-mostrar').forEach((boton) => {
        boton.addEventListener('click', () => {
            const campo = document.getElementById(boton.dataset.campo);
            const estaOculta = campo.type === 'password';
            campo.type = estaOculta ? 'text' : 'password';
            boton.innerText = estaOculta ? 'Ocultar' : 'Mostrar';
        });
    });

    formContrasena.addEventListener('submit', async (e) => {
        e.preventDefault();
        limpiarErrores(formContrasena);
        const cumple = revisarRequisitos();

        // Primero se revisa en el navegador; el servidor vuelve a validar todo
        if (claveActual.value === '') {
            claveActual.classList.add('con-error');
            mostrarMensaje('#mensajeContrasena', 'Escriba su contraseña actual.', 'error');
            return;
        }

        if (!cumple.largo || !cumple.mayuscula || !cumple.numero) {
            claveNueva.classList.add('con-error');
            mostrarMensaje('#mensajeContrasena', 'La contraseña nueva no cumple todos los requisitos.', 'error');
            return;
        }

        if (!cumple.distinta) {
            claveNueva.classList.add('con-error');
            mostrarMensaje('#mensajeContrasena', 'Debe ser distinta de la actual.', 'error');
            return;
        }

        if (!cumple.iguales) {
            claveConfirmar.classList.add('con-error');
            mostrarMensaje('#mensajeContrasena', 'Las contraseñas no coinciden.', 'error');
            return;
        }

        const data = {
            actual: claveActual.value,
            nueva: claveNueva.value,
            confirmar: claveConfirmar.value
        };

        const btnSave = document.getElementById('btnSave');
        const originalText = btnSave.textContent;
        botonCargando(btnSave, true, 'Guardando...');

        try {

            const response = await fetch(`${BASE_URL}/cuenta/apiPassword`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result =  await response.json();

            if(result.success) {
                formContrasena.reset();
                mostrarAlerta('Éxito', result.message, 'success');
            } else {
                mostrarAlerta('Error', result.message, 'error');
            }

        } catch (error) {
            mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            botonCargando(btnSave, false, originalText);
        }
    });

    formContrasena.addEventListener('reset', () => {
        limpiarErrores(formContrasena);
        mostrarMensaje('#mensajeContrasena', '', '');

        document.querySelectorAll('.btn-mostrar').forEach((boton) => {
            document.getElementById(boton.dataset.campo).type = 'password';
            boton.innerText = 'Mostrar';
        });

        setTimeout(revisarRequisitos);
    });
});

function revisarRequisitos() {
    const actual = document.getElementById('claveActual').value;
    const nueva = document.getElementById('claveNueva').value;
    const confirmar = document.getElementById('claveConfirmar').value;

    const cumple = {
        largo: nueva.length >= 8,
        mayuscula: /[A-ZÁÉÍÓÚÑ]/.test(nueva),
        numero: /\d/.test(nueva),
        distinta: nueva !== '' && nueva !== actual,
        iguales: nueva !== '' && nueva === confirmar,
    };

    document.querySelectorAll('[data-requisito]').forEach((item) => {
        item.classList.toggle('cumple', cumple[item.dataset.requisito]);
    });

    return cumple;
}
