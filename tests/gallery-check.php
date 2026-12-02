<?php
declare(strict_types=1);

$detail = '/estudio/trabajo.php?id=' . $jobId;
$gallery = '/galeria.php?trabajo=' . $jobId;
$download = '/descargar.php?trabajo=' . $jobId;
check(request($gallery)[0] === 404 && request($detail)[0] === 403, 'El segundo cliente no ve la galería ni el detalle');
$cookie = '';
$client['csrf'] = request('/login.php')[3];
check(request('/login.php', $client)[0] === 303, 'El propietario vuelve a iniciar sesión');
$ownerCookie = $cookie;
check(request($gallery)[0] === 404 && request($download)[0] === 404, 'El propietario no ve fotos ni entrega antes de publicar');

$cookie = $studioCookie;
$token = request($detail)[3];
$action = ['csrf' => $token];
check(request($detail, ['accion' => 'publicar'] + $action)[0] === 422, 'No se publica una galería vacía');
check(request($detail, ['accion' => 'entregar'] + $action)[0] === 422, 'Sin selección no se genera entrega');
$jpg = file_get_contents(__DIR__ . '/../public/assets/retrato.jpg');
$secondJpg = file_get_contents(__DIR__ . '/../public/assets/boda.jpg');
$png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aFHsAAAAASUVORK5CYII=', true);
$upload = ['accion' => 'cargar'] + $action;
check(request($detail, $upload, [['ok.jpg', $jpg], ['invalida.jpg', 'Esto no es una foto']])[0] === 422, 'Se rechaza el lote con un archivo inválido');
check(!str_contains(request($detail)[2], '/foto.php?id='), 'Un lote inválido no guarda fotos parciales');
check(request($detail, $upload, [['grande.jpg', $jpg . str_repeat('x', 10 * 1024 * 1024)]])[0] === 422, 'Se rechaza la foto de más de 10 MB');
check(request($detail, $upload, [['mismo.jpg', $jpg], ['mismo.jpg', $secondJpg], ['tercera.png', $png]])[1] === $detail, 'Se cargan tres fotos JPG y PNG');
preg_match_all('~/foto\.php\?id=(\d+)~', request($detail)[2], $matches);
$ids = array_values(array_unique($matches[1]));
check(count($ids) === 3, 'Las tres fotos tienen identificadores distintos');
$photo = '/foto.php?id=' . $ids[0];
$cookie = $ownerCookie;
check(request($photo)[0] === 404, 'La foto de borrador exige publicación');

$cookie = $studioCookie;
check(request($detail, ['accion' => 'publicar'] + $action)[1] === $detail, 'Se publica la galería');
check(request($detail, $upload, [['otra.jpg', $jpg]])[0] === 422, 'La galería publicada no admite nuevas fotos');
$cookie = $ownerCookie;
[$status, , $html, $token] = request($gallery);
check($status === 200 && substr_count($html, 'name="fotos[]"') === 3, 'El propietario ve las tres fotos');
check(request($photo)[2] === $jpg && request('/foto.php?id=' . $ids[2])[2] === $png, 'Se sirven los archivos originales JPG y PNG');
check(request($gallery, ['csrf' => $token])[0] === 422, 'No se confirma una selección vacía');
check(request($gallery, ['csrf' => $token, 'fotos' => [$ids[0], (string) PHP_INT_MAX]])[0] === 422, 'Se rechazan identificadores ajenos');
check(request($gallery, ['fotos' => [$ids[0]]])[0] === 403, 'La confirmación exige CSRF');
check(request($gallery, ['csrf' => $token, 'fotos' => [$ids[0], $ids[1], $ids[0]]])[1] === $gallery, 'El propietario confirma dos fotos únicas');
check(request($gallery, ['csrf' => $token, 'fotos' => [$ids[2]]])[0] === 422, 'La confirmación queda cerrada');
check(request($download)[0] === 404, 'El ZIP solo está disponible en estado Listo');

$cookie = $studioCookie;
check(str_contains(request($detail)[2], 'Fotos elegidas · 2'), 'El estudio ve las dos fotos elegidas');
$dir = $argv[2] ?? null;
if ($dir !== null) {
    $dir = realpath($dir);
    check($dir !== false && basename($dir) === 'entregas' && is_dir($dir), 'Indica el directorio entregas de una instalación aislada');
    check(!file_exists($dir . '.qa') && rename($dir, $dir . '.qa'), 'Se simula un fallo de almacenamiento');
    try {
        check(request($detail, ['accion' => 'entregar'] + $action)[0] === 500, 'El fallo de almacenamiento se informa');
        $state = request($detail)[2];
        check(str_contains($state, 'Selección confirmada') && str_contains($state, 'Generar entrega'), 'El fallo conserva la selección y permite reintentar');
    } finally {
        check(rename($dir . '.qa', $dir), 'Se restaura el directorio de entregas');
    }
}
check(request($detail, ['accion' => 'entregar'] + $action)[1] === $detail, 'Se genera el ZIP');
check(request($detail, ['accion' => 'entregar'] + $action)[0] === 422, 'Un trabajo listo no genera otra entrega');
$cookie = $ownerCookie;
check(str_contains(request('/mis-trabajos.php')[2], $download), 'Mis trabajos enlaza el ZIP');
[$status, , $bytes] = request($download);
check($status === 200, 'El propietario puede descargar la entrega');
$temp = tempnam(sys_get_temp_dir(), 'lumen-qa-');
$zip = new ZipArchive();
try {
    check(file_put_contents($temp, $bytes) === strlen($bytes), 'Se guarda el ZIP temporal de prueba');
    check($zip->open($temp) === true, 'La entrega es un ZIP válido');
    try {
        check($zip->numFiles === 2 && $zip->getFromName('mismo.jpg') === $jpg
            && $zip->getFromName('mismo (2).jpg') === $secondJpg, 'El ZIP conserva el contenido de las dos elegidas sin duplicados');
    } finally {
        $zip->close();
    }
} finally {
    unlink($temp);
}
$cookie = $otherCookie;
foreach ([$gallery, $photo, $download] as $privateRoute) {
    check(request($privateRoute)[0] === 404, "El segundo cliente no puede abrir $privateRoute");
}
$cookie = '';
foreach ([$gallery, $photo, $download] as $privateRoute) {
    check(request($privateRoute)[1] === '/login.php', "Un visitante debe iniciar sesión para abrir $privateRoute");
}
