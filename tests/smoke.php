<?php
declare(strict_types=1);

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function request(string $path, ?array $form = null, array $files = []): array
{
    global $base, $cookie;
    $headers = $cookie === '' ? [] : ['Cookie: ' . $cookie];
    $body = http_build_query($form ?? []);
    if ($files !== []) {
        $boundary = bin2hex(random_bytes(16));
        $headers[] = 'Content-Type: multipart/form-data; boundary=' . $boundary;
        $body = '';
        foreach ($form as $name => $value) {
            $body .= "--$boundary\r\nContent-Disposition: form-data; name=\"$name\"\r\n\r\n$value\r\n";
        }
        foreach ($files as [$name, $bytes]) {
            $body .= "--$boundary\r\nContent-Disposition: form-data; name=\"fotos[]\"; filename=\"$name\"\r\n"
                . "Content-Type: application/octet-stream\r\n\r\n$bytes\r\n";
        }
        $body .= "--$boundary--\r\n";
    } elseif ($form !== null) {
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
    }
    $context = stream_context_create(['http' => [
        'method' => $form === null ? 'GET' : 'POST',
        'header' => $headers,
        'content' => $body,
        'follow_location' => 0,
        'ignore_errors' => true,
        'timeout' => 5,
    ]]);
    $html = file_get_contents($base . $path, false, $context);
    check($html !== false, "No se pudo abrir $path");
    $status = (int) explode(' ', $http_response_header[0])[1];
    $location = '';
    foreach ($http_response_header as $header) {
        if (preg_match('/^Set-Cookie: ([^;]+)/i', $header, $match)) {
            $cookie = $match[1];
        }
        if (str_starts_with(strtolower($header), 'location: ')) {
            $location = substr($header, 10);
        }
    }
    preg_match('/name="csrf" value="([a-f0-9]{64})"/', $html, $match);
    return [$status, $location, $html, $match[1] ?? ''];
}

$base = rtrim($argv[1] ?? 'http://127.0.0.1:8080', '/');
$studioEmail = getenv('ESTUDIO_EMAIL');
$studioPassword = getenv('ESTUDIO_PASSWORD');
check((bool) $studioEmail && (bool) $studioPassword, 'Define las credenciales del estudio de prueba.');
$cookie = '';
$client = [
    'nombre' => 'Cliente de prueba',
    'correo' => 'cliente-' . bin2hex(random_bytes(5)) . '@example.com',
    'password' => 'Cliente-seguro-927!',
    'confirmacion' => 'Cliente-seguro-927!',
    'role' => 'estudio',
];

check(request('/')[0] === 200, 'Inicio público');
[$status, , $catalog] = request('/servicios.php');
check($status === 200 && str_contains($catalog, 'Sesión individual'), 'Servicio precargado');
check(request('/storage/db.sqlite')[0] === 404 && request('/app/db.php')[0] === 404, 'Almacenamiento y código privados');
$target = '/solicitud.php?servicio=1';
$login = '/login.php?continuar=solicitud&servicio=1';
check(request($target)[1] === $login, 'Solicitar requiere sesión y conserva el servicio');
check(request('/estudio/trabajos.php')[1] === '/login.php', 'Panel privado para visitantes');
$register = '/registro.php?continuar=solicitud&servicio=1';
check(request($register, $client)[0] === 403, 'Registro con CSRF obligatorio');
$client['csrf'] = request($register)[3];
check(request($register, $client)[1] === $login, 'Registro conserva el servicio');
check(request($register, $client)[0] === 422, 'El correo duplicado se rechaza');
$client['csrf'] = request($login)[3];
check(request($login, ['csrf' => $client['csrf'], 'correo' => $client['correo'], 'password' => 'incorrecta'])[0] === 422, 'Credenciales incorrectas rechazadas');
$oldCookie = $cookie;
check(request($login, $client)[1] === $target && $oldCookie !== $cookie, 'Inicio de sesión y regeneración de ID');
[$status, , $notice, $token] = request($target);
check($status === 200 && str_contains($notice, '<dd data-summary-for="servicio">Sesión individual</dd>'), 'La solicitud conserva la selección');
check(request('/estudio/trabajos.php')[0] === 403, 'El cliente no accede al panel, incluso si envió un rol al registrarse');
$job = ['csrf' => $token, 'servicio' => '1', 'producto' => '1', 'formato' => 'Color', 'indicaciones' => '<em>Prueba aislada</em>'];
check(request($target, array_diff_key($job, ['csrf' => true]))[0] === 403, 'La solicitud requiere CSRF');
check(request($target, ['formato' => 'Digital'] + $job)[0] === 422, 'Formato inválido rechazado');
check(request($target, $job)[1] === '/mis-trabajos.php', 'La solicitud válida redirige a Mis trabajos');
[$status, , $work, $token] = request('/mis-trabajos.php');
preg_match('/LUM-\d+/', $work, $folio);
check($status === 200 && isset($folio[0]) && str_contains($work, 'Paquete digital') && str_contains($work, 'Solicitado'), 'El cliente ve su solicitud');
check(request('/logout.php')[0] === 405 && request('/logout.php', [])[0] === 403, 'Cierre de sesión solo por POST con CSRF');
$oldCookie = $cookie;
check(request('/logout.php', ['csrf' => $token])[1] === '/', 'Cierre de sesión');
$cookie = $oldCookie;
check(request($target)[1] === $login, 'La sesión anterior queda invalidada');

$studio = ['correo' => $studioEmail, 'password' => $studioPassword, 'csrf' => request('/login.php')[3]];
check(request('/login.php', $studio)[1] === '/estudio/trabajos.php', 'Acceso inicial del estudio');
check(request('/estudio/trabajos.php')[0] === 200 && request($target)[0] === 403, 'El estudio accede únicamente a su panel');
$studioCookie = $cookie;
[, , $work] = request('/estudio/trabajos.php');
check(str_contains($work, $folio[0]) && str_contains($work, $client['correo']), 'El estudio ve la solicitud y su cliente');
check(str_contains($work, '&lt;em&gt;Prueba aislada&lt;/em&gt;'), 'Las indicaciones se renderizan como texto');
check(str_contains(request('/estudio/clientes.php')[2], $client['correo']), 'El directorio incluye al cliente registrado');
check(request('/mis-trabajos.php')[0] === 403, 'La lista personal requiere el rol cliente');
$jobId = (int) substr($folio[0], 4);

foreach (['servicios' => 'Sesión individual', 'productos' => 'Paquete digital'] as $section => $original) {
    $catalogPath = "/estudio/$section.php";
    $token = request($catalogPath)[3];
    $item = ['csrf' => $token, 'nombre' => 'Opción QA ' . bin2hex(random_bytes(5)), 'descripcion' => 'Registrado por la prueba HTTP.'];
    check(request($catalogPath, ['accion' => 'crear'] + $item)[1] === $catalogPath, "Alta en $section");
    check(str_contains(request($catalogPath)[2], $item['nombre']), "Listado en $section");
    $edit = ['accion' => 'editar', 'id' => '1', 'nombre' => 'Renombrado QA ' . $original] + $item;
    check(request($catalogPath, $edit)[1] === $catalogPath, "Edición en $section");
    check(str_contains(request($catalogPath . '?editar=1')[2], $edit['nombre']), "Formulario de edición en $section");
    $toggle = ['csrf' => $token, 'accion' => 'disponibilidad', 'id' => '1'];
    check(request($catalogPath, ['activo' => '0'] + $toggle)[1] === $catalogPath, "Desactivación en $section");
    $cookie = '';
    $client['csrf'] = request('/login.php')[3];
    check(request('/login.php', $client)[0] === 303, 'El cliente vuelve a iniciar sesión');
    $job['csrf'] = request('/solicitud.php')[3];
    $options = request('/solicitud.php')[2];
    check(!str_contains($options, $edit['nombre']), "La opción desactivada desaparece de la solicitud en $section");
    check(request('/solicitud.php', $job)[0] === 422, "No se puede forzar un elemento inactivo en $section");
    check(str_contains(request('/mis-trabajos.php')[2], $original), "Se conserva el nombre original en $section");
    if ($section === 'servicios') {
        check(!str_contains(request('/servicios.php')[2], $edit['nombre']), 'El catálogo público excluye servicios desactivados');
    }
    $cookie = $studioCookie;
    check(request($catalogPath, ['activo' => '1'] + $toggle)[1] === $catalogPath, "Reactivación en $section");
    check(request($catalogPath, ['nombre' => $original] + $edit)[1] === $catalogPath, "Restauración del nombre original en $section");
}

$cookie = '';
$other = ['correo' => 'otro-' . bin2hex(random_bytes(5)) . '@example.com', 'csrf' => request('/registro.php')[3]] + $client;
check(request('/registro.php', $other)[0] === 303, 'Se registra el segundo cliente');
$other['csrf'] = request('/login.php')[3];
check(request('/login.php', $other)[0] === 303, 'Se autentica el segundo cliente');
check(!str_contains(request('/mis-trabajos.php?trabajo=' . $folio[0])[2], $folio[0]), 'Otra cuenta no puede consultar el trabajo');
foreach (['trabajos', 'clientes', 'servicios', 'productos'] as $section) {
    check(request("/estudio/$section.php")[0] === 403, "Acceso por rol en $section");
}
$otherCookie = $cookie;
require __DIR__ . '/gallery-check.php';
echo "Fases 1 a 3 · Prueba HTTP correcta.\n";
