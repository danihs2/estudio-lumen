<?php
require __DIR__ . '/../../app/http.php';
require_role('estudio');

$title = 'Clientes del estudio';
$section = 'clientes';
$clients = db()->query("SELECT u.name, u.email, COUNT(j.id) AS jobs
    FROM users u LEFT JOIN jobs j ON j.client_id = u.id
    WHERE u.role = 'cliente' GROUP BY u.id ORDER BY u.id DESC")->fetchAll();
require __DIR__ . '/../../app/studio-header.php';
?>
<p class="eyebrow">Relaciones y colecciones</p>
<h1>Directorio de clientes</h1>
<dl class="metric-card"><dt>Clientes registrados</dt><dd><?= count($clients) ?></dd></dl>
<?php if ($clients === []): ?>
    <p class="feedback">Aún no hay clientes registrados.</p>
<?php else: ?>
    <ul class="studio-list">
        <?php foreach ($clients as $client): ?>
            <li class="studio-item">
                <div><h2><?= e($client['name']) ?></h2><p><?= e($client['email']) ?></p></div>
                <span class="state">Trabajos registrados: <?= (int) $client['jobs'] ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require __DIR__ . '/../../app/studio-footer.php'; ?>
