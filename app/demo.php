<?php
declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/validation.php';
require __DIR__ . '/gallery.php';

$email = 'demo@estudiolumen.test';
$observerEmail = 'visitante-demo@estudiolumen.test';
$password = (string) getenv('DEMO_CLIENT_PASSWORD');
if ($password !== '12345' && !valid_password($password)) {
    fwrite(STDERR, "Define DEMO_CLIENT_PASSWORD con 12345 para la muestra o una contraseña de 8 a 72 bytes.\n");
    exit(1);
}

$created = false;
$copied = [];
try {
    gallery_write(function (PDO $pdo) use ($email, $observerEmail, $password, &$created, &$copied): void {
        $insertClient = $pdo->prepare("INSERT INTO users (name, email, password_hash, role)
            VALUES (?, ?, ?, 'cliente') ON CONFLICT(email) DO NOTHING");
        $insertClient->execute(['Cliente de demostración', $email, password_hash($password, PASSWORD_DEFAULT)]);
        if ($insertClient->rowCount() === 0) {
            return;
        }
        $clientId = (int) $pdo->lastInsertId();
        $insertClient->execute(['Visitante de demostración', $observerEmail, password_hash($password, PASSWORD_DEFAULT)]);
        if ($insertClient->rowCount() === 0) {
            throw new RuntimeException("El correo $observerEmail ya está en uso. Se cancela la carga de datos demo.");
        }

        $service = 'Retrato editorial demo';
        $product = 'Paquete digital demo';
        $pdo->prepare('INSERT INTO services (name, description) VALUES (?, ?)')
            ->execute([$service, 'Sesión de retrato ficticia para la muestra de clase.']);
        $serviceId = (int) $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO products (name, description) VALUES (?, ?)')
            ->execute([$product, 'Entrega de las fotos de ejemplo seleccionadas por el cliente.']);
        $productId = (int) $pdo->lastInsertId();

        $insertJob = $pdo->prepare("INSERT INTO jobs
            (client_id, service_id, product_id, service_name, product_name, format, notes)
            VALUES (?, ?, ?, ?, ?, 'Color', ?)");
        $catalog = [$clientId, $serviceId, $productId, $service, $product];
        $insertJob->execute([...$catalog, 'Demo · Galería de ejemplo para mostrar la selección y el ZIP.']);
        $galleryId = (int) $pdo->lastInsertId();
        $insertJob->execute([...$catalog, 'Demo · Solicitud nueva para mostrar la carga y publicación.']);

        $insertPhoto = $pdo->prepare('INSERT INTO photos (job_id, original_name, path) VALUES (?, ?, ?)');
        foreach (['retrato.jpg', 'arquitectura.jpg', 'boda.jpg'] as $photo) {
            $filename = bin2hex(random_bytes(16)) . '.jpg';
            $destination = media_path('fotos', $filename);
            $copied[] = $destination;
            if (!copy(__DIR__ . '/../public/assets/' . $photo, $destination)) {
                throw new RuntimeException('No se pudo copiar una foto de demostración.');
            }
            $insertPhoto->execute([$galleryId, $photo, $filename]);
        }
        publish_gallery($galleryId);
        $created = true;
    });
} catch (Throwable $error) {
    foreach ($copied as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}

echo $created
    ? "Datos de demostración creados para $email y $observerEmail.\n"
    : "El correo $email ya existe. Se conserva la cuenta y se omite la carga.\n";
