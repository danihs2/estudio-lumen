<?php
require __DIR__ . '/../../app/http.php';
require __DIR__ . '/../../app/gallery.php';
require __DIR__ . '/../../app/delivery.php';

require_role('estudio');
$job = gallery_job(positive_id($_GET, 'id'));
$path = '/estudio/trabajo.php?id=' . $job['id'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 105 * 1024 * 1024) {
        http_response_code(413);
        $error = 'La carga supera el límite. Envía hasta 10 fotos de 10 MB por vez.';
    } else {
        require_csrf();
        $action = field($_POST, 'accion');
        try {
            match ($action) {
                'cargar' => upload_gallery($job['id'], $_FILES['fotos'] ?? []),
                'publicar' => publish_gallery($job['id']),
                'entregar' => generate_delivery($job['id']),
                default => throw new DomainException('La acción indicada no está disponible.'),
            };
            $_SESSION['gallery_saved'] = $job['id'];
            redirect($path);
        } catch (DomainException $failure) {
            http_response_code(422);
            $error = $failure->getMessage();
        } catch (Throwable $failure) {
            error_log($failure->getMessage());
            http_response_code(500);
            $error = $action === 'entregar'
                ? 'No se pudo guardar la entrega. Puedes volver a intentarlo.'
                : 'No se pudo completar la operación. Vuelve a intentarlo.';
        }
    }
    $job = gallery_job($job['id']);
}

$section = 'trabajos';
$title = 'Detalle del trabajo';
$saved = ($_SESSION['gallery_saved'] ?? null) === $job['id'];
unset($_SESSION['gallery_saved']);
$photos = gallery_photos(db(), $job['id']);
$draft = $job['status'] === 'Solicitado';
$confirmed = in_array($job['status'], ['Selección confirmada', 'Listo'], true);
$shown = $confirmed ? array_filter($photos, fn ($photo) => (bool) $photo['selected']) : $photos;
$editable = false;
require __DIR__ . '/../../app/studio-header.php';
?>
<a class="editorial-link phase-back" href="/estudio/trabajos.php">← Trabajos</a>
<div class="phase-heading">
    <div>
        <p class="eyebrow"><?= e(job_folio($job['id'])) ?></p>
        <h1><?= e($job['service_name']) ?></h1>
    </div>
    <span class="state" data-state="<?= e($job['status']) ?>"><?= e($job['status']) ?></span>
</div>
<?php if ($error !== ''): ?><p class="feedback error" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if ($saved): ?><p class="feedback" role="status">Cambios guardados.</p><?php endif; ?>
<div class="job-detail">
    <section class="catalog-form">
        <h2>Ficha de producción</h2>
        <dl class="job-facts">
            <div><dt>Cliente</dt><dd><?= e($job['client_name']) ?><p><?= e($job['client_email']) ?></p></dd></div>
            <div><dt>Producto</dt><dd><?= e($job['product_name']) ?></dd></div>
            <div><dt>Formato</dt><dd><?= e($job['format']) ?></dd></div>
            <div><dt>Indicaciones</dt><dd><?= $job['notes'] === '' ? 'Sin indicaciones' : e($job['notes']) ?></dd></div>
        </dl>
    </section>
    <div class="job-gallery">
        <?php if ($draft): ?>
            <section class="catalog-form">
                <h2>Cargar fotos</h2>
                <form method="post" enctype="multipart/form-data">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="accion" value="cargar">
                    <div class="field upload-zone">
                        <label for="fotos">Fotos de la galería</label>
                        <input type="file" id="fotos" name="fotos[]" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple required aria-describedby="limites">
                        <p id="limites">JPG o PNG. Hasta 10 fotos por carga, 10 MB por foto y 100 fotos por galería.</p>
                    </div>
                    <div class="actions"><button type="submit" class="button">Cargar fotos</button></div>
                </form>
                <?php if ($photos !== []): ?>
                    <form method="post">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="accion" value="publicar">
                        <p>Al publicar, el cliente podrá ver las fotos y hacer su selección.</p>
                        <div class="actions"><button type="submit" class="button">Publicar galería</button></div>
                    </form>
                <?php endif; ?>
            </section>
        <?php endif; ?>
        <section class="catalog-form">
            <h2><?= $confirmed ? 'Fotos elegidas' : 'Fotos de la galería' ?> · <?= count($shown) ?></h2>
            <?php if ($shown === []): ?>
                <p>Agrega al menos una foto para publicar la galería.</p>
            <?php else: ?>
                <div class="photo-grid studio-photo-grid">
                    <?php foreach ($shown as $photo): ?>
                        <?php $photo['checked'] = (bool) $photo['selected']; ?>
                        <?php require __DIR__ . '/../../app/photo-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($job['status'] === 'Selección confirmada'): ?>
                <form method="post">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="accion" value="entregar">
                    <p>El ZIP incluirá las fotos elegidas por el cliente.</p>
                    <div class="actions"><button type="submit" class="button">Generar entrega</button></div>
                </form>
            <?php elseif ($job['status'] === 'Listo'): ?>
                <p class="feedback">El ZIP ya está disponible para el cliente en Mis trabajos.</p>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require __DIR__ . '/../../app/studio-footer.php'; ?>
