<?php
// Boostore.pro AI Manager v2 — full sync results
/** @var array $results */
/** @var bool $isImport */
/** @var string $site */
/** @var string $i18nJson */
/** @var string $exportMode */
/** @var bool $dryRun */
$ru = bs_i18n_data()['ru'];
$titleKey = $isImport ? 'sync_results_import' : 'sync_results_export';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($ru[$titleKey] ?? '') ?> — Boostore.pro</title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<div class="wrap">
  <div class="topbar">
    <div class="topbar-row">
      <h1 class="page-title"><span data-i18n="<?= e($titleKey) ?>"><?= e($ru[$titleKey] ?? '') ?></span></h1>
      <div class="topbar-controls">
        <select class="lang-switcher" id="lang_switcher">
          <option value="ru" data-i18n="lang_ru">Русский</option>
          <option value="en" data-i18n="lang_en">English</option>
          <option value="ua" data-i18n="lang_ua">Українська</option>
          <option value="pl" data-i18n="lang_pl">Polski</option>
          <option value="de" data-i18n="lang_de">Deutsch</option>
          <option value="fr" data-i18n="lang_fr">Français</option>
          <option value="es" data-i18n="lang_es">Español</option>
          <option value="uz" data-i18n="lang_uz">O‘zbekcha</option>
        </select>
      </div>
    </div>
    <div class="meta-info">
      <span data-i18n="site_label">Сайт:</span> <strong><?= e($site) ?></strong>
      &nbsp;|&nbsp; <span data-i18n="completed_at">Завершено:</span> <?= date('Y-m-d H:i:s') ?>
      <?php if (!$isImport): ?>
      &nbsp;|&nbsp; <span data-i18n="sync_export_mode_label">Режим экспорта</span>:
      <strong><?= e($exportMode) ?></strong>
      <?php endif; ?>
    </div>
  </div>
  <div class="content">
<?php $backUrl = 'sync.php?site=' . urlencode($site); include __DIR__ . '/back_bar.php'; ?>

    <?php if (!$isImport && $dryRun): ?>
      <div class="warning" style="margin-bottom:12px" data-i18n="sync_dryrun_done">DRY RUN — запросы не отправлялись</div>
    <?php endif; ?>

    <div class="card card-pad" style="overflow-x:auto">
      <table class="sync-table">
        <thead>
          <tr>
            <th data-i18n="sync_col_module">Раздел</th>
            <th data-i18n="sync_col_status">Статус</th>
            <?php if ($isImport): ?>
              <th data-i18n="sync_col_saved">Загружено</th>
              <th data-i18n="sync_col_total">Всего на API</th>
              <th data-i18n="sync_col_pages">Страниц</th>
              <th data-i18n="sync_col_skipped">Пропущено</th>
              <th data-i18n="sync_col_fixed">Исправлено</th>
            <?php else: ?>
              <th data-i18n="sync_col_files">Файлов</th>
              <th data-i18n="sync_col_processed">Обработано</th>
              <th data-i18n="sync_col_created">Создано</th>
              <th data-i18n="sync_col_updated">Обновлено</th>
              <th data-i18n="sync_col_errors">Ошибок</th>
              <th data-i18n="sync_col_skip_exist">Пропущено (существуют)</th>
              <th data-i18n="sync_col_skipped">Пропущено</th>
              <th data-i18n="sync_col_batches">Пакетов</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($results as $row):
            $key = $row['key'];
            $res = $row['result'];
            if ($isImport) {
                $hasError = !empty($res['error']);
            } else {
                $hasError = ((int)($res['errors'] ?? 0) > 0) || !empty($res['batch_errors']);
            }
          ?>
          <tr>
            <td><strong><?= e($row['icon'] ?? '') ?></strong> <span data-i18n="mod_<?= e($key) ?>_title"><?= e($ru['mod_' . $key . '_title'] ?? $key) ?></span></td>
            <td>
              <?php if ($hasError): ?><span class="error" data-i18n="sync_error">Ошибка</span>
              <?php else: ?><span class="success" data-i18n="sync_ok">OK</span><?php endif; ?>
            </td>
            <?php if ($isImport): ?>
              <td class="success"><strong><?= (int)($res['saved'] ?? 0) ?></strong></td>
              <td><?= (int)($res['total'] ?? 0) ?></td>
              <td><?= (int)($res['pages'] ?? 0) ?></td>
              <td><?= (int)($res['skipped'] ?? 0) ?></td>
              <td class="warning"><?= count($res['fixes'] ?? []) ?></td>
            <?php else: ?>
              <td><?= (int)($res['files'] ?? 0) ?></td>
              <td><?= (int)($res['processed'] ?? 0) ?></td>
              <td class="success"><strong><?= (int)($res['created'] ?? 0) ?></strong></td>
              <td style="color:#00d4ff"><strong><?= (int)($res['updated'] ?? 0) ?></strong></td>
              <td class="error"><strong><?= (int)($res['errors'] ?? 0) ?></strong></td>
              <td><?= (int)($res['skipped_exist'] ?? 0) ?></td>
              <td><?= (int)($res['skipped'] ?? 0) ?></td>
              <td><?= (int)($res['batches'] ?? 0) ?></td>
            <?php endif; ?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php foreach ($results as $row):
      $key = $row['key'];
      $res = $row['result'];
      $hasDetails = false;
      if ($isImport) {
          $hasDetails = !empty($res['error']) || !empty($res['fixes']);
      } else {
          $hasDetails = !empty($res['error_details']) || !empty($res['skipped_details']) || !empty($res['batch_errors']);
      }
      if (!$hasDetails) continue;
    ?>
    <details class="card">
      <summary>
        <span><?= e($row['icon'] ?? '') ?> <span data-i18n="mod_<?= e($key) ?>_title"><?= e($ru['mod_' . $key . '_title'] ?? $key) ?></span></span>
        <span class="arrow">▶</span>
      </summary>
      <div class="card-body" style="font-size:12px">
        <?php if ($isImport): ?>
          <?php if (!empty($res['error'])): ?>
            <div class="error">✗ <?= e($res['error']) ?></div>
          <?php endif; ?>
          <?php if (!empty($res['fixes'])): ?>
            <div class="warning" style="margin-top:6px"><span data-i18n="sync_fixes_title">Исправления по эталону</span> (<?= e($res['fix_lang'] ?? '') ?>):</div>
            <?php foreach ($res['fixes'] as $f): ?><div>• <?= e($f) ?></div><?php endforeach; ?>
          <?php endif; ?>
        <?php else: ?>
          <?php if (!empty($res['batch_errors'])): ?>
            <div class="error" style="margin-bottom:6px"><strong data-i18n="sync_errors_list">Ошибки</strong>:</div>
            <?php foreach ($res['batch_errors'] as $be): ?><div class="error">• <?= e($be) ?></div><?php endforeach; ?>
          <?php endif; ?>
          <?php if (!empty($res['error_details'])): ?>
            <div class="error" style="margin-top:6px"><strong data-i18n="sync_errors_details">Детали ошибок</strong> (<?= count($res['error_details']) ?>):</div>
            <?php foreach (array_slice($res['error_details'], 0, 200) as $ed): ?><div>• <?= e($ed) ?></div><?php endforeach; ?>
            <?php if (count($res['error_details']) > 200): ?><div>…</div><?php endif; ?>
          <?php endif; ?>
          <?php if (!empty($res['skipped_details'])): ?>
            <div class="muted" style="margin-top:6px"><strong data-i18n="sync_skipped_details">Пропущенные (уже существуют)</strong> (<?= count($res['skipped_details']) ?>):</div>
            <?php foreach (array_slice($res['skipped_details'], 0, 200) as $sd): ?><div>• <?= e($sd) ?></div><?php endforeach; ?>
            <?php if (count($res['skipped_details']) > 200): ?><div>…</div><?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </details>
    <?php endforeach; ?>

    <div class="summary-actions">
      <a class="btn btn-primary" href="sync.php?site=<?= urlencode($site) ?>" data-i18n="sync_back">← Назад к полной синхронизации</a>
      <a class="btn btn-ghost" href="../index.php" data-i18n="sync_link_back">← В центр управления</a>
    </div>
  </div>
  <div class="site-footer">
    <strong>Boostore.pro</strong> AI Manager v2.0 &nbsp;|&nbsp; <?= date('Y-m-d H:i:s') ?>
  </div>
</div>
<script>
window.BS_I18N = <?= $i18nJson ?>;
window.BS_MODULE_LABELS = {};
window.BS_SITE = <?= json_encode($site, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
