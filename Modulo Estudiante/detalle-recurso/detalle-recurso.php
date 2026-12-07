<?php require_once '../app/views/layouts/header.php'; ?>

<section class="titulo-pagina">
    <div class="saludo">
        <p class="fecha" id="recursoCategoria"></p>
        <h1 id="recursoTitulo"></h1>
        <p class="resumen" id="recursoDescripcion"></p>
        <p class="contexto" id="recursoDatos"></p>
    </div>
    <div class="acciones">
        <button type="button" class="btn btn-secundario" id="btnFavorito" onclick="cambiarFavorito()"></button>
    </div>
</section>

<div class="columnas">
    <!-- SECCIÓN: CONTENIDO -->
    <article class="panel">
        <div class="panel-titulo">
            <h2 id="tituloContenido">Cómo hacerlo</h2>
        </div>
        <div id="recursoLoader" class="d-flex justify-content-center py-4">
            <div class="spinner-border text-success" role="status"><span class="visually-hidden">Cargando...</span></div>
        </div>
        <div class="contenido-recurso" id="recursoContenido"></div>
        <a href="#" class="btn btn-primario mt-3 d-none" id="recursoEnlace" target="_blank" rel="noopener">Abrir el recurso</a>
    </article>

    <div class="pila">
        <!-- SECCIÓN: OTROS DE LA MISMA CATEGORÍA -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>También le puede servir</h2>
                <a href="<?= BASE_URL ?>/autocuidado/index" class="enlace">Ver todos →</a>
            </div>
            <ul class="lista-recursos" id="listaRelacionados"></ul>
        </article>

        <article class="panel aviso-apoyo">
            <h2>¿Necesita hablar con alguien?</h2>
            <p>Los recursos ayudan, pero no reemplazan a un profesional. Puede pedir una cita cuando lo necesite.</p>
            <a href="<?= BASE_URL ?>/miscitas/solicitar" class="btn btn-secundario">Solicitar cita</a>
        </article>
    </div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
    const RECURSO_ID = <?= $data['id'] ?>;
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/js/estudiante.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Estudiante/detalle-recurso/js/detalle-recurso.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
