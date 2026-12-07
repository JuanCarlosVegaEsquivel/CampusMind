<?php require_once '../app/views/layouts/header.php'; ?>

<!-- SECCIÓN: FICHA DEL ESTUDIANTE -->
<section class="titulo-pagina">
    <div class="ficha">
        <span class="inicial" id="fichaInicial"></span>
        <div>
            <h1 id="fichaNombre"></h1>
            <div class="permisos" id="fichaPermisos"></div>
        </div>
    </div>
    <div class="acciones">
        <button type="button" class="btn btn-primario" onclick="abrirAgendarCita(SEGUIMIENTO_ID)">
            Agendar cita
        </button>
    </div>
</section>

<div class="datos">
    <div class="dato">
        <span>Carrera</span><strong id="datoCarrera"></strong>
    </div>
    <div class="dato">
        <span>En seguimiento desde</span><strong id="datoDesde"></strong>
    </div>
    <div class="dato">
        <span>Sesiones</span><strong id="datoSesiones"></strong>
    </div>
    <div class="dato">
        <span>Próxima cita</span><strong id="datoProxima"></strong>
    </div>
</div>

<div class="columnas">
    <div class="pila">
        <!-- SECCIÓN: GRÁFICO DE ÁNIMO -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Ánimo de las últimas dos semanas</h2>
                <span class="nota" id="rangoAnimo"></span>
            </div>
            <div id="panelGrafico">
                <div id="graficoAnimo" class="grafico"></div>
                <div id="etiquetasAnimo" class="etiquetas"></div>
                <div class="leyenda">
                    <span>Registro diario (1 a 5)</span>
                    <span class="marcada">Día con evaluación</span>
                </div>
            </div>
            <p class="animo-lectura nota-grafico" id="lecturaAnimo"></p>
        </article>

        <!-- SECCIÓN: CALENDARIO ACADÉMICO -->
        <article class="panel">
            <div class="panel-titulo">
                <h2>Próximas fechas académicas</h2>
                <span class="nota">de su calendario</span>
            </div>
            <ul class="eventos" id="listaEventos"></ul>
        </article>
    </div>

    <!-- SECCIÓN: NOTAS DE SEGUIMIENTO -->
    <article class="panel">
        <div class="panel-titulo">
            <h2>Notas de seguimiento</h2>
            <span class="nota">solo usted las ve</span>
        </div>

        <form id="formNota" class="formulario" method="post" novalidate>
            <div class="grupo-formulario">
                <label for="notaTexto">Nueva nota</label>
                <textarea
                    id="notaTexto"
                    name="texto"
                    class="campo"
                    placeholder="Qué se trabajó, acuerdos y próximos pasos"
                ></textarea>
            </div>

            <p id="mensajeNota" class="mensaje"></p>

            <div class="acciones">
                <button type="submit" class="btn btn-primario" id="btnGuardarNota">Guardar nota</button>
            </div>
        </form>

        <div id="listaNotas" class="lista-notas"></div>
    </article>
</div>

<?php require_once '../Modulo Profesional/agenda/modal-cita.php'; ?>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
    const SEGUIMIENTO_ID = <?= $data['id'] ?>;
</script>
<script src="<?= BASE_URL ?>/js/global.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/agenda/js/agendar-cita.js"></script>
<script src="<?= dirname(BASE_URL) ?>/Modulo%20Profesional/detalle-estudiante/js/detalle-estudiante.js"></script>

<?php require_once '../app/views/layouts/footer.php'; ?>
