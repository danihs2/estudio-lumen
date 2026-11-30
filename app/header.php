<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Estudio Lumen</title>
    <link rel="stylesheet" href="/assets/lumen.css">
    <script src="/assets/lumen.js" defer></script>
</head>
<body>
<a class="skip-link" href="#contenido">Ir al contenido</a>
<header class="site-header">
    <div class="wrap site-header-inner">
        <a class="brand" href="/">
            <img src="/assets/logo.jpg" alt="" width="56" height="36">
            <span>Estudio Lumen <small>Fotografía de autor</small></span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="/"<?= $title === 'Inicio' ? ' aria-current="page"' : '' ?>>Inicio</a>
            <a href="/servicios.php"<?= $title === 'Servicios' ? ' aria-current="page"' : '' ?>>Servicios</a>
            <?php if (($_SESSION['user']['role'] ?? null) !== 'estudio'): ?>
                <a href="/solicitud.php"<?= $title === 'Nueva solicitud' ? ' aria-current="page"' : '' ?>>Nueva solicitud</a>
            <?php endif; ?>
            <?php if (($_SESSION['user']['role'] ?? null) === 'cliente'): ?>
                <a href="/mis-trabajos.php"<?= $title === 'Mis trabajos' ? ' aria-current="page"' : '' ?>>Mis trabajos</a>
            <?php endif; ?>
        </nav>
        <div class="account">
            <?php if (($_SESSION['user']['role'] ?? null) !== 'cliente'): ?>
                <a class="studio-link" href="/estudio/trabajos.php">Panel del estudio</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['user'])): ?>
                <form method="post" action="/logout.php">
                    <?php csrf_field(); ?>
                    <button class="text-button" type="submit">Cerrar sesión</button>
                </form>
            <?php else: ?>
                <a class="account-link" href="/login.php"><span class="account-icon" aria-hidden="true"></span> Mi cuenta</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main id="contenido">
