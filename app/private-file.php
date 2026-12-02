<?php
declare(strict_types=1);

function send_private_file(string $file, string $mime, ?string $download = null): never
{
    $stream = is_file($file) ? @fopen($file, 'rb') : false;
    if ($stream === false) {
        stop_page(404, 'El archivo no está disponible.');
    }
    $size = fstat($stream)['size'];
    session_write_close();
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . $size);
    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');
    if ($download !== null) {
        header('Content-Disposition: attachment; filename="' . $download . '"');
    }
    fpassthru($stream);
    fclose($stream);
    exit;
}
