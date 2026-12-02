<?php
require __DIR__ . '/../app/http.php';
require __DIR__ . '/../app/gallery.php';
require __DIR__ . '/../app/private-file.php';

if (!isset($_SESSION['user'])) {
    redirect('/login.php');
}
$query = db()->prepare('SELECT job_id, path FROM photos WHERE id = ?');
$query->execute([positive_id($_GET, 'id') ?: 0]);
$photo = $query->fetch();
if (!$photo) {
    stop_page(404, 'La foto no está disponible.');
}
$job = gallery_job($photo['job_id']);
if ($_SESSION['user']['role'] === 'cliente' && $job['status'] === 'Solicitado') {
    stop_page(404, 'La foto no está disponible.');
}
$mime = str_ends_with($photo['path'], '.png') ? 'image/png' : 'image/jpeg';
send_private_file(media_path('fotos', $photo['path']), $mime);
