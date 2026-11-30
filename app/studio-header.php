<?php require __DIR__ . '/header.php'; ?>
<div class="wrap phase-page studio-layout">
    <aside class="studio-sidebar">
        <p class="eyebrow">Panel del estudio</p>
        <nav aria-label="Secciones del estudio">
            <?php foreach ([
                'trabajos' => 'Trabajos',
                'clientes' => 'Clientes',
                'servicios' => 'Servicios',
                'productos' => 'Productos',
            ] as $key => $label): ?>
                <a href="/estudio/<?= e($key) ?>.php"<?= $section === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <section class="studio-content">
