<?php
require __DIR__ . '/../app/http.php';
require_role('cliente');

$title = 'Mis trabajos';
$studioView = false;
$query = db()->prepare('SELECT id, service_name, product_name, format, status, created_at FROM jobs WHERE client_id = ? ORDER BY id DESC');
$query->execute([$_SESSION['user']['id']]);
$jobs = $query->fetchAll();
$saved = $_SESSION['job_saved'] ?? false;
unset($_SESSION['job_saved']);

require __DIR__ . '/../app/header.php';
?>
<section class="wrap phase-page">
    <p class="eyebrow">Portal privado de cliente</p>
    <div class="phase-heading">
        <div><h1>Mis trabajos y sesiones</h1><p class="phase-intro">Consulta el estado de tus solicitudes.</p></div>
        <a class="button" href="/solicitud.php">Nueva solicitud</a>
    </div>
    <?php if ($saved): ?><p class="feedback" role="status">Tu solicitud se registró correctamente.</p><?php endif; ?>
    <?php require __DIR__ . '/../app/job-list.php'; ?>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
