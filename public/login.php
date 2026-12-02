<?php
require __DIR__ . '/../app/http.php';

$title = 'Iniciar sesión';
$error = '';
$email = '';
$continue = request_query($_GET);
$registered = $_SESSION['registered'] ?? false;
unset($_SESSION['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $email = strtolower(trim(field($_POST, 'correo')));
    $password = field($_POST, 'password');
    $user = false;
    if (valid_email($email) && hashable_password($password)) {
        $query = db()->prepare('SELECT id, password_hash, role FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch();
    }
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['user' => ['id' => $user['id'], 'role' => $user['role']]];
        redirect($user['role'] === 'estudio'
            ? '/estudio/trabajos.php'
            : ($continue === '' ? '/servicios.php' : request_path($_GET)));
    }
    http_response_code(422);
    $error = 'El correo o la contraseña no son correctos.';
}

require __DIR__ . '/../app/header.php';
?>
<div class="wrap auth-layout login">
    <aside class="auth-photo login-photo">
        <span class="photo-caption">Portal de colección</span>
        <div><p class="photo-quote">«Cada fotografía conserva un instante irrepetible.»</p><p>Estudio Lumen · CDMX</p></div>
    </aside>
    <section class="auth-card" aria-labelledby="acceso">
        <p class="eyebrow">Acceso privado</p>
        <h1 id="acceso">Acceso al portal</h1>
        <p><?= $continue === '' ? 'Ingresa con tu correo y contraseña.' : 'Inicia sesión para continuar con tu solicitud.' ?></p>
        <?php if ($registered): ?><p class="feedback" role="status">Tu cuenta está lista. Ya puedes iniciar sesión.</p><?php endif; ?>
        <?php if ($error !== ''): ?><p class="feedback error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form class="auth-form" method="post">
            <?php csrf_field(); ?>
            <div class="field">
                <label for="correo">Correo electrónico registrado</label>
                <input type="email" id="correo" name="correo" autocomplete="username" maxlength="254" value="<?= e($email) ?>" placeholder="mariana@ejemplo.com" required>
            </div>
            <?php
            $id = 'password';
            $label = 'Contraseña';
            $autocomplete = 'current-password';
            require __DIR__ . '/../app/password.php';
            ?>
            <button class="button" type="submit">Iniciar sesión <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">¿Aún no eres cliente? <a href="<?= e('/registro.php' . $continue) ?>">Crear cuenta</a></p>
    </section>
</div>
<?php require __DIR__ . '/../app/footer.php'; ?>
