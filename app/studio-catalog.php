<?php
$pdo = db();
[$table, $itemLabel] = match ($section) {
    'servicios' => ['services', 'servicio'],
    'productos' => ['products', 'producto'],
};
$path = '/estudio/' . $section . '.php';
$name = '';
$description = '';
$error = '';
$editId = false;
$saved = $_SESSION['catalog_saved'] ?? null;
unset($_SESSION['catalog_saved']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = field($_POST, 'accion');
    $id = positive_id($_POST, 'id');
    if ($action !== 'crear') {
        $lookup = $pdo->prepare("SELECT id FROM $table WHERE id = ?");
        $lookup->execute([$id ?: 0]);
        if ($lookup->fetchColumn() === false) {
            stop_page(404, 'Ese registro no existe en este catálogo.');
        }
    }

    if ($action === 'disponibilidad') {
        $active = field($_POST, 'activo');
        if (in_array($active, ['0', '1'], true)) {
            $pdo->prepare("UPDATE $table SET active = ? WHERE id = ?")->execute([(int) $active, $id]);
            $_SESSION['catalog_saved'] = $section;
            redirect($path);
        }
        $error = 'Selecciona una disponibilidad válida.';
    } elseif ($action === 'crear' || $action === 'editar') {
        $editId = $action === 'editar' ? $id : false;
        $name = trim(field($_POST, 'nombre'));
        $description = trim(field($_POST, 'descripcion'));
        if ($name === '' || !valid_text($name, 120) || $description === '' || !valid_text($description, 1200)) {
            $error = 'Escribe un nombre de hasta 120 caracteres y una descripción de hasta 1200.';
        } else {
            if ($editId === false) {
                $pdo->prepare("INSERT INTO $table (name, description) VALUES (?, ?)")->execute([$name, $description]);
            } else {
                $pdo->prepare("UPDATE $table SET name = ?, description = ? WHERE id = ?")->execute([$name, $description, $editId]);
            }
            $_SESSION['catalog_saved'] = $section;
            redirect($path);
        }
    } else {
        $error = 'La acción indicada no está disponible.';
    }
    http_response_code(422);
} elseif (array_key_exists('editar', $_GET)) {
    $editId = positive_id($_GET, 'editar');
    $lookup = $pdo->prepare("SELECT name, description FROM $table WHERE id = ?");
    $lookup->execute([$editId ?: 0]);
    $item = $lookup->fetch();
    if ($item === false) {
        stop_page(404, 'Ese registro no existe en este catálogo.');
    }
    $name = $item['name'];
    $description = $item['description'];
}

$items = $pdo->query("SELECT id, name, description, active FROM $table ORDER BY id")->fetchAll();
require __DIR__ . '/studio-header.php';
?>
<p class="eyebrow">Catálogo del atelier</p>
<div class="phase-heading">
    <h1><?= e($title) ?></h1>
    <a class="button" href="<?= e($path) ?>#editor">Añadir <?= e($itemLabel) ?></a>
</div>
<p class="phase-intro">Edita el catálogo y controla qué opciones pueden elegir los clientes.</p>
<?php if ($saved === $section): ?><p class="feedback" role="status">Cambios guardados.</p><?php endif; ?>
<?php if ($error !== ''): ?><p class="feedback error" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="catalog-editor">
    <div>
        <dl class="metric-card"><dt>Activos en el catálogo</dt><dd><?= array_sum(array_column($items, 'active')) ?> de <?= count($items) ?></dd></dl>
        <?php if ($items === []): ?><p class="feedback">Aún no hay registros en este catálogo.</p><?php endif; ?>
        <ul class="studio-list">
            <?php foreach ($items as $item): ?>
                <li class="studio-item catalog-item" data-catalog-id="<?= (int) $item['id'] ?>">
                    <div><h2><?= e($item['name']) ?></h2><p><?= e($item['description']) ?></p></div>
                    <div class="catalog-actions">
                        <span class="state" data-state="<?= $item['active'] ? 'Activo' : 'Inactivo' ?>"><?= $item['active'] ? 'Activo' : 'Inactivo' ?></span>
                        <a class="button muted" href="<?= e($path) ?>?editar=<?= (int) $item['id'] ?>#editor" aria-label="Editar <?= e($item['name']) ?>">Editar</a>
                        <form method="post" action="<?= e($path) ?>">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="accion" value="disponibilidad">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <input type="hidden" name="activo" value="<?= $item['active'] ? '0' : '1' ?>">
                            <button type="submit" class="button muted" aria-label="<?= $item['active'] ? 'Desactivar' : 'Activar' ?> <?= e($item['name']) ?>"><?= $item['active'] ? 'Desactivar' : 'Activar' ?></button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <section class="catalog-form" id="editor" aria-labelledby="editor-title">
        <h2 id="editor-title"><?= $editId === false ? 'Nuevo' : 'Editar' ?> <?= e($itemLabel) ?></h2>
        <form method="post" action="<?= e($path) ?>#editor">
            <?php csrf_field(); ?>
            <input type="hidden" name="accion" value="<?= $editId === false ? 'crear' : 'editar' ?>">
            <?php if ($editId !== false): ?><input type="hidden" name="id" value="<?= (int) $editId ?>"><?php endif; ?>
            <div class="field">
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" maxlength="120" value="<?= e($name) ?>" required>
            </div>
            <div class="field">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="5" maxlength="1200" required><?= e($description) ?></textarea>
            </div>
            <div class="actions">
                <button class="button" type="submit">Guardar</button>
                <?php if ($editId !== false): ?><a class="button muted" href="<?= e($path) ?>#editor">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </section>
</div>
<?php require __DIR__ . '/studio-footer.php'; ?>
