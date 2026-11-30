<?php
require __DIR__ . '/../../app/http.php';
require_role('estudio');

$section = 'productos';
$title = 'Productos del estudio';
require __DIR__ . '/../../app/studio-catalog.php';
