<?php
/** @var string|null $backUrl */
if (!empty($backUrl)):
?>
<div class="back-bar">
  <a class="btn btn-sm btn-ghost" href="<?= e($backUrl) ?>"><span data-i18n="back_button">← НАЗАД</span></a>
</div>
<?php endif; ?>
