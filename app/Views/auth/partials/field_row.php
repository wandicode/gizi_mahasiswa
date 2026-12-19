<?php
$fieldId           = (string) ($id ?? '');
$fieldName         = (string) ($name ?? $fieldId);
$fieldType         = (string) ($type ?? 'text');
$fieldLabel        = (string) ($label ?? $fieldId);
$fieldPlaceholder  = (string) ($placeholder ?? '');
$fieldIcon         = (string) ($icon ?? '');
$fieldValue        = isset($value) ? (string) $value : null;
$fieldMinlength    = !empty($minlength) ? (int) $minlength : null;
$fieldAutofocus    = !empty($autofocus);
$fieldAutocomplete = (string) ($autocomplete ?? ($fieldType === 'password' ? 'new-password' : 'on'));
$isPassword        = $fieldType === 'password';
?>
<div class="gm-field-row">
    <label for="<?= esc($fieldId, 'attr') ?>" class="gm-icon-badge" aria-label="<?= esc($fieldLabel, 'attr') ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $fieldIcon ?></svg>
    </label>
    <div class="gm-pill-wrap <?= $isPassword ? 'gm-pill-wrap--password' : '' ?>">
        <input
            type="<?= esc($fieldType, 'attr') ?>"
            id="<?= esc($fieldId, 'attr') ?>"
            name="<?= esc($fieldName, 'attr') ?>"
            class="gm-pill-input"
            placeholder="<?= esc($fieldPlaceholder, 'attr') ?>"
            autocomplete="<?= esc($fieldAutocomplete, 'attr') ?>"
            <?php if ($fieldValue !== null): ?>value="<?= esc($fieldValue, 'attr') ?>"<?php endif; ?>
            <?php if ($fieldMinlength !== null): ?>minlength="<?= $fieldMinlength ?>"<?php endif; ?>
            <?php if ($fieldAutofocus): ?>autofocus<?php endif; ?>
            required
        >
        <?php if ($isPassword): ?>
            <button type="button" class="gm-toggle-pass" data-target="<?= esc($fieldId, 'attr') ?>" aria-label="Tampilkan atau sembunyikan password" aria-pressed="false">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        <?php endif; ?>
    </div>
</div>