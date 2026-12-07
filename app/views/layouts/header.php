<?php
$menus = [
    'administrador' => [
        'estadisticas' => ['texto' => 'Resumen y estadísticas', 'url' => '/estadistica/index'],
        'usuarios' => ['texto' => 'Usuarios', 'url' => '/usuario/index'],
        'profesionales' => ['texto' => 'Profesionales', 'url' => '/profesional/index'],
        'recursos' => ['texto' => 'Recursos de autocuidado', 'url' => '/recurso/index'],
    ],
    'profesional' => [
        'jornada' => ['texto' => 'Mi jornada', 'url' => '/jornada/index'],
        'agenda' => ['texto' => 'Agenda de citas', 'url' => '/agenda/index'],
        'seguimiento' => ['texto' => 'Estudiantes en seguimiento', 'url' => '/seguimiento/index'],
    ],
];

$rol = $_SESSION['user_rol'] ?? '';
$pagina = $data['pagina'] ?? '';
$menu = $menus[$rol] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1280">
    <title><?= htmlspecialchars($data['titulo'] ?? 'CampusMind') ?> - CampusMind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/global.css">
    <?php if (isset($data['css'])): ?>
    <link rel="stylesheet" href="<?= dirname(BASE_URL) ?>/<?= str_replace(' ', '%20', $data['css']) ?>">
    <?php endif; ?>
</head>
<body data-pagina="<?= htmlspecialchars($data['titulo'] ?? 'CampusMind') ?>">
    <?php if(isset($_SESSION['user_id'])): ?>
    <!-- ENCABEZADO Y MENÚ -->
    <header class="encabezado">
        <div class="marca">
            <span class="marca-nombre">CampusMind</span>
            <span class="marca-rol"><?= $rol == 'administrador' ? 'administración' : 'espacio profesional' ?></span>
        </div>

        <nav class="menu" aria-label="Módulo">
            <?php foreach ($menu as $clave => $item): ?>
            <a href="<?= BASE_URL . $item['url'] ?>" class="menu-item <?= $pagina == $clave ? 'activo' : '' ?>" <?= $pagina == $clave ? 'aria-current="page"' : '' ?>>
                <?= $item['texto'] ?>
                <?php if ($clave == 'agenda'): ?>
                <span id="contadorMenu" class="contador contador-menu d-none"></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <nav class="menu menu-cuenta" aria-label="Mi cuenta">
            <a href="#" class="menu-item otra-parte">Mi perfil</a>
            <a href="<?= BASE_URL ?>/cuenta/index" class="menu-item <?= $pagina == 'cuenta' ? 'activo' : '' ?>">Cambiar contraseña</a>
            <a href="<?= BASE_URL ?>/auth/logout" class="menu-item">Cerrar sesión</a>
        </nav>
    </header>

    <!-- BARRA SUPERIOR: BÚSQUEDA, AYUDA EN CRISIS Y PERSONA -->
    <div class="barra-superior">
        <input type="search" class="buscar" placeholder="<?= $rol == 'profesional' ? 'Buscar estudiante o cita' : 'Buscar en la plataforma' ?>" aria-label="Buscar">

        <button type="button" id="btnCrisis" class="btn-crisis" aria-expanded="false" aria-controls="panelCrisis">
            Ayuda en crisis
        </button>

        <div class="persona">
            <span class="inicial"><?= htmlspecialchars(mb_substr($_SESSION['user_name'], 0, 1)) ?></span>
            <span>
                <span class="persona-nombre"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <br>
                <span class="persona-rol"><?= htmlspecialchars($_SESSION['user_cargo'] ?? '') ?></span>
            </span>
        </div>

        <div id="panelCrisis" class="panel-crisis d-none">
            <h2>Atención inmediata</h2>
            <p>Si alguien está en riesgo inmediato, llame al <strong>911</strong>.</p>
            <p>Aquí irán las líneas de apoyo y el protocolo de la universidad.</p>
        </div>
    </div>
    <?php endif; ?>

    <div id="aviso" class="aviso" role="status"></div>

    <main class="contenedor">
        <button type="button" id="btnVolver" class="btn btn-secundario btn-volver d-none"></button>
