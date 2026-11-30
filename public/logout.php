<?php
require __DIR__ . '/../app/http.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    stop_page(405, 'Usa el botón Cerrar sesión para salir de tu cuenta.');
}
require_csrf();
$_SESSION = [];
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => '/',
    'secure' => getenv('SESSION_SECURE') === '1',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_destroy();
redirect('/');
