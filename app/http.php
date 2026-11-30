<?php
declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/validation.php';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'path' => '/',
    'secure' => getenv('SESSION_SECURE') === '1',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function field(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? $input[$key] : '';
}

function csrf_field(): void
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function require_csrf(): void
{
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
        stop_page(403, 'La sesión del formulario caducó. Vuelve a abrir la página e inténtalo de nuevo.');
    }
}

function service_id(array $input): int|false
{
    return positive_id($input, 'servicio');
}

function positive_id(array $input, string $key): int|false
{
    return filter_var(field($input, $key), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}

function request_path(array $input): string
{
    $service = service_id($input);
    return '/solicitud.php' . ($service === false ? '' : '?servicio=' . $service);
}

function request_query(array $input): string
{
    if (field($input, 'continuar') !== 'solicitud') {
        return '';
    }
    $service = service_id($input);
    return '?continuar=solicitud' . ($service === false ? '' : '&servicio=' . $service);
}

function require_role(string $role, string $login = '/login.php'): void
{
    if (!isset($_SESSION['user'])) {
        redirect($login);
    }
    if ($_SESSION['user']['role'] !== $role) {
        stop_page(403, 'Tu cuenta no tiene acceso a esta página.');
    }
}

function stop_page(int $status, string $message): never
{
    http_response_code($status);
    $title = match ($status) {
        403 => 'Acceso restringido',
        404 => 'Registro no disponible',
        405 => 'Método no permitido',
    };
    $action = '/';
    $actionLabel = 'Volver al inicio';
    require __DIR__ . '/notice.php';
    exit;
}
