<?php
$photoId = (int) $photo['id'];
$photoUrl = '/foto.php?id=' . $photoId;
?>
<article class="photo-card<?= $photo['checked'] ? ' is-selected' : '' ?>">
    <?php if ($editable): ?>
        <label class="photo-choice">
            <img src="<?= e($photoUrl) ?>" alt="" loading="lazy">
            <input type="checkbox" name="fotos[]" value="<?= $photoId ?>" <?= $photo['checked'] ? 'checked' : '' ?>>
            <span class="photo-name"><?= e($photo['original_name']) ?></span>
        </label>
    <?php else: ?>
        <img src="<?= e($photoUrl) ?>" alt="<?= e($photo['original_name']) ?>" loading="lazy">
        <p class="photo-name"><?= e($photo['original_name']) ?></p>
    <?php endif; ?>
    <div class="photo-actions">
        <a href="<?= e($photoUrl) ?>" target="_blank" rel="noopener" aria-label="Abrir <?= e($photo['original_name']) ?>">Abrir foto ↗</a>
        <?php if (!$editable && $photo['checked']): ?><span class="state" data-state="Activo">Elegida</span><?php endif; ?>
    </div>
</article>
