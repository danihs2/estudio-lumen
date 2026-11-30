<?php
require __DIR__ . '/../../app/http.php';
require_role('estudio');

$section = 'servicios';
$title = 'Servicios del estudio';
require __DIR__ . '/../../app/studio-catalog.php';
