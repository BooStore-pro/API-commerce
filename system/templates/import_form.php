<?php
// Boostore.pro AI Manager v2 — import settings form
/** @var BaseModule $module */
/** @var array $params */
$site = $module->site();
$cls = get_class($module);
$fixMap = $cls::fixFieldMap();
$ru = bs_i18n_data()['ru'];
$langOptions = bs_lang_options();
$search = $params['search'] ?? [];
if (empty($search)) $search = [''];
$cats = $params['allowed_categories'] ?? [];
?>
<div class="plaque">
  <span data-i18n="plaque_import">▸ <strong>Настройки импорта</strong> — получение записей с API</span>
  <span><a class="btn btn-sm btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>

<form method="get" action="?">
  <input type="hidden" name="action" value="get">
  <input type="hidden" name="confirm" value="1">
  <input type="hidden" name="site" value="<?= e($site) ?>">

  <div class="card card-pad">
    <div class="form-row wrap">
      <div class="field" style="max-width:150px">
        <label data-i18n="lbl_per_page_import">Записей за запрос</label>
        <input type="number" name="per_page" value="<?= (int)$params['per_page'] ?>" min="1" max="2000">
      </div>
      <div class="field" style="max-width:170px">
        <label data-i18n="lbl_date_from">Дата с</label>
        <input type="date" name="date_after" value="<?= e($params['date_after']) ?>">
      </div>
      <div class="field" style="max-width:170px">
        <label data-i18n="lbl_date_to">Дата по</label>
        <input type="date" name="date_before" value="<?= e($params['date_before']) ?>">
      </div>
      <div class="field" style="max-width:130px">
        <label data-i18n="lbl_lang">Язык</label>
        <select name="lang">
          <?php foreach ($langOptions as $val => $key): ?>
            <option value="<?= e($val) ?>"<?= $params['lang'] === (string)$val ? ' selected' : '' ?> data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="max-width:110px">
        <label data-i18n="lbl_id_min">ID &gt;</label>
        <input type="number" name="id_min" value="<?= $params['id_min'] > 0 ? (int)$params['id_min'] : '' ?>" min="0" placeholder="1000">
      </div>
      <div class="field" style="max-width:110px">
        <label data-i18n="lbl_id_max">ID &lt;</label>
        <input type="number" name="id_max" value="<?= $params['id_max'] > 0 ? (int)$params['id_max'] : '' ?>" min="0" placeholder="5000">
      </div>
    </div>

    <?php if ($module->plannedFolderSupport()): ?>
      <label class="checkline"><input type="hidden" name="planned_folder" value="0"><input type="checkbox" name="planned_folder" value="1"<?= !empty($params['planned_folder']) ? ' checked' : '' ?>> <span data-i18n="lbl_planned_folder">Разделять planned в <code>planned/</code></span></label>
    <?php endif; ?>
    <?php if ($module->categoryFolderSupport()): ?>
      <label class="checkline"><input type="hidden" name="category_folder" value="0"><input type="checkbox" name="category_folder" value="1"<?= !empty($params['category_folder']) ? ' checked' : '' ?>> <span data-i18n="lbl_category_folder">Разделять по папкам категорий</span></label>
    <?php endif; ?>
    <?php if ($module->importOnlyNamedSupport()): ?>
      <label class="checkline"><input type="hidden" name="import_only_named" value="0"><input type="checkbox" name="import_only_named" value="1"<?= !empty($params['import_only_named']) ? ' checked' : '' ?>> <span data-i18n="lbl_import_only_named">Только с именем (пропускать без name)</span></label>
    <?php endif; ?>
  </div>

  <div class="card card-pad">
    <label data-i18n="search_import">Поиск по имени (slug)</label>
    <div id="search-fields" class="search-fields">
      <?php foreach ($search as $term): ?>
        <input type="text" name="search[]" value="<?= e($term) ?>" placeholder="часть имени" data-i18n-placeholder="search_placeholder">
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-sm btn-ghost" data-add-search-btn data-target="#search-fields" data-name="search[]" data-i18n="btn_more">+ ЕЩЕ</button>
    <button type="button" class="btn btn-sm btn-ghost" style="color:#ff9800;border-color:#ff9800" data-add-search-multi data-target="#search-fields" data-name="search[]" data-type="text" data-i18n="btn_more_multi">📋 ЕЩЕ НЕСКОЛЬКО</button>
  </div>

  <div class="card card-pad">
    <label data-i18n="lbl_ids">Поиск по ID (через запятую)</label>
    <input type="text" name="ids" value="<?= e(!empty($params['ids']) ? implode(',', $params['ids']) : '') ?>" placeholder="100,250,5000">
  </div>

  <?php if ($module->hasCategories()): ?>
  <div class="card card-pad">
    <h3 data-i18n="lbl_category_filter">📂 Категории для фильтрации</h3>
    <p class="muted" data-i18n="lbl_category_filter_note">Если не выбрано ни одной — обрабатываются все категории.</p>
    <div id="get-cats">
      <?php $ci = 0; foreach ($cats as $cid => $cname): ?>
        <div class="cat-row">
          <input type="text" name="cat[<?= $ci ?>][id]" value="<?= e((string)$cid) ?>" placeholder="ID" class="input-sm">
          <input type="text" name="cat[<?= $ci ?>][name]" value="<?= e((string)$cname) ?>" placeholder="имя категории">
          <button type="button" class="btn btn-sm btn-danger" data-remove-row>✕</button>
        </div>
      <?php $ci++; endforeach; ?>
    </div>
    <button type="button" class="btn btn-sm btn-ghost" data-add-import-cat data-target="#get-cats" data-i18n="btn_add_cat">+ Добавить категорию</button>
    <input type="hidden" name="cats_configured" value="1">
  </div>
  <?php endif; ?>

  <?php if ($module->referenceFixSupport() && !empty($fixMap)): ?>
  <div class="card card-pad">
    <h3 data-i18n="lbl_fix_import_title">🔧 Исправление по эталону</h3>
    <p class="muted" data-i18n="lbl_fix_import_desc">Синхронизировать поля с эталонной записью (по slug) после сохранения</p>
    <div class="form-row">
      <div class="field" style="max-width:240px">
        <label data-i18n="lbl_ref_lang">🌐 Язык эталонной записи</label>
        <select name="import_ref_lang">
          <?php $refLang = bs_str($_GET['import_ref_lang'] ?? $module->cfg('reference_lang', 'pl')); ?>
          <?php foreach (bs_reference_langs() as $rl): ?>
            <option value="<?= e($rl) ?>"<?= $refLang === $rl ? ' selected' : '' ?>><?= strtoupper($rl) ?> (<?= e($rl) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="check-grid">
      <?php foreach ($fixMap as $fixKey => $metaField):
        $name = 'fix_' . $fixKey;
        $checked = array_key_exists($name, $_GET) ? !empty($_GET[$name]) : !empty($module->cfg($name, false));
      ?>
        <label class="form-check-inline">
          <input type="hidden" name="<?= e($name) ?>" value="0">
          <input type="checkbox" name="<?= e($name) ?>" value="1"<?= $checked ? ' checked' : '' ?>>
          <?= e($metaField) ?>
        </label>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="btn-group">
    <button type="submit" class="btn btn-primary" data-i18n="btn_download">📥 СКАЧАТЬ</button>
    <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a>
  </div>
</form>
