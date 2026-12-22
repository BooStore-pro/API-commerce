<?php
// Boostore.pro AI Manager v2 — comments import form
/** @var CommentsModule $module */
/** @var array $pageTypes */
/** @var int $getPerPage */
/** @var array $getPageIds */
/** @var array $getTypes */
/** @var bool $typeFolder */
/** @var int $idMin */
/** @var int $idMax */
$site = $module->site();
?>
<div class="plaque">
  <span data-i18n="plaque_import">▸ <strong>Настройки импорта</strong> — получение отзывов с API</span>
  <span><a class="btn btn-sm btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>
<form method="get" action="?">
  <input type="hidden" name="action" value="get">
  <input type="hidden" name="site" value="<?= e($site) ?>">
  <input type="hidden" name="confirm" value="1">
  <input type="hidden" name="types_configured" value="1">

  <div class="card card-pad">
    <label data-i18n="lbl_page_id">ID страниц/товаров (page_id, пусто — все):</label>
    <div id="import-page-ids" class="search-fields">
      <?php if (empty($getPageIds)): ?>
        <input type="number" name="page_id[]" value="" placeholder="например: 489311">
      <?php else: foreach ($getPageIds as $gid): ?>
        <input type="number" name="page_id[]" value="<?= (int)$gid ?>" placeholder="например: 489311">
      <?php endforeach; endif; ?>
    </div>
    <button type="button" class="btn btn-sm btn-ghost" data-add-search-btn data-target="#import-page-ids" data-name="page_id[]" data-type="number" data-i18n="btn_more">+ ЕЩЕ</button>
    <button type="button" class="btn btn-sm btn-ghost" style="color:#ff9800;border-color:#ff9800" data-add-search-multi data-target="#import-page-ids" data-name="page_id[]" data-type="number" data-i18n="btn_more_multi">📋 ЕЩЕ НЕСКОЛЬКО</button>

    <h3 data-i18n="lbl_page_types">Типы страниц:</h3>
    <div class="check-grid">
      <?php foreach ($pageTypes as $pt => $info): ?>
        <label class="form-check-inline">
          <input type="checkbox" name="types[]" value="<?= e($pt) ?>"<?= in_array($pt, $getTypes, true) ? ' checked' : '' ?>>
          <?= e($info['label']) ?>
        </label>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card card-pad">
    <div class="form-row wrap">
      <div class="field" style="max-width:180px">
        <label data-i18n="lbl_reviews_import">Отзывов за запрос</label>
        <input type="number" name="per_page" value="<?= (int)$getPerPage ?>" min="1" max="2000">
      </div>
      <div class="field" style="max-width:130px">
        <label data-i18n="lbl_id_min">ID &gt;</label>
        <input type="number" name="id_min" value="<?= $idMin > 0 ? (int)$idMin : '' ?>" min="0" placeholder="1000">
      </div>
      <div class="field" style="max-width:130px">
        <label data-i18n="lbl_id_max">ID &lt;</label>
        <input type="number" name="id_max" value="<?= $idMax > 0 ? (int)$idMax : '' ?>" min="0" placeholder="5000">
      </div>
      <div class="field" style="max-width:260px">
        <label data-i18n="lbl_type_folder">Разделять по папкам типов страниц:</label>
        <select name="type_folder">
          <option value="1"<?= $typeFolder ? ' selected' : '' ?> data-i18n="lbl_type_folder_yes">Да</option>
          <option value="0"<?= !$typeFolder ? ' selected' : '' ?> data-i18n="lbl_type_folder_no">Нет (все в одной папке)</option>
        </select>
      </div>
    </div>
  </div>

  <div class="btn-group">
    <button type="submit" class="btn btn-primary" data-i18n="btn_download">📥 СКАЧАТЬ</button>
    <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a>
  </div>
</form>
