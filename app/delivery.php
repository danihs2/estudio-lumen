<?php
declare(strict_types=1);

function generate_delivery(int $jobId): void
{
    $pdo = db();
    $job = gallery_job($jobId);
    if ($job['status'] !== 'Selección confirmada') {
        throw new DomainException('La entrega requiere una selección confirmada.');
    }
    $photos = array_filter(gallery_photos($pdo, $jobId), fn ($photo) => (bool) $photo['selected']);
    if ($photos === []) {
        throw new DomainException('El trabajo no tiene fotos seleccionadas.');
    }

    $name = bin2hex(random_bytes(16)) . '.zip';
    $target = media_path('entregas', $name);
    $directory = dirname($target);
    $temp = is_dir($directory) && is_writable($directory) ? tempnam($directory, 'lumen-') : false;
    if ($temp === false) {
        throw new RuntimeException('El directorio de entregas no está disponible.');
    }
    $installed = false;
    $saved = false;
    try {
        $zip = new ZipArchive();
        if ($zip->open($temp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('No se pudo abrir el ZIP temporal.');
        }
        $used = [];
        try {
            foreach ($photos as $photo) {
                $file = media_path('fotos', $photo['path']);
                $stem = preg_replace('/[^\p{L}\p{N}._ -]+/u', '_', pathinfo($photo['original_name'], PATHINFO_FILENAME));
                $stem = trim($stem ?? '', '. -') ?: 'Foto';
                if (preg_match('/^(CON|PRN|AUX|NUL|COM[1-9]|LPT[1-9])(?:\.|$)/i', $stem)) {
                    $stem = 'Foto-' . $stem;
                }
                $ext = pathinfo($photo['path'], PATHINFO_EXTENSION);
                $entry = $stem . '.' . $ext;
                for ($suffix = 2; isset($used[mb_strtolower($entry, 'UTF-8')]); ++$suffix) {
                    $entry = $stem . ' (' . $suffix . ').' . $ext;
                }
                $used[mb_strtolower($entry, 'UTF-8')] = true;
                if (!is_readable($file) || !$zip->addFile($file, $entry) || !$zip->setCompressionName($entry, ZipArchive::CM_STORE)) {
                    throw new RuntimeException('No se pudo incorporar una foto seleccionada.');
                }
            }
        } finally {
            $closed = $zip->close();
        }
        if (!$closed || filesize($temp) === 0 || !rename($temp, $target)) {
            throw new RuntimeException('No se pudo guardar el ZIP.');
        }
        $installed = true;

        $update = $pdo->prepare("UPDATE jobs SET status = 'Listo', zip_path = ?
            WHERE id = ? AND status = 'Selección confirmada'");
        $update->execute([$name, $jobId]);
        if ($update->rowCount() !== 1) {
            throw new DomainException('Ya se generó una entrega para este trabajo.');
        }
        $saved = true;
    } finally {
        if (is_file($temp)) {
            unlink($temp);
        }
        if ($installed && !$saved) {
            unlink($target);
        }
    }
}
