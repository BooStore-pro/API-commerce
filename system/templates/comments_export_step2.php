<?php
// Boostore.pro AI Manager v2 — comments export step 2
/** @var CommentsModule $module */
/** @var array $exportTypes */
/** @var string $exportMode */
/** @var bool $dryRun */
/** @var bool $exportId */
/** @var bool $typeFolder */
/** @var array $pageIds */
/** @var array $files */
/** @var int $batchLimit */
$site = $module->site();
$store = $module->store();
?>
<div class="plaque">
  <span data-i18n="step2_header">▸ <strong>Шаг 2</strong> — выберите файлы для экспорта на сайт</span>
  <span><a class="btn btn-sm btn-ghost" href="?action=update&site=<?= urlencode($site) ?>" data-i18n="back_to_filters">← Назад к фильтрам</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>

<?php if (empty($files)): ?>
  <div class="card card-pad empty-box" data-i18n="no_files_found">Нет файлов, соответствующих критериям поиска</div>
  <div class="btn-group">
    <a class="btn btn-primary" href="?action=update&site=<?= urlencode($site) ?>" data-i18n="back_to_filters">← Назад к фильтрам</a>
  </div>
<?php else: ?>
  <div class="meta-info"><span data-i18n="files_found">Найдено файлов:</span> <strong style="color:#00d4ff"><?= count($files) ?></strong></div>
  <form method="get" action="?">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="site" value="<?= e($site) ?>">
    <input type="hidden" name="step" value="3">
  <input type="hidden" name="types_configured" value="1">
    <input type="hidden" name="export_mode" value="<?= e($exportMode) ?>">
    <input type="hidden" name="type_folder" value="<?= $typeFolder ? '1' : '0' ?>">
    <input type="hidden" name="export_id" value="<?= $exportId ? '1' : '0' ?>">
    <input type="hidden" name="batch" value="<?= (int)$batchLimit ?>">
    <?php if ($dryRun): ?><input type="hidden" name="dry-run" value="1"><?php endif; ?>
    <?php foreach ($exportTypes as $pt): ?><input type="hidden" name="types[]" value="<?= e($pt) ?>"><?php endforeach; ?>
    <?php foreach ($pageIds as $gid): ?><input type="hidden" name="page_id[]" value="<?= (int)$gid ?>"><?php endforeach; ?>

    <div class="toolbar">
      <button type="button" class="btn btn-sm btn-primary" data-select-all data-i18n="select_all">☑ ВЫДЕЛИТЬ ВСЕ</button>
      <button type="button" class="btn btn-sm btn-ghost" data-deselect-all data-i18n="deselect_all">☐ СНЯТЬ ВСЕ</button>
      <label class="form-check-inline" style="margin-left:8px">
        <input type="checkbox" name="all_files" value="1" data-all-files>
        <span data-i18n="all_files">📦 Все файлы</span>
      </label>
    </div>

    <div class="card card-pad">
      <?php foreach ($files as $fp): $rel = $store->relativePath($fp); ?>
      <label class="file-row">
        <input type="checkbox" name="files[]" value="<?= e($rel) ?>" checked class="file-chk">
        <span class="file-path"><?= e($rel) ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <div class="btn-group">
      <button type="submit" class="btn btn-success" data-i18n="export_selected">📤 ЭКСПОРТИРОВАТЬ ВЫДЕЛЕННЫЕ</button>
      <a class="btn btn-ghost" href="?action=update&site=<?= urlencode($site) ?>" data-i18n="back_to_filters">← Назад к фильтрам</a>
    </div>
  </form>
<?php endif; ?>
