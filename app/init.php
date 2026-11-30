<?php
declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/validation.php';

$pdo = db();
$pdo->exec('BEGIN IMMEDIATE');
try {
    if ((int) $pdo->query('PRAGMA user_version')->fetchColumn() === 0) {
        $email = strtolower(trim((string) getenv('ESTUDIO_EMAIL')));
        $password = (string) getenv('ESTUDIO_PASSWORD');
        if (!valid_email($email) || !valid_password($password)) {
            throw new RuntimeException('Configura ESTUDIO_EMAIL y una ESTUDIO_PASSWORD válida en .env.');
        }

        $pdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY,
                name TEXT NOT NULL,
                email TEXT NOT NULL COLLATE NOCASE UNIQUE,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL CHECK(role IN ('cliente', 'estudio'))
            );
            CREATE TABLE services (
                id INTEGER PRIMARY KEY,
                name TEXT NOT NULL,
                description TEXT NOT NULL,
                active INTEGER NOT NULL DEFAULT 1 CHECK(active IN (0, 1))
            );
            CREATE TABLE products (
                id INTEGER PRIMARY KEY,
                name TEXT NOT NULL,
                description TEXT NOT NULL,
                active INTEGER NOT NULL DEFAULT 1 CHECK(active IN (0, 1))
            );
        ");
        $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES ('Estudio Lumen', ?, ?, 'estudio')")
            ->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        $pdo->exec("
            INSERT INTO services (name, description) VALUES
                ('Sesión individual', 'Retrato de autor en estudio con iluminación natural y dirección personalizada.');
            INSERT INTO products (name, description) VALUES
                ('Paquete digital', 'Entrega digital de las fotografías seleccionadas.');
            PRAGMA user_version = 1;
        ");
    }
    $pdo->exec('COMMIT');
} catch (Throwable $error) {
    $pdo->exec('ROLLBACK');
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
