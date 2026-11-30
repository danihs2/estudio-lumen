<?php
require __DIR__ . '/../app/http.php';

$continue = request_query(['continuar' => 'solicitud', 'servicio' => $_GET['servicio'] ?? null]);
require_role('cliente', '/login.php' . $continue);

$title = 'Nueva solicitud';
$message = 'El formulario de solicitudes estará disponible en la fase 2.';
if (array_key_exists('servicio', $_GET)) {
    $id = service_id($_GET);
    if ($id === false) {
        stop_page(404, 'El servicio elegido ya no está disponible.');
    }
    $service = db()->prepare('SELECT name FROM services WHERE id = ? AND active = 1');
    $service->execute([$id]);
    $name = $service->fetchColumn();
    if ($name === false) {
        stop_page(404, 'El servicio elegido ya no está disponible.');
    }
    $message = 'Elegiste ' . $name . '. ' . $message;
}
$action = '/servicios.php';
$actionLabel = 'Volver a servicios';
require __DIR__ . '/../app/notice.php';
