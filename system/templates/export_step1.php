<?php
// Boostore.pro AI Manager v2 — export step 1 (settings)
/** @var BaseModule $module */
/** @var array $params */
$site = $module->site();
$ru = bs_i18n_data()['ru'];
$cls = get_class($module);
$fixMap = $cls::fixFieldMap();
$langOptions = bs_lang_options();
$search = $params['search'] ?? [];
if (empty($search)) $search = [''];
$idKeys = $module->exportIdFlagKeys();
$pidKeys = $module->exportParentIdFlagKeys();
$pnKeys = $module->exportParentNameFlagKeys();
$idKey = $idKeys[0] ?? null;
$pidKey = $pidKeys[0] ?? null;
$pnKey = $pnKeys[0] ?? null;

$flagChecked = function ($key, $default = false) use ($module) {
    if (array_key_exists($key, $_GET)) {
        $v = $_GET[$key];
        return !($v === '0' || $v === 0 || $v === '' || $v === 'false');
    }
    return (bool)$module->cfg($key, $default);
};
?>
<div class="plaque">
  <span data-i18n="plaque_export">▸ <strong>Настройки экспорта</strong> — отправка записей на Boostore.pro</span>
  <span><a class="btn btn-sm btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_home">← Назад</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>
<?php if (!empty($params['dry_run'])): ?>
<div class="warning" style="margin-bottom:12px;font-size:13px" data-i18n="dryrun_warn">⚡ DRY RUN — запросы не отправляются</div>
<?php endif; ?>

<form method="get" action="?">
  <input type="hidden" name="action" value="update">
  <input type="hidden" name="confirm" value="1">
  <input type="hidden" name="step" value="2">
  <input type="hidden" name="site" value="<?= e($site) ?>">

  <div class="card card-pad">
    <label data-i18n="filter_name">Фильтр по имени (slug)</label>
    <div id="search-fields-upd" class="search-fields">
      <?php foreach ($search as $term): ?>
        <input type="text" name="s[]" value="<?= e($term) ?>" placeholder="часть имени" data-i18n-placeholder="search_placeholder">
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-sm btn-ghost" data-add-search-btn data-target="#search-fields-upd" data-name="s[]" data-i18n="btn_more">+ ЕЩЕ</button>
    <button type="button" class="btn btn-sm btn-ghost" style="color:#ff9800;border-color:#ff9800" data-add-search-multi data-target="#search-fields-upd" data-name="s[]" data-type="text" data-i18n="btn_more_multi">📋 ЕЩЕ НЕСКОЛЬКО</button>
  </div>

  <div class="card card-pad">
    <div class="form-row wrap">
      <div class="field" style="max-width:120px">
        <label data-i18n="lbl_batch">Отправить за 1 раз</label>
        <input type="number" name="batch" value="<?= (int)$params['batch'] ?>" min="1" max="5000">
      </div>
      <div class="field" style="max-width:130px">
        <label data-i18n="lbl_lang">Язык</label>
        <select name="lang">
          <?php foreach ($langOptions as $val => $key): ?>
            <option value="<?= e($val) ?>"<?= ($params['lang'] ?? '') === (string)$val ? ' selected' : '' ?> data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></option>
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
      <div class="field" style="max-width:140px">
        <label class="form-check-inline" style="margin-top:18px">
          <input type="checkbox" name="dry-run" value="1"<?= !empty($params['dry_run']) ? ' checked' : '' ?>>
          <span data-i18n="dry_run_label">Dry run</span>
        </label>
      </div>
    </div>
  </div>

  <div class="card card-pad">
    <div class="form-row wrap">
      <div class="field" style="max-width:340px">
        <label data-i18n="lbl_date_mode">📅 Режим даты публикации</label>
        <select name="date_mode" data-toggle-date-mode>
          <?php foreach (['' => 'lbl_date_meta', 'fixed' => 'lbl_date_fixed_mode', 'offset' => 'lbl_date_offset_mode'] as $val => $key): ?>
            <option value="<?= e($val) ?>"<?= $params['date_mode'] === (string)$val ? ' selected' : '' ?> data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="max-width:220px" data-date-block="fixed">
        <label data-i18n="lbl_date_fixed_label">📅 Фиксированная дата</label>
        <input type="date" name="date_fixed" value="<?= e($params['date_fixed'] !== '' ? $params['date_fixed'] : date('Y-m-d')) ?>">
      </div>
      <div class="field" style="max-width:220px" data-date-block="offset">
        <label data-i18n="lbl_date_base">📅 Базовая дата</label>
        <input type="date" name="date_offset_base" value="<?= e($params['date_offset_base'] !== '' ? $params['date_offset_base'] : date('Y-m-d')) ?>">
      </div>
      <div class="field" style="max-width:150px" data-date-block="offset">
        <label data-i18n="lbl_date_offset_days">+ дней на запись</label>
        <input type="number" name="date_offset_days" value="<?= (int)$params['date_offset_days'] ?>" min="0" max="365">
      </div>
      <?php if ($module->plannedOverride()): ?>
      <div class="field" style="max-width:260px">
        <label data-i18n="lbl_override_planned">📅 Переопределить planned</label>
        <select name="override_planned">
          <?php $op = $params['override_planned'] === null ? '' : (string)$params['override_planned']; ?>
          <?php foreach (['' => 'lbl_not_set', '0' => 'lbl_planned_0', '1' => 'lbl_planned_1'] as $val => $key): ?>
            <option value="<?= e($val) ?>"<?= $op === (string)$val ? ' selected' : '' ?> data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="field" style="max-width:260px">
        <label data-i18n="lbl_status_mode">🔒 Статус доступа (status)</label>
        <select name="status_mode" data-toggle-status-mode>
          <?php foreach (['' => 'lbl_status_meta', 'override' => 'lbl_status_override'] as $val => $key): ?>
            <option value="<?= e($val) ?>"<?= $params['status_mode'] === (string)$val ? ' selected' : '' ?> data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="max-width:230px" data-status-block="override">
        <label data-i18n="lbl_status_value">Значение статуса</label>
        <select name="status_override">
          <?php foreach (['1' => 'lbl_status_published', '0' => 'lbl_status_hidden'] as $val => $key): ?>
            <option value="<?= e($val) ?>"<?= (string)$params['status_override'] === (string)$val ? ' selected' : '' ?> data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <p class="muted" data-i18n="lbl_date_offset_desc">Первая уникальная запись (по slug) получит базовую дату, вторая — базовую + N дней и т.д.</p>
  </div>

  <?php if ($module->referenceFixSupport() && !empty($fixMap)): ?>
  <div class="card card-pad">
    <h3 data-i18n="lbl_fix_export_title">🔧 Исправление при экспорте</h3>
    <p class="muted" data-i18n="lbl_fix_export_desc">Синхронизировать поля с эталонной записью (по slug) при экспорте</p>
    <div class="form-row">
      <div class="field" style="max-width:240px">
        <label data-i18n="lbl_ref_lang">🌐 Язык эталонной записи</label>
        <select name="export_ref_lang">
          <?php foreach (bs_reference_langs() as $rl): ?>
            <option value="<?= e($rl) ?>"<?= $params['ref_lang'] === $rl ? ' selected' : '' ?>><?= strtoupper($rl) ?> (<?= e($rl) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="check-grid">
      <?php foreach ($fixMap as $fixKey => $metaField):
        $name = 'fix_' . $fixKey;
        $checked = $module->fixEnabledForForm($_GET, 'export', $fixKey);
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

  <?php if ($idKey || $pidKey || $pnKey): ?>
  <div class="card card-pad">
    <h3 data-i18n="lbl_export_fields">📋 Поля для экспорта</h3>
    <div class="check-grid">
      <?php if ($idKey): ?>
      <label class="form-check-inline">
        <input type="hidden" name="<?= e($idKey) ?>" value="0">
        <input type="checkbox" name="<?= e($idKey) ?>" value="1"<?= $flagChecked($idKey, false) ? ' checked' : '' ?>>
        <span data-i18n="lbl_id_field">ID записи</span>
      </label>
      <?php endif; ?>
      <?php if ($pidKey): ?>
      <label class="form-check-inline">
        <input type="hidden" name="<?= e($pidKey) ?>" value="0">
        <input type="checkbox" name="<?= e($pidKey) ?>" value="1"<?= $flagChecked($pidKey, false) ? ' checked' : '' ?>>
        <span data-i18n="lbl_parent_id_field">ID родителя</span>
      </label>
      <?php endif; ?>
      <?php if ($pnKey): ?>
      <label class="form-check-inline">
        <input type="hidden" name="<?= e($pnKey) ?>" value="0">
        <input type="checkbox" name="<?= e($pnKey) ?>" value="1"<?= $flagChecked($pnKey, true) ? ' checked' : '' ?>>
        <span data-i18n="lbl_parent_name_field">Имя родителя</span>
      </label>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="card card-pad">
    <h3 data-i18n="lbl_export_mode">🔄 Режим экспорта</h3>
    <div class="check-grid">
      <?php foreach (['all' => 'lbl_mode_all', 'insert' => 'lbl_mode_insert', 'update' => 'lbl_mode_update'] as $val => $key): ?>
        <label class="form-check-inline">
          <input type="radio" name="export_mode" value="<?= e($val) ?>"<?= $params['export_mode'] === $val ? ' checked' : '' ?>>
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
