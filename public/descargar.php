<?php
require __DIR__ . '/../app/http.php';
require __DIR__ . '/../app/gallery.php';
require __DIR__ . '/../app/private-file.php';

require_role('cliente');
$job = gallery_job(positive_id($_GET, 'trabajo'));
if ($job['status'] !== 'Listo' || $job['zip_path'] === null) {
    stop_page(404, 'La entrega aún no está disponible.');
}
send_private_file(media_path('entregas', $job['zip_path']), 'application/zip', 'Estudio-Lumen-' . job_folio($job['id']) . '.zip');
