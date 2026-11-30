<?php
require __DIR__ . '/../../app/http.php';

require_role('estudio');
$title = 'Trabajos del estudio';
$section = 'trabajos';
$studioView = true;
$jobs = db()->query('SELECT j.*, u.name AS client_name, u.email AS client_email
    FROM jobs j JOIN users u ON u.id = j.client_id ORDER BY j.id DESC')->fetchAll();
require __DIR__ . '/../../app/studio-header.php';
?>
<p class="eyebrow">Catálogo de sesiones</p>
<h1>Gestión de trabajos</h1>
<p class="phase-intro">Consulta las solicitudes registradas en el estudio.</p>
<dl class="metric-card"><dt>Total de trabajos</dt><dd><?= count($jobs) ?></dd></dl>
<?php require __DIR__ . '/../../app/job-list.php'; ?>
<?php require __DIR__ . '/../../app/studio-footer.php'; ?>
