<?php
$formExtras = $formExtras ?? [];
$textareaPlaceholder = $textareaPlaceholder ?? '';
$textareaRequired = $textareaRequired ?? true;
$showMessageField = $showMessageField ?? true;
$e = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
?>
<form class="enquiry-form" action="contact-submit.php" method="post">
  <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['uscinemas_form_token'] ?? '') ?>">
  <input type="hidden" name="enquiry_type" value="<?= $e($formType ?? 'General enquiry') ?>">
  <div class="form-trap" aria-hidden="true"><label for="website">Leave this field empty</label><input type="text" name="website" id="website" tabindex="-1" autocomplete="off"></div>
  <div class="form-row"><label for="name">Your name <span aria-hidden="true">*</span></label><input type="text" id="name" name="name" required maxlength="100" autocomplete="name"></div>
  <div class="form-row form-row--split"><div><label for="email">Email address <span aria-hidden="true">*</span></label><input type="email" id="email" name="email" required maxlength="180" autocomplete="email"></div><div><label for="phone">Phone number</label><input type="tel" id="phone" name="phone" maxlength="30" autocomplete="tel"></div></div>
  <?php foreach ($formExtras as $field): ?>
    <div class="form-row<?= !empty($field['hidden']) ? ' is-hidden' : '' ?>"<?= !empty($field['hidden']) ? ' data-hidden-field="' . $e($field['name']) . '" hidden' : '' ?>>
      <label for="<?= $e($field['name']) ?>"><?= $e($field['label']) ?><?= !empty($field['required']) ? ' <span aria-hidden="true">*</span>' : '' ?></label>
      <?php if (($field['type'] ?? 'text') === 'select'): ?>
        <select id="<?= $e($field['name']) ?>" name="<?= $e($field['name']) ?>"<?= !empty($field['required']) ? ' required' : '' ?><?= !empty($field['data_other_toggle']) ? ' data-other-toggle="' . $e($field['data_other_toggle']) . '"' : '' ?>>
          <option value="">Select <?= $e(strtolower($field['label'])) ?></option>
          <?php foreach ($field['options'] as $option): ?><option value="<?= $e($option) ?>"><?= $e($option) ?></option><?php endforeach; ?>
        </select>
      <?php else: ?>
        <input type="<?= $e($field['type'] ?? 'text') ?>" id="<?= $e($field['name']) ?>" name="<?= $e($field['name']) ?>"<?= isset($field['maxlength']) ? ' maxlength="' . (int)$field['maxlength'] . '"' : '' ?><?= isset($field['min']) ? ' min="' . (int)$field['min'] . '"' : '' ?><?= isset($field['step']) ? ' step="' . $e($field['step']) . '"' : '' ?><?= !empty($field['required']) ? ' required' : '' ?><?= !empty($field['placeholder']) ? ' placeholder="' . $e($field['placeholder']) . '"' : '' ?>>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <?php if ($showMessageField): ?><div class="form-row"><label for="message">How can we help?<?= $textareaRequired ? ' <span aria-hidden="true">*</span>' : '' ?></label><textarea id="message" name="message" rows="5" maxlength="3000"<?= $textareaRequired ? ' required' : '' ?><?= $textareaPlaceholder !== '' ? ' placeholder="' . $e($textareaPlaceholder) . '"' : '' ?>></textarea></div><?php endif; ?>
  <button class="button button--gold" type="submit">Send enquiry <span aria-hidden="true">↗</span></button>
  <p class="form-privacy">Your details will be used only to respond to this enquiry.</p>
</form>
