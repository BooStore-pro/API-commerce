<?php
// Boostore.pro AI Manager v2 — export step 2 (file selection)
/** @var BaseModule $module */
/** @var array $params */
/** @var array $files */
/** @var array $forwardParams */
$site = $module->site();
$store = $module->store();
$cats = $module->cfg('allowed_categories', []);
if (!is_array($cats)) $cats = [];
$ru = bs_i18n_data()['ru'];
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
  <form method="get" action="?" id="export-step2">
    <?= bs_hidden_inputs($forwardParams) ?>
    <input type="hidden" name="step" value="3">
    <input type="hidden" name="site" value="<?= e($site) ?>">

    <div class="toolbar">
      <button type="button" class="btn btn-sm btn-primary" data-select-all data-i18n="select_all">☑ ВЫДЕЛИТЬ ВСЕ</button>
      <button type="button" class="btn btn-sm btn-ghost" data-deselect-all data-i18n="deselect_all">☐ СНЯТЬ ВСЕ</button>
      <label class="form-check-inline" style="margin-left:8px">
        <input type="checkbox" name="all_files" value="1" data-all-files>
        <span data-i18n="all_files">📦 Все файлы</span>
      </label>
    </div>

    <?php if ($module->exportCategoryFilter()): ?>
    <div class="card card-pad">
      <h3 data-i18n="lbl_category_filter">📂 Категории для фильтрации</h3>
      <p class="muted" data-i18n="lbl_category_filter_note">Если не выбрано ни одной — обрабатываются все категории.</p>
      <div class="cat-head export-cat-head">
        <span></span>
        <span data-i18n="lbl_cat_id">ID</span>
        <span data-i18n="lbl_cat_name">Имя категории</span>
        <span></span>
      </div>
      <div id="export-cats">
        <?php $ei = 0; foreach ($cats as $eid => $ename): ?>
        <div class="cat-row export-cat-row">
          <input type="checkbox" name="export_cat[<?= $ei ?>][checked]" value="1" checked>
          <input type="text" name="export_cat[<?= $ei ?>][id]" value="<?= e((string)$eid) ?>" placeholder="ID" class="input-sm">
          <input type="text" name="export_cat[<?= $ei ?>][name]" value="<?= e((string)$ename) ?>" placeholder="имя категории">
          <button type="button" class="btn btn-sm btn-danger" data-remove-row>✕</button>
        </div>
        <?php $ei++; endforeach; ?>
      </div>
      <button type="button" class="btn btn-sm btn-ghost" data-add-export-cat data-i18n="btn_add_cat">+ Добавить категорию</button>
      <input type="hidden" name="export_cats_configured" value="1">
    </div>
    <?php endif; ?>

    <div class="card card-pad">
      <?php foreach ($files as $filePath):
        $relPath = $store->relativePath($filePath);
        $meta = $store->getMeta($filePath);
        $title = (string)($meta['title'] ?? '');
        $lang = (string)($meta['language'] ?? ($meta['category_lang'] ?? ($meta['lang'] ?? '')));
      ?>
      <label class="file-row">
        <input type="checkbox" name="files[]" value="<?= e($relPath) ?>" checked class="file-chk">
        <span class="file-lang"><?= e($lang) ?></span>
        <span class="file-path"><?= e($relPath) ?></span>
        <span class="file-title"><?= e(mb_substr($title, 0, 80)) ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <label class="checkline">
      <input type="checkbox" name="export_text_only" value="1"<?= !empty($params['text_only']) ? ' checked' : '' ?>>
      <span data-i18n="export_text_only">📝 Экспортировать только текст (описания, заголовки)</span>
    </label>

    <div class="btn-group">
      <button type="submit" class="btn btn-success" data-i18n="export_selected">📤 ЭКСПОРТИРОВАТЬ ВЫДЕЛЕННЫЕ</button>
      <a class="btn btn-ghost" href="?action=update&site=<?= urlencode($site) ?>" data-i18n="back_to_filters">← Назад к фильтрам</a>
    </div>
  </form>
<?php endif; ?>
