<?php
declare(strict_types=1);

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function request(string $path, ?array $form = null): array
{
    global $base, $cookie;
    $headers = $cookie === '' ? [] : ['Cookie: ' . $cookie];
    if ($form !== null) {
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
    }
    $context = stream_context_create(['http' => [
        'method' => $form === null ? 'GET' : 'POST',
        'header' => $headers,
        'content' => http_build_query($form ?? []),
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
check($status === 200 && str_contains($notice, 'Elegiste Sesión individual'), 'La solicitud conserva la selección');
check(request('/estudio/trabajos.php')[0] === 403, 'El cliente no accede al panel, incluso si envió un rol al registrarse');
check(request('/logout.php')[0] === 405 && request('/logout.php', [])[0] === 403, 'Cierre de sesión solo por POST con CSRF');
$oldCookie = $cookie;
check(request('/logout.php', ['csrf' => $token])[1] === '/', 'Cierre de sesión');
$cookie = $oldCookie;
check(request($target)[1] === $login, 'La sesión anterior queda invalidada');

$studio = ['correo' => $studioEmail, 'password' => $studioPassword, 'csrf' => request('/login.php')[3]];
check(request('/login.php', $studio)[1] === '/estudio/trabajos.php', 'Acceso inicial del estudio');
check(request('/estudio/trabajos.php')[0] === 200 && request($target)[0] === 403, 'El estudio accede únicamente a su panel');
echo "Fase 1 · Prueba HTTP correcta.\n";
