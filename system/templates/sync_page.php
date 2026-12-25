<?php
// Boostore.pro AI Manager v2 — full sync dashboard
/** @var array $modules */
/** @var string $site */
/** @var array $allSites */
/** @var array $moduleKeyStatus */
/** @var string $i18nJson */
$flashError = $flashError ?? '';
$ru = bs_i18n_data()['ru'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($ru['sync_title']) ?></title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<div class="wrap">
  <div class="topbar">
    <div class="topbar-row">
      <h1 class="page-title"><span data-i18n="sync_title">🔄 Полная синхронизация — Boostore.pro</span></h1>
      <div class="topbar-controls">
        <form method="get" action="sync.php" style="display:inline-flex;gap:6px;align-items:center">
          <select name="site" class="site-switcher" onchange="this.form.submit()">
            <?php foreach ($allSites as $d): ?>
              <option value="<?= e($d) ?>"<?= $d === $site ? ' selected' : '' ?>><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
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
      <a href="../index.php" data-i18n="sync_link_back">← В центр управления</a>
      &nbsp;|&nbsp; <span data-i18n="site_label">Сайт:</span> <strong><?= e($site) ?></strong>
      &nbsp;|&nbsp; <span data-i18n="version">v2.0</span>
    </div>
  </div>
  <div class="content">
<?php $backUrl = '../index.php'; include __DIR__ . '/back_bar.php'; ?>

    <div class="plaque"><span data-i18n="sync_subtitle">Скачать или отправить данные всех разделов одним действием</span></div>

    <?php if ($flashError !== ''): ?>
      <div class="error-msg" data-i18n="<?= e($flashError) ?>">Выберите хотя бы один раздел</div>
    <?php endif; ?>

    <form method="get" action="sync.php">
      <input type="hidden" name="site" value="<?= e($site) ?>">
      <div class="card">
        <div class="card-header" data-i18n="sync_modules_label">Разделы для синхронизации</div>
        <div class="card-body">
          <div class="toolbar">
            <button type="button" class="btn btn-sm btn-primary" data-sync-select="1" data-i18n="sync_select_all">Выбрать все</button>
            <button type="button" class="btn btn-sm btn-ghost" data-sync-select="0" data-i18n="sync_select_none">Снять все</button>
          </div>
          <div class="check-grid">
            <?php foreach ($modules as $key => $desc): ?>
              <label class="form-check-inline" style="min-width:260px">
                <input type="checkbox" name="modules[]" value="<?= e($key) ?>" checked class="sync-module-check">
                <?= e($desc['icon'] ?? '') ?> <span data-i18n="mod_<?= e($key) ?>_title"><?= e($ru['mod_' . $key . '_title'] ?? $key) ?></span>
                <?php if (($moduleKeyStatus[$key] ?? '') === ''): ?>
                  <span class="key-status missing" data-i18n="sync_missing_key">нет ключа</span>
                <?php endif; ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header" data-i18n="sync_import_title">📥 Полное скачивание всех данных</div>
        <div class="card-body">
          <p class="muted" data-i18n="sync_import_desc">Последовательно скачивает все страницы API для выбранных разделов в их папки сайта. Настройки импорта каждого раздела (категории, фильтры, исправления, папки) применяются автоматически.</p>
          <button type="submit" name="action" value="import_all" class="btn btn-primary" data-confirm-key="sync_confirm_import" data-i18n="sync_btn_import">📥 СКАЧАТЬ ВСЕ</button>
        </div>
      </div>

      <div class="card">
        <div class="card-header" data-i18n="sync_export_title">📤 Полная отправка всех данных</div>
        <div class="card-body">
          <p class="muted" data-i18n="sync_export_desc">Отправляет все локальные HTML-файлы выбранных разделов. Настройки экспорта каждого раздела (даты, статусы, исправления по эталону, поля, категории, лимит пакета) применяются автоматически; файлы отправляются пачками согласно лимиту.</p>
          <h3 data-i18n="sync_export_mode_label">🔄 Режим экспорта</h3>
          <div class="check-grid">
            <?php foreach (['all' => 'lbl_mode_all', 'insert' => 'lbl_mode_insert', 'update' => 'lbl_mode_update'] as $val => $key): ?>
              <label class="form-check-inline">
                <input type="radio" name="export_mode" value="<?= e($val) ?>"<?= $val === 'all' ? ' checked' : '' ?>>
                <span data-i18n="<?= e($key) ?>"><?= e($ru[$key] ?? $key) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <div style="margin:8px 0">
            <label class="form-check-inline">
              <input type="checkbox" name="dry-run" value="1">
              <span data-i18n="sync_dryrun">Dry run (без отправки запросов)</span>
            </label>
            <label class="form-check-inline">
              <input type="checkbox" name="export_text_only" value="1">
              <span data-i18n="export_text_only">📝 Экспортировать только текст (описания, заголовки)</span>
            </label>
          </div>
          <p class="muted" data-i18n="sync_hint_settings">Дополнительные настройки (исправления, даты, статусы, поля, категории) берутся из «Конфигурации» каждого раздела.</p>
          <button type="submit" name="action" value="export_all" class="btn btn-success" data-confirm-key="sync_confirm_export" data-i18n="sync_btn_export">📤 ОТПРАВИТЬ ВСЕ</button>
        </div>
      </div>
    </form>
  </div>
  <div class="site-footer">
    <strong>Boostore.pro</strong> AI Manager v2.0 &nbsp;|&nbsp; <?= date('Y-m-d H:i:s') ?>
    &nbsp;|&nbsp; <a href="../index.php" data-i18n="home">🏠 Главная</a>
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
