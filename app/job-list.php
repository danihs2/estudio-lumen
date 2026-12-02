<?php if ($jobs === []): ?>
    <p class="feedback"><?= $studioView ? 'Aún no hay solicitudes registradas.' : 'Aún no tienes trabajos registrados.' ?></p>
<?php else: ?>
    <div class="job-list<?= $studioView ? ' studio-jobs' : '' ?>">
        <?php foreach ($jobs as $job):
            $date = (new DateTimeImmutable($job['created_at'], new DateTimeZone('UTC')));
            $folio = 'LUM-' . str_pad((string) $job['id'], 4, '0', STR_PAD_LEFT);
        ?>
        <article class="job-row">
                <div>
                    <p class="eyebrow"><?= e($folio) ?></p>
                    <h2><?= e($job['service_name']) ?></h2>
                    <p><?= e($job['product_name']) ?> · <?= e($job['format']) ?></p>
                </div>
                <?php if ($studioView): ?>
                    <div><strong><?= e($job['client_name']) ?></strong><p><?= e($job['client_email']) ?></p></div>
                <?php endif; ?>
                <div>
                    <span class="eyebrow">Fecha de solicitud</span><br>
                    <time datetime="<?= e($date->format(DATE_ATOM)) ?>"><?= e($date->setTimezone(new DateTimeZone('America/Mexico_City'))->format('d/m/Y')) ?></time>
                </div>
                <div><span class="state" data-state="<?= e($job['status']) ?>"><?= e($job['status']) ?></span></div>
                <?php if ($studioView && $job['notes'] !== ''): ?>
                    <div class="job-notes"><strong>Indicaciones</strong><p><?= e($job['notes']) ?></p></div>
                <?php endif; ?>
                <?php if ($studioView || $job['status'] !== 'Solicitado'): ?>
                    <div class="job-actions actions">
                        <?php if ($studioView): ?>
                            <a class="button muted" href="/estudio/trabajo.php?id=<?= (int) $job['id'] ?>">Abrir detalle</a>
                        <?php else: ?>
                            <a class="button<?= $job['status'] === 'Listo' ? ' muted' : '' ?>" href="/galeria.php?trabajo=<?= (int) $job['id'] ?>"><?= $job['status'] === 'En selección' ? 'Elegir fotos' : 'Ver galería' ?></a>
                            <?php if ($job['status'] === 'Listo'): ?>
                                <a class="button" href="/descargar.php?trabajo=<?= (int) $job['id'] ?>">Descargar ZIP</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
