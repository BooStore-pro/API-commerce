<?php
// Boostore.pro AI Manager v2 — comments import results
/** @var CommentsModule $module */
/** @var int $total */
/** @var int $saved */
/** @var int $skipped */
/** @var array $savedComments */
/** @var array $fetchErrors */
/** @var array $getPageIds */
$site = $module->site();
?>
<h2 data-i18n="import_results_title">▸ Импорт отзывов — получено с API</h2>
<?php include __DIR__ . '/back_bar.php'; ?>
<div class="meta-info">
  <span data-i18n="all_total">Всего:</span> <strong style="color:#00d4ff"><?= (int)$total ?></strong> |
  <span data-i18n="loaded_count">Загружено:</span> <strong class="success"><?= (int)$saved ?></strong> |
  <span data-i18n="skipped_count">Пропущено:</span> <strong><?= (int)$skipped ?></strong> |
  <span data-i18n="filter_name">Фильтр:</span> <strong class="warning">page_id=<?= !empty($getPageIds) ? e(implode(',', $getPageIds)) : 'все' ?></strong>
</div>

<?php if (!empty($fetchErrors)): ?>
<div class="error-msg">
  <?php foreach ($fetchErrors as $fe): ?><div>✗ <?= e($fe) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>

<?php foreach ($savedComments as $sc): ?>
<div class="record-card">
  <div class="record-head">
    <span><span class="num">#<?= (int)$sc['id'] ?></span> <span class="file"><?= e($sc['path']) ?></span></span>
  </div>
  <div class="record-body">
    <div class="meta-grid">
      <span class="key">parent_id:</span><span class="val"><?= (int)$sc['parent_id'] ?></span>
      <span class="key">page_id:</span><span class="val"><?= (int)$sc['page_id'] ?></span>
      <span class="key">rating:</span><span class="val"><?= (int)$sc['rating'] ?></span>
      <span class="key">page_type:</span><span class="val"><?= e($sc['page_type']) ?></span>
    </div>
    <?php if (($sc['text'] ?? '') !== ''): ?>
    <details><summary data-i18n="comment_text_title">📝 Текст отзыва</summary><textarea readonly><?= e($sc['text']) ?></textarea></details>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>

<div class="summary-actions">
  <a class="btn btn-primary" href="?action=get&site=<?= urlencode($site) ?>" data-i18n="back_to_settings">← Назад к настройкам</a>
  <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_button">← НАЗАД</a>
</div>
