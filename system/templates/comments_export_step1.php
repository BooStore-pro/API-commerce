<?php
// Boostore.pro AI Manager v2 — comments export step 1
/** @var CommentsModule $module */
/** @var array $pageTypes */
/** @var array $exportTypes */
/** @var string $exportMode */
/** @var bool $dryRun */
/** @var bool $exportId */
/** @var bool $typeFolder */
/** @var array $pageIds */
$site = $module->site();
?>
<div class="plaque">
  <span data-i18n="plaque_export">▸ <strong>Настройки экспорта</strong> — отправка отзывов на Boostore.pro</span>
  <span><a class="btn btn-sm btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>
<?php if ($dryRun): ?><div class="warning" style="margin-bottom:12px;font-size:13px" data-i18n="dryrun_warn">⚡ DRY RUN — запросы не отправляются</div><?php endif; ?>

<form method="get" action="?">
  <input type="hidden" name="action" value="update">
  <input type="hidden" name="site" value="<?= e($site) ?>">
  <input type="hidden" name="step" value="2">
  <input type="hidden" name="types_configured" value="1">

  <div class="card card-pad">
    <label data-i18n="lbl_page_id">ID страниц/товаров (page_id, пусто — все):</label>
    <div id="export-page-ids" class="search-fields">
      <?php if (empty($pageIds)): ?>
        <input type="number" name="page_id[]" value="" placeholder="например: 489311">
      <?php else: foreach ($pageIds as $gid): ?>
        <input type="number" name="page_id[]" value="<?= (int)$gid ?>" placeholder="например: 489311">
      <?php endforeach; endif; ?>
    </div>
    <button type="button" class="btn btn-sm btn-ghost" data-add-search-btn data-target="#export-page-ids" data-name="page_id[]" data-type="number" data-i18n="btn_more">+ ЕЩЕ</button>
    <button type="button" class="btn btn-sm btn-ghost" style="color:#ff9800;border-color:#ff9800" data-add-search-multi data-target="#export-page-ids" data-name="page_id[]" data-type="number" data-i18n="btn_more_multi">📋 ЕЩЕ НЕСКОЛЬКО</button>

    <h3 data-i18n="lbl_page_types">Типы страниц:</h3>
    <div class="check-grid">
      <?php foreach ($pageTypes as $pt => $info): ?>
        <label class="form-check-inline">
          <input type="checkbox" name="types[]" value="<?= e($pt) ?>"<?= in_array($pt, $exportTypes, true) ? ' checked' : '' ?>>
          <?= e($info['label']) ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="form-row wrap" style="margin-top:10px">
      <div class="field" style="max-width:260px">
        <label data-i18n="lbl_type_folder">Разделять по папкам типов страниц:</label>
        <select name="type_folder">
          <option value="1"<?= $typeFolder ? ' selected' : '' ?> data-i18n="lbl_type_folder_yes">Да</option>
          <option value="0"<?= !$typeFolder ? ' selected' : '' ?> data-i18n="lbl_type_folder_no">Нет (все в одной папке)</option>
        </select>
      </div>
      <div class="field" style="max-width:160px">
        <label class="form-check-inline" style="margin-top:20px">
          <input type="checkbox" name="dry-run" value="1"<?= $dryRun ? ' checked' : '' ?>>
          <span data-i18n="dry_run_label">Dry run</span>
        </label>
      </div>
    </div>

    <h3 data-i18n="lbl_export_fields">📋 Поля для экспорта</h3>
    <label class="form-check-inline">
      <input type="hidden" name="export_id" value="0">
      <input type="checkbox" name="export_id" value="1"<?= $exportId ? ' checked' : '' ?>>
      <span data-i18n="lbl_export_id">Экспортировать ID</span>
    </label>

    <h3 data-i18n="lbl_export_mode">🔄 Режим экспорта</h3>
    <div class="check-grid">
      <?php $ru = bs_i18n_data()['ru']; foreach (['all' => 'lbl_mode_all', 'insert' => 'lbl_mode_insert', 'update' => 'lbl_mode_update'] as $val => $key): ?>
        <label class="form-check-inline">
          <input type="radio" name="export_mode" value="<?= e($val) ?>"<?= $exportMode === $val ? ' checked' : '' ?>>
          <span data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="btn-group">
    <button type="submit" class="btn btn-primary" data-i18n="step_forward">➡ ДАЛЕЕ</button>
    <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a>
  </div>
</form>
