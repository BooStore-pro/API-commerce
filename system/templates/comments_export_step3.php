<?php
// Boostore.pro AI Manager v2 — comments export step 3
/** @var CommentsModule $module */
/** @var array $items */
/** @var bool $dryRun */
/** @var array $summary */
/** @var array $errorDetails */
/** @var array $batchResponses */
/** @var string $batchError */
/** @var int $processedCount */
$site = $module->site();
?>
<div class="plaque">
  <span data-i18n="plaque_export">▸ <strong>Настройки экспорта</strong> — отправка отзывов на Boostore.pro</span>
  <span><a class="btn btn-sm btn-ghost" href="?action=update&site=<?= urlencode($site) ?>" data-i18n="back_to_settings">← Назад к настройкам</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>
<?php if ($dryRun): ?>
<div class="warning" style="margin-bottom:12px;font-size:13px" data-i18n="dryrun_warn">⚡ DRY RUN — запросы не отправляются</div>
<?php endif; ?>

<?php foreach ($items as $it): $res = $it['result'] ?? null; ?>
<div class="record-card">
  <div class="record-head">
    <span><span class="num">#<?= (int)$it['idx'] ?></span> <span class="file"><?= e($it['rel_path']) ?></span></span>
    <span class="date"><?= date('Y-m-d H:i:s') ?></span>
  </div>
  <div class="record-body">
    <details>
      <summary><span data-i18n="metadata_title">📋 Метаданные</span> (<?= count($it['meta']) ?> <span data-i18n="fields_count">полей</span>)</summary>
      <div class="meta-grid">
        <?php foreach ($it['meta'] as $mk => $mv): ?>
          <span class="key"><?= e($mk) ?>:</span><span class="val"><?= ($mv !== '' && $mv !== null) ? e((string)$mv) : '—' ?></span>
        <?php endforeach; ?>
      </div>
    </details>
    <details>
      <summary data-i18n="payload_title">📦 Отправляемые данные (payload)</summary>
      <div class="resp-block"><?= e($it['payload_json']) ?></div>
    </details>
    <?php if (($it['preview'] ?? '') !== ''): ?>
    <details>
      <summary data-i18n="comment_text_title">📝 Текст отзыва</summary>
      <textarea readonly><?= e($it['preview']) ?></textarea>
    </details>
    <?php endif; ?>

    <?php if ($dryRun): ?>
      <div class="result-warn" data-i18n="dryrun_skip">⚡ DRY RUN — запрос не отправлен</div>
    <?php elseif ($res === null): ?>
      <div class="result-skip" data-i18n="batch_pending">⏳ Ожидание ответа пакетного запроса…</div>
    <?php elseif ($res['state'] === 'ok'): ?>
      <div class="result-ok">
        <span class="success" data-i18n="<?= !empty($res['added']) ? 'record_created' : 'record_updated' ?>">✓ Отзыв сохранён</span>
        (ID: <?= e((string)($res['id'] ?? '?')) ?>)
        <?php if (!empty($res['skipped_fields']) && is_array($res['skipped_fields'])): ?>
          <br><span class="warning" data-i18n="skipped_fields">⚠ Пропущенные поля:</span>
          <?php foreach ($res['skipped_fields'] as $fk => $fv): ?>
            <div><?= e((string)$fk) ?>: <?= e(is_array($fv) ? json_encode($fv, JSON_UNESCAPED_UNICODE) : (string)$fv) ?></div>
          <?php endforeach; ?>
        <?php endif; ?>
        <div class="muted" style="margin:4px 0 0"><span data-i18n="status_label">статус:</span> <span class="success" data-i18n="record_saved">✓ Данные сохранены успешно</span></div>
      </div>
    <?php else: ?>
      <div class="result-fail">
        <span class="error" data-i18n="http_error">✗ Ошибка</span>
        <?php if (!empty($res['messages'])): foreach ((array)$res['messages'] as $msg): ?>
          <div class="error">• <?= e(is_array($msg) ? json_encode($msg, JSON_UNESCAPED_UNICODE) : (string)$msg) ?></div>
        <?php endforeach; endif; ?>
        <?php if (!empty($res['global']) && is_array($res['global'])): ?>
          <br><span class="error" data-i18n="api_errors">✩ Ошибки API:</span>
          <?php foreach ($res['global'] as $ge): ?><div>• <?= e(is_array($ge) ? json_encode($ge, JSON_UNESCAPED_UNICODE) : (string)$ge) ?></div><?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($res['fields']) && is_array($res['fields'])): ?>
          <br><span class="warning" data-i18n="field_errors">⚠ Ошибки полей:</span>
          <?php foreach ($res['fields'] as $fe): ?><div>• <?= e(is_array($fe) ? json_encode($fe, JSON_UNESCAPED_UNICODE) : (string)$fe) ?></div><?php endforeach; ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>

<?php if (!$dryRun): ?>
<div class="result-summary">
  <span style="color:#4caf50;font-weight:700"><span data-i18n="created_label">✅ Создано:</span> <?= (int)$summary['created'] ?></span>
  <span style="color:#00d4ff;font-weight:700"><span data-i18n="updated_label">📝 Обновлено:</span> <?= (int)$summary['updated'] ?></span>
  <span style="color:#f44336;font-weight:700"><span data-i18n="errors_label">❌ Ошибок:</span> <?= (int)$summary['errors'] ?></span>
</div>
<?php endif; ?>

<?php if ($batchError !== ''): ?><div class="error-msg">✗ <?= e($batchError) ?></div><?php endif; ?>

<?php if (!empty($errorDetails)): ?>
<details class="card">
  <summary><span data-i18n="error_details">❌ Детали ошибок</span> (<?= count($errorDetails) ?>) <span class="arrow">▶</span></summary>
  <div class="card-body">
    <?php foreach ($errorDetails as $ed): ?><div style="padding:3px 0;font-size:12px">• <?= e($ed) ?></div><?php endforeach; ?>
  </div>
</details>
<?php endif; ?>

<?php foreach ($batchResponses as $br): ?>
<details class="card">
  <summary><span data-i18n="api_response">📬 Ответ API</span> (<?= e($br['method']) ?>, <?= (int)$br['count'] ?>) <span class="arrow">▶</span></summary>
  <div class="card-body">
    <div class="resp-block"><?= e($br['raw']) ?></div>
  </div>
</details>
<?php endforeach; ?>

<div class="total-footer">
  <span><span data-i18n="total_label">Итог:</span></span>
  <span><span data-i18n="processed">обработано</span> <strong><?= (int)$processedCount ?></strong></span>
  <span><span data-i18n="created">создано</span> <strong class="success"><?= (int)$summary['created'] ?></strong></span>
  <span><span data-i18n="updated">обновлено</span> <strong style="color:#00d4ff"><?= (int)$summary['updated'] ?></strong></span>
  <span><span data-i18n="errors">ошибок</span> <strong class="error"><?= (int)$summary['errors'] ?></strong></span>
  <span class="muted" style="margin:0"><span data-i18n="completed_at">Завершено:</span> <?= date('Y-m-d H:i:s') ?></span>
</div>
<div class="summary-actions">
  <a class="btn btn-primary" href="?action=update&site=<?= urlencode($site) ?>" data-i18n="back_to_settings">← Назад к настройкам</a>
  <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a>
</div>
