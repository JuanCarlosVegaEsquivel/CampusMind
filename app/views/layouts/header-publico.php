<?php
// Encabezado de las pantallas públicas (inicio, registro, iniciar sesión, etc.)
$menuPublico = [
    'inicio' => ['texto' => 'Inicio', 'url' => '/pagina/inicio'],
    'ayuda' => ['texto' => 'Ayuda en crisis', 'url' => '/pagina/ayuda'],
    'privacidad' => ['texto' => 'Privacidad y términos', 'url' => '/pagina/privacidad'],
];

$pagina = $data['pagina'] ?? '';
$conSesion = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1280">
    <title><?= htmlspecialchars($data['titulo'] ?? 'CampusMind') ?> - CampusMind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/global.css">
    <link rel="stylesheet" href="<?= dirname(BASE_URL) ?>/assets/css/publico.css">
    <?php if (isset($data['css'])): ?>
    <link rel="stylesheet" href="<?= dirname(BASE_URL) ?>/<?= str_replace(' ', '%20', $data['css']) ?>">
    <?php endif; ?>
</head>
<body data-pagina="<?= htmlspecialchars($data['titulo'] ?? 'CampusMind') ?>">
    <!-- ENCABEZADO Y MENÚ -->
    <header class="encabezado">
        <div class="marca">
            <span class="marca-nombre">CampusMind</span>
            <span class="marca-rol">bienestar estudiantil</span>
        </div>

        <nav class="menu" aria-label="Menú principal">
            <?php foreach ($menuPublico as $clave => $item): ?>
            <a href="<?= BASE_URL . $item['url'] ?>" class="menu-item <?= $pagina == $clave ? 'activo' : '' ?>" <?= $pagina == $clave ? 'aria-current="page"' : '' ?>><?= $item['texto'] ?></a>
            <?php endforeach; ?>
        </nav>

        <nav class="menu menu-cuenta" aria-label="Mi cuenta">
            <?php if ($conSesion): ?>
            <a href="<?= BASE_URL ?>/auth/espacio" class="menu-item">Ir a mi espacio</a>
            <a href="<?= BASE_URL ?>/auth/logout" class="menu-item">Cerrar sesión</a>
            <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/index" class="menu-item <?= $pagina == 'login' ? 'activo' : '' ?>">Iniciar sesión</a>
            <a href="<?= BASE_URL ?>/auth/registro" class="menu-item <?= $pagina == 'registro' ? 'activo' : '' ?>">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- BARRA SUPERIOR: AYUDA EN CRISIS -->
    <div class="barra-superior">
        <button type="button" id="btnCrisis" class="btn-crisis" aria-expanded="false" aria-controls="panelCrisis">
            Ayuda en crisis
        </button>

        <div id="panelCrisis" class="panel-crisis d-none">
            <h2>Atención inmediata</h2>
            <p>Si hay riesgo inmediato, llame al <strong>911</strong>.</p>
            <p>Apoyo psicológico: línea <strong>1322</strong>.</p>
            <p><a href="<?= BASE_URL ?>/pagina/ayuda" class="enlace">Ver todas las líneas de apoyo</a></p>
        </div>
    </div>

    <main class="contenedor">
        <button type="button" id="btnVolver" class="btn btn-secundario btn-volver d-none"></button>
