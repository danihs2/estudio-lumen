<?php
require __DIR__ . '/../app/http.php';

$continue = request_query(['continuar' => 'solicitud', 'servicio' => $_GET['servicio'] ?? null]);
require_role('cliente', '/login.php' . $continue);

$title = 'Nueva solicitud';
$pdo = db();
$formats = ['Color', 'Blanco y negro'];
$serviceId = service_id($_GET);
$productId = false;
$format = '';
$notes = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $serviceId = service_id($_POST);
    $productId = positive_id($_POST, 'producto');
    $format = field($_POST, 'formato');
    $notes = trim(field($_POST, 'indicaciones'));
    if (!$serviceId || !$productId || !in_array($format, $formats, true)) {
        $error = 'Elige un servicio, un producto y un formato.';
    } elseif (!valid_text($notes, 1200)) {
        $error = 'Las indicaciones pueden tener hasta 1200 caracteres.';
    } else {
        $insert = $pdo->prepare("
            INSERT INTO jobs (client_id, service_id, product_id, service_name, product_name, format, notes)
            SELECT ?, s.id, p.id, s.name, p.name, ?, ?
            FROM services s CROSS JOIN products p
            WHERE s.id = ? AND p.id = ? AND s.active = 1 AND p.active = 1
        ");
        $insert->execute([$_SESSION['user']['id'], $format, $notes, $serviceId, $productId]);
        if ($insert->rowCount() === 1) {
            $_SESSION['job_saved'] = true;
            redirect('/mis-trabajos.php');
        }
        $error = 'El servicio o producto elegido ya no está disponible. Elige otra opción.';
    }
    http_response_code(422);
}

$services = $pdo->query('SELECT id, name, description FROM services WHERE active = 1 ORDER BY id')->fetchAll();
$products = $pdo->query('SELECT id, name, description FROM products WHERE active = 1 ORDER BY id')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && array_key_exists('servicio', $_GET)
    && !in_array($serviceId, array_column($services, 'id'), true)) {
    $error = 'El servicio elegido ya no está disponible. Elige otra opción.';
}
$groups = [
    ['servicio', 'Servicio fotográfico', $services, $serviceId],
    ['producto', 'Producto de entrega', $products, $productId],
    ['formato', 'Formato', array_map(fn ($name) => ['id' => $name, 'name' => $name], $formats), $format],
];
require __DIR__ . '/../app/header.php';
?>
<section class="wrap phase-page">
    <p class="eyebrow">Comisión a medida</p>
    <h1>Nueva solicitud de comisión</h1>
    <p class="phase-intro">Elige el servicio, el producto y el acabado para tu sesión.</p>
    <?php if ($error !== ''): ?><p class="feedback error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($services === [] || $products === []): ?>
        <p class="feedback">Por el momento no hay un servicio y un producto disponibles para iniciar una solicitud.</p>
    <?php else: ?>
        <form class="request-grid" method="post" data-request-form>
            <?php csrf_field(); ?>
            <div class="request-fields">
                <?php foreach ($groups as [$key, $heading, $options, $selected]): ?>
                    <fieldset>
                        <legend><?= e($heading) ?></legend>
                        <div class="request-options">
                            <?php foreach ($options as $option): ?>
                                <label class="request-option">
                                    <input type="radio" name="<?= e($key) ?>" value="<?= e((string) $option['id']) ?>"
                                           data-summary="<?= e($option['name']) ?>" <?= $selected === $option['id'] ? 'checked' : '' ?> required>
                                    <span>
                                        <strong><?= e($option['name']) ?></strong>
                                        <?php if (isset($option['description'])): ?><span><?= e($option['description']) ?></span><?php endif; ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                <?php endforeach; ?>
                <fieldset>
                    <legend>Indicaciones para el estudio</legend>
                    <label for="indicaciones">Comparte fechas tentativas o detalles de la sesión (opcional).</label>
                    <textarea id="indicaciones" name="indicaciones" rows="5" maxlength="1200"><?= e($notes) ?></textarea>
                </fieldset>
            </div>
            <aside class="request-summary">
                <h2>Resumen de la solicitud</h2>
                <dl aria-live="polite">
                    <?php foreach ($groups as [$key, $heading, $options, $selected]): ?>
                        <div>
                            <dt><?= e($heading) ?></dt>
                            <dd data-summary-for="<?= e($key) ?>"><?php
                                $index = array_search($selected, array_column($options, 'id'), true);
                                echo e($index === false ? 'Por elegir' : $options[$index]['name']);
                            ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
                <button class="button" type="submit">Confirmar solicitud <span aria-hidden="true">→</span></button>
            </aside>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../app/footer.php'; ?>
