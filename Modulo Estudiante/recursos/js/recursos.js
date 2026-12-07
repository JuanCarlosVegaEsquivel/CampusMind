// ==================== ESTUDIANTE: RECURSOS DE AUTOCUIDADO ====================

let recursos = [];
const filtroRecursos = { grupo: 'todos', texto: '' };

document.addEventListener('DOMContentLoaded', () => {
    console.log('recursos.js loaded!');

    loadRecursos();

    document.getElementById('buscarRecurso').addEventListener('input', (event) => {
        filtroRecursos.texto = normalizarTexto(event.target.value);
        mostrarRecursos();
    });
});

async function loadRecursos() {
    const loader = document.getElementById('recursosLoader');

    try {

        const response = await fetch(`${BASE_URL}/autocuidado/apiList`);
        const datos = await response.json();
        recursos = datos.recursos;

        crearFiltros(datos.categorias);
        mostrarResumen();
        mostrarRecursos();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar los recursos', 'error');
    } finally {
        loader.classList.add('d-none');
    }
}

// Un filtro por cada categoría que tenga recursos publicados
function crearFiltros(categorias) {
    const filtros = document.getElementById('filtrosRecursos');
    let html = `<button type="button" class="btn-filtro activo" data-filtro="todos">Todos</button>
                <button type="button" class="btn-filtro" data-filtro="favoritos">Mis favoritos</button>`;

    categorias.forEach((categoria) => {
        if (recursos.some((recurso) => recurso.categoria_id == categoria.id)) {
            html += `<button type="button" class="btn-filtro" data-filtro="${categoria.id}">${escaparHtml(categoria.nombre)}</button>`;
        }
    });
    filtros.innerHTML = html;

    configurarFiltros('#filtrosRecursos', (filtro) => {
        filtroRecursos.grupo = filtro;
        mostrarRecursos();
    });
}

function mostrarResumen() {
    const favoritos = recursos.filter((recurso) => Number(recurso.favorito)).length;
    document.getElementById('resumenRecursos').innerHTML =
        `Hay <strong>${plural(recursos.length, 'recurso', 'recursos')}</strong> para cuidar su bienestar.
         Tiene <strong>${favoritos}</strong> guardado${favoritos === 1 ? '' : 's'} en favoritos.`;
}

function mostrarRecursos() {
    const lista = document.getElementById('listaRecursos');
    lista.innerHTML = '';

    const { grupo, texto } = filtroRecursos;
    const visibles = recursos.filter((recurso) => {
        const coincideGrupo = grupo === 'todos'
            || (grupo === 'favoritos' && Number(recurso.favorito))
            || recurso.categoria_id == grupo;
        const coincideTexto = normalizarTexto(`${recurso.titulo} ${recurso.descripcion} ${recurso.categoria}`).includes(texto);
        return coincideGrupo && coincideTexto;
    });

    visibles.forEach((recurso) => {
        const favorito = Number(recurso.favorito);
        const tarjeta = document.createElement('article');
        tarjeta.className = 'panel tarjeta-recurso';
        tarjeta.innerHTML = `
            <div class="tarjeta-cabeza">
                <span class="sello neutro">${escaparHtml(recurso.categoria)}</span>
                <span class="td-sub">${formatosRecurso[recurso.formato]} · ${recurso.duracion} min</span>
            </div>
            <h2>${escaparHtml(recurso.titulo)}</h2>
            <p>${escaparHtml(recurso.descripcion)}</p>
            <div class="acciones tarjeta-pie">
                <a href="${BASE_URL}/autocuidado/detalle/${recurso.id}" class="btn btn-primario">Ver recurso</a>
                <button type="button" class="btn-texto" onclick="cambiarFavorito(${recurso.id})" aria-pressed="${favorito ? 'true' : 'false'}">
                    ${favorito ? '★ En favoritos' : '☆ Guardar en favoritos'}
                </button>
            </div>
        `;
        lista.appendChild(tarjeta);
    });

    document.getElementById('recursosVacio').classList.toggle('d-none', visibles.length > 0);
    if (grupo === 'favoritos' && visibles.length === 0 && texto === '') {
        document.getElementById('recursosVacio').innerText = 'Todavía no tiene favoritos. Use "Guardar en favoritos" en cualquier recurso.';
    } else {
        document.getElementById('recursosVacio').innerText = 'Ningún recurso coincide con la búsqueda.';
    }
}

async function cambiarFavorito(id) {
    try {

        const response = await fetch(`${BASE_URL}/autocuidado/apiFavorito/${id}`, { method: 'POST' });
        const result = await response.json();

        if (result.success) {
            const recurso = recursos.find((otro) => Number(otro.id) === id);
            recurso.favorito = result.favorito ? 1 : 0;
            mostrarAlerta('Listo', result.message, 'success');
            mostrarResumen();
            mostrarRecursos();
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }

    } catch(error) {
        mostrarAlerta('Error', 'No se logró actualizar los favoritos', 'error');
    }
}
