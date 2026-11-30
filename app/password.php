<div class="field">
    <label for="<?= e($id) ?>"><?= e($label) ?></label>
    <div class="password-field">
        <input type="password" id="<?= e($id) ?>" name="<?= e($id) ?>" autocomplete="<?= e($autocomplete) ?>"
               placeholder="••••••••••••" <?= $autocomplete === 'new-password' ? 'minlength="8"' : '' ?> maxlength="72" required>
        <button hidden class="password-toggle" type="button" data-password="<?= e($id) ?>" aria-label="Mostrar <?= e(strtolower($label)) ?>">Mostrar</button>
    </div>
</div>
