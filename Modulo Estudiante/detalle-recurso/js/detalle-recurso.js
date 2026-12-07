// ==================== ESTUDIANTE: DETALLE DEL RECURSO ====================

let esFavorito = false;

const titulosContenido = {
    articulo: 'Lectura',
    audio: 'Qué escuchará',
    video: 'Qué verá',
    ejercicio: 'Cómo hacerlo',
};

document.addEventListener('DOMContentLoaded', () => {
    console.log('detalle-recurso.js loaded!');
    loadRecurso();
});

async function loadRecurso() {
    const loader = document.getElementById('recursoLoader');

    try {

        const response = await fetch(`${BASE_URL}/autocuidado/apiDetalle/${RECURSO_ID}`);
        const result = await response.json();

        if (!result.success) {
            mostrarAlerta('Error', result.message, 'error');
            return;
        }

        mostrarRecurso(result.data.recurso);
        mostrarRelacionados(result.data.relacionados);

    } catch(error) {
        mostrarAlerta('Error', 'No se logró cargar el recurso', 'error');
    } finally {
        loader.classList.add('d-none');
    }
}

function mostrarRecurso(recurso) {
    document.title = `${recurso.titulo} - CampusMind`;
    document.getElementById('recursoCategoria').innerText = recurso.categoria;
    document.getElementById('recursoTitulo').innerText = recurso.titulo;
    document.getElementById('recursoDescripcion').innerText = recurso.descripcion;
    document.getElementById('recursoDatos').innerHTML = `
        <span class="sello neutro">${formatosRecurso[recurso.formato]}</span>
        <span>${recurso.duracion} minutos</span>`;
    document.getElementById('tituloContenido').innerText = titulosContenido[recurso.formato];

    // El contenido es texto: cada línea es un párrafo
    const contenido = document.getElementById('recursoContenido');
    if (recurso.contenido) {
        contenido.innerHTML = recurso.contenido.split('\n')
            .filter((linea) => linea.trim() !== '')
            .map((linea) => `<p>${escaparHtml(linea)}</p>`)
            .join('');
    } else {
        contenido.innerHTML = '<p class="td-gris">Este recurso no tiene texto. Ábralo con el botón de abajo.</p>';
    }

    // Solo se muestran enlaces web (http o https)
    const enlace = document.getElementById('recursoEnlace');
    if (recurso.url && /^https?:\/\//i.test(recurso.url)) {
        enlace.href = recurso.url;
        enlace.classList.remove('d-none');
    }

    esFavorito = Boolean(recurso.favorito);
    mostrarBotonFavorito();
}

function mostrarBotonFavorito() {
    const boton = document.getElementById('btnFavorito');
    boton.innerText = esFavorito ? '★ En favoritos' : '☆ Guardar en favoritos';
    boton.setAttribute('aria-pressed', esFavorito ? 'true' : 'false');
}

function mostrarRelacionados(relacionados) {
    const lista = document.getElementById('listaRelacionados');
    lista.innerHTML = '';

    if (relacionados.length === 0) {
        lista.innerHTML = '<li class="td-gris">No hay otros recursos de esta categoría.</li>';
        return;
    }

    relacionados.forEach((recurso) => {
        const item = document.createElement('li');
        item.innerHTML = `
            <a href="${BASE_URL}/autocuidado/detalle/${recurso.id}">${escaparHtml(recurso.titulo)}</a>
            <p>${formatosRecurso[recurso.formato]} · ${recurso.duracion} min</p>`;
        lista.appendChild(item);
    });
}

async function cambiarFavorito() {
    const boton = document.getElementById('btnFavorito');
    boton.disabled = true;

    try {

        const response = await fetch(`${BASE_URL}/autocuidado/apiFavorito/${RECURSO_ID}`, { method: 'POST' });
        const result = await response.json();

        if (result.success) {
            esFavorito = result.favorito;
            mostrarBotonFavorito();
            mostrarAlerta('Listo', result.message, 'success');
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró actualizar los favoritos', 'error');
    } finally {
        boton.disabled = false;
    }
}
