<?php
declare(strict_types=1);

const PHOTO_LIMIT = 100;
const UPLOAD_LIMIT = 10;
const PHOTO_BYTES = 10 * 1024 * 1024;

function job_folio(int $id): string
{
    return 'LUM-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
}

function gallery_job(int|false $id): array
{
    $query = db()->prepare('SELECT j.*, u.name AS client_name, u.email AS client_email
        FROM jobs j JOIN users u ON u.id = j.client_id WHERE j.id = ?');
    $query->execute([$id ?: 0]);
    $job = $query->fetch();
    $viewer = $_SESSION['user'];
    if (!$job || ($viewer['role'] === 'cliente' && $job['client_id'] !== $viewer['id'])) {
        stop_page(404, 'Este trabajo no está disponible para tu cuenta.');
    }
    return $job;
}

function gallery_photos(PDO $pdo, int $jobId): array
{
    $query = $pdo->prepare('SELECT p.*, s.photo_id IS NOT NULL AS selected FROM photos p
        LEFT JOIN selections s ON s.job_id = p.job_id AND s.photo_id = p.id
        WHERE p.job_id = ? ORDER BY p.id');
    $query->execute([$jobId]);
    return $query->fetchAll();
}

function media_path(string $directory, string $name): string
{
    return dirname(__DIR__) . '/storage/' . $directory . '/' . $name;
}

function gallery_write(callable $write): void
{
    $pdo = db();
    $pdo->exec('BEGIN IMMEDIATE');
    try {
        $write($pdo);
        $pdo->exec('COMMIT');
    } catch (Throwable $error) {
        $pdo->exec('ROLLBACK');
        throw $error;
    }
}

function gallery_uploads(array $files): array
{
    if (!is_array($files['name'] ?? null) || count($files['name']) < 1 || count($files['name']) > UPLOAD_LIMIT) {
        throw new DomainException('Elige entre 1 y 10 fotos JPG o PNG por carga.');
    }

    $uploads = [];
    $fileinfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($files['name'] as $index => $name) {
        $tmp = $files['tmp_name'][$index] ?? null;
        $size = $files['size'][$index] ?? 0;
        if (($files['error'][$index] ?? null) !== UPLOAD_ERR_OK || !is_string($tmp)
            || !is_uploaded_file($tmp) || !is_int($size) || $size < 1 || $size > PHOTO_BYTES) {
            throw new DomainException('Cada foto debe cargarse completa y pesar como máximo 10 MB.');
        }
        $mime = $fileinfo->file($tmp);
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => null,
        };
        if ($ext === null || (@getimagesize($tmp)['mime'] ?? null) !== $mime) {
            throw new DomainException('Solo se aceptan fotos JPG o PNG válidas.');
        }

        $original = basename(str_replace('\\', '/', is_string($name) ? $name : ''));
        if ($original === '' || strlen($original) > 180 || !valid_text($original, 180)) {
            $original = 'Foto.' . $ext;
        }
        $uploads[] = [$original, $tmp, bin2hex(random_bytes(16)) . '.' . $ext];
    }
    return $uploads;
}

function upload_gallery(int $jobId, array $files): void
{
    $uploads = gallery_uploads($files);
    $moved = [];
    try {
        gallery_write(function (PDO $pdo) use ($jobId, $uploads, &$moved): void {
            $query = $pdo->prepare("SELECT (SELECT COUNT(*) FROM photos WHERE job_id = jobs.id)
                FROM jobs WHERE id = ? AND status = 'Solicitado'");
            $query->execute([$jobId]);
            $count = $query->fetchColumn();
            if ($count === false) {
                throw new DomainException('La galería ya fue publicada.');
            }
            if ($count + count($uploads) > PHOTO_LIMIT) {
                throw new DomainException('Cada galería admite hasta 100 fotos.');
            }

            $insert = $pdo->prepare('INSERT INTO photos (job_id, original_name, path) VALUES (?, ?, ?)');
            foreach ($uploads as [$original, $tmp, $name]) {
                $destination = media_path('fotos', $name);
                if (!move_uploaded_file($tmp, $destination)) {
                    throw new RuntimeException('No se pudo almacenar la foto.');
                }
                $moved[] = $destination;
                $insert->execute([$jobId, $original, $name]);
            }
        });
    } catch (Throwable $error) {
        foreach ($moved as $file) {
            unlink($file);
        }
        throw $error;
    }
}

function publish_gallery(int $jobId): void
{
    $query = db()->prepare("UPDATE jobs SET status = 'En selección'
        WHERE id = ? AND status = 'Solicitado' AND EXISTS (SELECT 1 FROM photos WHERE job_id = jobs.id)");
    $query->execute([$jobId]);
    if ($query->rowCount() !== 1) {
        throw new DomainException('Agrega al menos una foto a una galería en borrador para publicarla.');
    }
}

function confirm_selection(int $jobId, int $clientId, mixed $submitted): void
{
    if (!is_array($submitted) || $submitted === [] || count($submitted) > PHOTO_LIMIT) {
        throw new DomainException('Selecciona al menos una foto de esta galería.');
    }
    $ids = [];
    foreach ($submitted as $value) {
        $id = positive_id(['id' => $value], 'id');
        if ($id === false) {
            throw new DomainException('La selección contiene una foto inválida.');
        }
        $ids[$id] = $id;
    }

    gallery_write(function (PDO $pdo) use ($jobId, $clientId, $ids): void {
        $update = $pdo->prepare("UPDATE jobs SET status = 'Selección confirmada'
            WHERE id = ? AND client_id = ? AND status = 'En selección'");
        $update->execute([$jobId, $clientId]);
        if ($update->rowCount() !== 1) {
            throw new DomainException('La selección de este trabajo ya está cerrada.');
        }
        if (array_diff($ids, array_column(gallery_photos($pdo, $jobId), 'id')) !== []) {
            throw new DomainException('Todas las fotos seleccionadas deben pertenecer a esta galería.');
        }
        $insert = $pdo->prepare('INSERT INTO selections (job_id, photo_id) VALUES (?, ?)');
        foreach ($ids as $id) {
            $insert->execute([$jobId, $id]);
        }
    });
}
