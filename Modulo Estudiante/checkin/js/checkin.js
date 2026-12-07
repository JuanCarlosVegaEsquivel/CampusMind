// ==================== ESTUDIANTE: CHECK-IN DIARIO ====================

document.addEventListener('DOMContentLoaded', () => {
    console.log('checkin.js loaded!');

    loadCheckin();

    const nota = document.getElementById('checkinNota');
    nota.addEventListener('input', () => {
        document.getElementById('contadorNota').innerText = nota.value.length;
    });

    document.getElementById('formCheckin').addEventListener('submit', (event) => {
        event.preventDefault();
        guardarCheckin();
    });
});

async function loadCheckin() {
    const loader = document.getElementById('historialLoader');

    try {

        const response = await fetch(`${BASE_URL}/checkin/apiHoy`);
        const datos = await response.json();

        // Si ya registró hoy, el formulario aparece con lo que guardó para poder cambiarlo
        if (datos.hoy) {
            document.getElementById(`animo${datos.hoy.animo}`).checked = true;
            document.getElementById(`estres${datos.hoy.estres}`).checked = true;
            document.getElementById('checkinNota').value = datos.hoy.nota ?? '';
            document.getElementById('contadorNota').innerText = (datos.hoy.nota ?? '').length;
            document.getElementById('tituloFormulario').innerText = 'Registro de hoy (ya guardado)';
            document.getElementById('notaGuardado').innerText = 'puede cambiarlo durante el día';
            document.getElementById('btnGuardarCheckin').innerText = 'Actualizar registro';
        }

        const racha = Number(datos.racha);
        document.getElementById('notaRacha').innerText = racha > 0 ? `${plural(racha, 'día seguido', 'días seguidos')}` : '';

        mostrarHistorial(datos.historial);

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar sus registros', 'error');
    } finally {
        loader.classList.add('d-none');
    }
}

function mostrarHistorial(historial) {
    const lista = document.getElementById('listaHistorial');
    lista.innerHTML = '';

    if (historial.length === 0) {
        lista.innerHTML = '<li class="td-gris">Todavía no tiene registros. ¡Empiece hoy!</li>';
        return;
    }

    historial.forEach((registro) => {
        const item = document.createElement('li');
        item.innerHTML = `
            <span class="cuadro a${registro.animo}"></span>
            <div>
                <strong>${esHoy(registro.fecha) ? 'Hoy' : fechaCorta(registro.fecha)}</strong>
                <span class="td-sub">· ánimo ${nombresAnimo[registro.animo]}, estrés ${nombresEstres[registro.estres]}</span>
                ${registro.nota ? `<p class="historial-nota">${escaparHtml(registro.nota)}</p>` : ''}
            </div>`;
        lista.appendChild(item);
    });
}

async function guardarCheckin() {
    const form = document.getElementById('formCheckin');
    const boton = document.getElementById('btnGuardarCheckin');
    const textoBoton = boton.innerText;

    const animo = form.querySelector('input[name="animo"]:checked');
    const estres = form.querySelector('input[name="estres"]:checked');

    if (!animo || !estres) {
        mostrarMensaje('#mensajeCheckin', 'Elija su ánimo y su nivel de estrés', 'error');
        return;
    }
    mostrarMensaje('#mensajeCheckin', '', '');

    botonCargando(boton, true, 'Guardando...');

    try {

        const response = await fetch(`${BASE_URL}/checkin/apiStore`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                animo: animo.value,
                estres: estres.value,
                nota: document.getElementById('checkinNota').value
            })
        });
        const result = await response.json();

        if (result.success) {
            mostrarAlerta('Listo', result.message, 'success');
            loadCheckin();
        } else {
            mostrarMensaje('#mensajeCheckin', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró guardar el registro', 'error');
    } finally {
        botonCargando(boton, false, textoBoton);
    }
}
