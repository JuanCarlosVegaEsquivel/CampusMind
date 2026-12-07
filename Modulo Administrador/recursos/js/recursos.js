// ==================== ADMINISTRADOR: RECURSOS DE AUTOCUIDADO ====================

const formatos = {
    articulo: "Artículo",
    audio: "Audio",
    video: "Video",
    ejercicio: "Ejercicio guiado",
};

let recursos = [];
const filtroRecursos = { categoria: "todas" };

document.addEventListener('DOMContentLoaded', async () => {
    console.log('recursos.js loaded!');

    await loadCategorias();
    loadRecursos();

    const formRecurso = document.getElementById('formRecurso');

    formRecurso.addEventListener('submit', async (e) => {
        e.preventDefault();

        const id = document.getElementById('recursoId').value;
        const data = {
            titulo: document.getElementById('recursoTitulo').value,
            categoria_id: document.getElementById('recursoCategoria').value,
            formato: document.getElementById('recursoFormato').value,
            duracion: document.getElementById('recursoDuracion').value,
            descripcion: document.getElementById('recursoDescripcion').value,
            contenido: document.getElementById('recursoContenido').value,
            url: document.getElementById('recursoUrl').value,
            publicado: document.getElementById('recursoPublicar').checked
        };

        const url = id ? `${BASE_URL}/recurso/apiUpdate/${id}` : `${BASE_URL}/recurso/apiStore`;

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
                formRecurso.reset();
                mostrarAlerta('Éxito', result.message, 'success');
                loadRecursos();
            } else {
                mostrarAlerta('Error', result.message, 'error');
            }

        } catch (error) {
            mostrarAlerta('Error', 'Ocurrió un error en la solicitud', 'error');
        } finally {
            botonCargando(btnSave, false, originalText);
        }

    });

    // Al limpiar, el formulario vuelve a ser para un recurso nuevo
    formRecurso.addEventListener('reset', () => {
        document.getElementById('recursoId').value = "";
        document.getElementById('formTitle').textContent = 'Nuevo recurso';
        document.getElementById('btnLimpiar').textContent = 'Limpiar';
    });
});

async function loadCategorias() {
    try {
        const response = await fetch(`${BASE_URL}/recurso/apiCategorias`);
        const categorias = await response.json();

        const filtros = document.getElementById('filtrosRecursos');
        const select = document.getElementById('recursoCategoria');

        categorias.forEach(categoria => {
            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'btn-filtro';
            boton.dataset.filtro = categoria.id;
            boton.innerText = categoria.nombre;
            filtros.appendChild(boton);

            const opcion = document.createElement('option');
            opcion.value = categoria.id;
            opcion.innerText = categoria.nombre;
            select.appendChild(opcion);
        });

        configurarFiltros("#filtrosRecursos", (filtro) => {
            filtroRecursos.categoria = filtro;
            mostrarRecursos();
        });
    } catch (error) {
        mostrarAlerta('Error', 'No se lograron cargar las categorías', 'error');
    }
}

async function loadRecursos() {
    const loader = document.getElementById('tableLoader');
    const table = document.getElementById('recursosTable');

    loader.classList.remove('d-none');
    table.classList.add('d-none');

    try {

        const response = await fetch(`${BASE_URL}/recurso/apiList`);
        recursos = await response.json();

        const publicados = recursos.filter((recurso) => Number(recurso.publicado) === 1).length;
        const borradores = recursos.length - publicados;
        document.getElementById('resumenRecursos').innerHTML =
            `La biblioteca tiene <strong>${plural(publicados, 'recurso publicado', 'recursos publicados')}</strong> y
             <strong>${plural(borradores, 'borrador', 'borradores')}</strong>.`;

        mostrarRecursos();

    } catch(error) {
        mostrarAlerta('Error', 'No se lograron cargar los recursos', 'error');
    } finally {
        loader.classList.add('d-none');
        table.classList.remove('d-none');
    }

}

function mostrarRecursos() {
    const tbody = document.getElementById('recursosBody');
    tbody.innerHTML = '';

    const visibles = recursos.filter((recurso) => {
        return filtroRecursos.categoria === "todas" || String(recurso.categoria_id) === filtroRecursos.categoria;
    });

    visibles.forEach(recurso => {
        const publicado = Number(recurso.publicado) === 1;
        const consultas = Number(recurso.consultas);

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="td-nombre">${escaparHtml(recurso.titulo)}</span><br><span class="td-sub">${escaparHtml(recurso.descripcion)}</span></td>
            <td>${escaparHtml(recurso.categoria)}<br><span class="td-sub">${formatos[recurso.formato]} · ${recurso.duracion} min</span></td>
            <td class="${consultas ? '' : 'td-gris'}">${consultas || '—'}</td>
            <td><span class="estado ${publicado ? 'activa' : 'pendiente'}">${publicado ? 'Publicado' : 'Borrador'}</span></td>
            <td class="celda-acciones"><button class="btn-texto" onclick="editRecurso(${recurso.id})">Editar</button></td>
        `;

        tbody.appendChild(tr);
    });

    document.getElementById('recursosVacio').classList.toggle('d-none', visibles.length > 0);
    document.getElementById('recursosConteo').innerText = textoConteo(
        visibles.length,
        recursos.length,
        'recursos',
        filtroRecursos.categoria !== 'todas',
    );
}


async function editRecurso(id) {
    try {
        const response = await fetch(`${BASE_URL}/recurso/apiShow/${id}`);
        const result = await response.json();

        if (result.success) {
            const recurso = result.data;
            document.getElementById('recursoId').value = recurso.id;
            document.getElementById('recursoTitulo').value = recurso.titulo;
            document.getElementById('recursoCategoria').value = recurso.categoria_id;
            document.getElementById('recursoFormato').value = recurso.formato;
            document.getElementById('recursoDuracion').value = recurso.duracion;
            document.getElementById('recursoDescripcion').value = recurso.descripcion;
            document.getElementById('recursoContenido').value = recurso.contenido ?? '';
            document.getElementById('recursoUrl').value = recurso.url ?? '';
            document.getElementById('recursoPublicar').checked = Number(recurso.publicado) === 1;

            document.getElementById('formTitle').textContent = 'Editar recurso';
            document.getElementById('btnLimpiar').textContent = 'Cancelar edición';
            document.getElementById('recursoTitulo').focus();
        } else {
            mostrarAlerta('Error', result.message, 'error');
        }
    } catch (error) {
        mostrarAlerta('Error', 'No se pudo cargar el recurso', 'error');
    }
}
