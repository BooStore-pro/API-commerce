<?php
// Boostore.pro AI Manager v2 — CSS export confirmation (file selection)
/** @var BaseModule $module */
/** @var string $site */
/** @var string $relPath */
/** @var int $cssSize */
/** @var string $cssModified */
?>
<div class="plaque">
  <span>▸ <strong>Шаг 2</strong> — выберите файл CSS для экспорта на сайт</span>
  <span><a class="btn btn-sm btn-ghost" href="?site=<?= urlencode($site) ?>">← Назад</a></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>

<form method="get" action="?" id="css-export-confirm" onsubmit="return confirm('Отправить style.css на сайт? Стили обновятся сразу.');">
  <input type="hidden" name="action" value="update">
  <input type="hidden" name="confirm" value="1">
  <input type="hidden" name="site" value="<?= e($site) ?>">

  <div class="meta-info"><span data-i18n="files_found">Найдено файлов:</span> <strong style="color:#00d4ff">1</strong></div>

  <div class="toolbar">
    <button type="button" class="btn btn-sm btn-primary" data-select-all data-i18n="select_all">☑ ВЫДЕЛИТЬ ВСЕ</button>
    <button type="button" class="btn btn-sm btn-ghost" data-deselect-all data-i18n="deselect_all">☐ СНЯТЬ ВСЕ</button>
  </div>

  <div class="card card-pad">
    <label class="file-row">
      <input type="checkbox" name="files[]" value="style.css" checked class="file-chk" required>
      <span class="file-lang">css</span>
      <span class="file-path"><?= e($relPath) ?></span>
      <span class="file-title">CSS-стиль сайта — <?= (int)$cssSize ?> символов, изменён <?= e($cssModified) ?></span>
    </label>
    <p class="muted" style="margin:10px 0 0">Отправка выполняется только для отмеченного файла. Стили на сайте обновятся сразу после подтверждения, кеш сбросится.</p>
  </div>

  <div class="btn-group">
    <button type="submit" class="btn btn-success" data-i18n="export_selected">📤 ЭКСПОРТИРОВАТЬ ВЫДЕЛЕННЫЕ</button>
    <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_to_filters">← Назад</a>
  </div>
</form>
