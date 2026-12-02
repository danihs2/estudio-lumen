<?php
require __DIR__ . '/../app/http.php';
require __DIR__ . '/../app/gallery.php';

require_role('cliente');
$job = gallery_job(positive_id($_GET, 'trabajo'));
if ($job['status'] === 'Solicitado') {
    stop_page(404, 'El estudio aún no ha publicado esta galería.');
}

$path = '/galeria.php?trabajo=' . $job['id'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    try {
        confirm_selection($job['id'], $_SESSION['user']['id'], $_POST['fotos'] ?? null);
        redirect($path);
    } catch (DomainException $failure) {
        http_response_code(422);
        $error = $failure->getMessage();
        $job = gallery_job($job['id']);
    }
}

$title = 'Galería del cliente';
$photos = gallery_photos(db(), $job['id']);
$editable = $job['status'] === 'En selección';
$checkedIds = $editable && is_array($_POST['fotos'] ?? null) ? $_POST['fotos'] : [];
$selectedCount = 0;
foreach ($photos as &$photo) {
    $photo['checked'] = $editable
        ? in_array((string) $photo['id'], $checkedIds, true)
        : (bool) $photo['selected'];
    $selectedCount += (int) $photo['checked'];
}
unset($photo);
require __DIR__ . '/../app/header.php';
?>
<section class="wrap phase-page">
    <a class="editorial-link phase-back" href="/mis-trabajos.php">← Mis trabajos</a>
    <?php if ($editable): ?><form method="post" data-gallery-form><?php csrf_field(); ?><?php endif; ?>
    <div class="gallery-heading phase-heading">
        <div>
            <span class="state" data-state="<?= e($job['status']) ?>"><?= e($job['status']) ?></span>
            <span class="eyebrow"><?= e(job_folio($job['id'])) ?></span>
            <h1><?= e($job['service_name']) ?></h1>
        </div>
        <div class="gallery-actions">
            <div class="gallery-count">
                <p aria-live="polite"><strong data-selection-count><?= $selectedCount ?></strong> de <?= count($photos) ?> fotos seleccionadas</p>
                <progress data-selection-progress value="<?= $selectedCount ?>" max="<?= max(1, count($photos)) ?>" aria-label="Fotos seleccionadas"></progress>
            </div>
            <?php if ($editable): ?>
                <button class="button" type="submit">Confirmar selección</button>
            <?php elseif ($job['status'] === 'Listo'): ?>
                <a class="button" href="/descargar.php?trabajo=<?= (int) $job['id'] ?>">Descargar ZIP</a>
            <?php endif; ?>
        </div>
    </div>
    <p class="gallery-note"><?= $editable
        ? 'Marca las fotos que quieres recibir. Al confirmar, la selección queda cerrada.'
        : 'Tu selección quedó guardada. Las fotos elegidas aparecen marcadas.' ?></p>
    <?php if ($error !== ''): ?><p class="feedback error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <div class="photo-grid">
        <?php foreach ($photos as $photo): ?>
            <?php require __DIR__ . '/../app/photo-card.php'; ?>
        <?php endforeach; ?>
    </div>
    <?php if ($editable): ?></form><?php endif; ?>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
