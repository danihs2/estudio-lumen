<?php
require __DIR__ . '/../app/http.php';

$title = 'Registro';
$error = '';
$name = '';
$email = '';
$continue = request_query($_GET);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $name = trim(field($_POST, 'nombre'));
    $email = strtolower(trim(field($_POST, 'correo')));
    $password = field($_POST, 'password');
    if ($name === '' || strlen($name) > 480 || preg_match('/^.{1,120}$/usD', $name) !== 1) {
        $error = 'Escribe tu nombre completo (hasta 120 caracteres).';
    } elseif (!valid_email($email)) {
        $error = 'Escribe un correo electrónico válido.';
    } elseif (!valid_password($password)) {
        $error = 'Usa al menos 8 caracteres y un máximo de 72 bytes para la contraseña.';
    } elseif ($password !== field($_POST, 'confirmacion')) {
        $error = 'Las contraseñas deben coincidir.';
    } else {
        $insert = db()->prepare("INSERT INTO users (name, email, password_hash, role)
            VALUES (?, ?, ?, 'cliente') ON CONFLICT(email) DO NOTHING");
        $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        if ($insert->rowCount() === 1) {
            $_SESSION['registered'] = true;
            redirect('/login.php' . $continue);
        }
        $error = 'Ya existe una cuenta con ese correo electrónico.';
    }
    http_response_code(422);
}

require __DIR__ . '/../app/header.php';
?>
<div class="wrap auth-layout registration">
    <aside class="auth-photo registration-photo">
        <span class="photo-caption">Roma Norte · Atelier</span>
        <div><h2>Tu archivo visual comienza aquí.</h2><p>Fotografía de autor, retrato editorial y comisiones de bellas artes.</p></div>
    </aside>
    <section class="auth-card" aria-labelledby="registro">
        <p class="eyebrow">Atelier de retrato y comisiones</p>
        <h1 id="registro">Crear cuenta de cliente</h1>
        <p>Registra tus datos para acceder al portal de Estudio Lumen.</p>
        <?php if ($error !== ''): ?><p class="feedback error" role="alert"><?= e($error) ?></p><?php endif; ?>
        <form class="auth-form" method="post">
            <?php csrf_field(); ?>
            <div class="field">
                <label for="nombre">Nombre completo</label>
                <input id="nombre" name="nombre" autocomplete="name" maxlength="120" value="<?= e($name) ?>" placeholder="Mariana Sotomayor" required>
            </div>
            <div class="field">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" autocomplete="email" maxlength="254" value="<?= e($email) ?>" placeholder="mariana@ejemplo.com" required>
            </div>
            <div class="field-pair">
                <?php
                $autocomplete = 'new-password';
                $id = 'password';
                $label = 'Contraseña';
                require __DIR__ . '/../app/password.php';
                $id = 'confirmacion';
                $label = 'Confirmación de contraseña';
                require __DIR__ . '/../app/password.php';
                ?>
            </div>
            <small>Usa al menos 8 caracteres.</small>
            <button class="button" type="submit">Crear cuenta <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">¿Ya tienes cuenta? <a href="<?= e('/login.php' . $continue) ?>">Iniciar sesión</a></p>
    </section>
</div>
<?php require __DIR__ . '/../app/footer.php'; ?>
