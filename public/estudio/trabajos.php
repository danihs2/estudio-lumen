<?php
require __DIR__ . '/../../app/http.php';

require_role('estudio');
$title = 'Panel del estudio';
$message = 'La gestión de trabajos estará disponible en la fase 2.';
$action = '/';
$actionLabel = 'Volver al inicio';
require __DIR__ . '/../../app/notice.php';
