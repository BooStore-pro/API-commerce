<?php
// Boostore.pro AI Manager v2 — module dashboard
/** @var BaseModule $module */
/** @var bool $saveSuccess */
/** @var bool $apiKeyMissing */
$site = $module->site();
$ru = bs_i18n_data()['ru'];
$plaque = str_replace('{site}', '<strong>' . e($site) . '</strong>', $ru['plaque']);
?>
<?php if ($apiKeyMissing): ?>
<div class="warn-msg" data-i18n="warn_nokey">⚠ Необходимо указать <strong>ключ доступа API</strong> (Consumer Secret) в разделе «Конфигурация» ниже, иначе скрипты не будут работать.</div>
<div class="error-msg" data-i18n="warn_domain">⚠ Для работы API обязательно нужно открывать его с использованием адреса вашего сайта, созданного на платформе <strong>Boostore.pro</strong>.</div>
<?php endif; ?>
<?php if ($saveSuccess): ?>
<div class="success-msg" data-i18n="saved">✓ Конфигурация сохранена</div>
<?php endif; ?>
<?php if (!empty($_GET['added']) && $_GET['added'] === '1'): ?>
<div class="success-msg" data-i18n="added_site_notice">✅ Сайт добавлен. Укажите API-ключ в настройках ниже и нажмите «Сохранить».</div>
<?php endif; ?>

<div class="plaque">
  <span data-i18n="plaque"><?= $plaque ?></span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>

<details class="card">
  <summary><span data-i18n="instr_title">📖 Инструкция</span> <span class="arrow">▶</span></summary>
  <div class="card-body">
    <p class="muted" data-i18n="instr_intro">Все настройки — в разделе «Конфигурация» ниже. Если список категорий пуст — обрабатываются все категории.</p>
    <h3 data-i18n="quickstart">Быстрый старт</h3>
    <ol class="instr-list">
      <li data-i18n="step1">Настройте <strong>ключ доступа</strong> в разделе «Настройка → Магазин → Доступ к статистике продаж»</li>
      <li data-i18n="step2">Укажите ключ в конфигурации ниже</li>
      <li data-i18n="step3">Выберите категории или типы для работы</li>
      <li data-i18n="step4">Нажмите <strong>«СКАЧАТЬ»</strong> — данные скачаются в папку сайта</li>
      <li data-i18n="step5">Данные группы с одинаковым slug сверяются с эталонным языком</li>
      <li data-i18n="step6">Отредактируйте HTML-файлы при необходимости</li>
      <li data-i18n="step7">Нажмите <strong>«ОТПРАВИТЬ»</strong> — изменения отправятся на сайт</li>
    </ol>
    <h3 data-i18n="file_naming">Именование файлов</h3>
    <p class="muted" data-i18n="file_naming_desc">Каждая запись сохраняется в отдельный HTML-файл: <code>{id}-{name}-{language}.html</code></p>
    <h3 data-i18n="file_format">Формат файла</h3>
    <p class="muted" data-i18n="file_format_desc">Мета-данные в <code>&lt;meta name="..." content="..."&gt;</code> передают поля записи, а содержимое хранится после разделителей-комментариев.</p>
    <p class="warning" style="font-size:12px;margin-top:6px" data-i18n="delete_hint">💡 <strong>Удаление:</strong> добавьте <code>&lt;meta name="delete" content="true"&gt;</code> и <code>id</code> записи — при экспорте запись будет удалена с сервера.</p>
  </div>
</details>

<div class="card">
  <div class="card-header" data-i18n="actions_title">⚡ Действия</div>
  <div class="card-body">
    <div class="btn-group">
      <a href="?action=get&site=<?= urlencode($site) ?>" class="btn btn-primary" data-i18n="btn_get">📥 СКАЧАТЬ</a>
      <a href="?action=update&site=<?= urlencode($site) ?>" class="btn btn-success" data-i18n="btn_update">📤 ОТПРАВИТЬ</a>
      <a href="?action=update&dry-run&site=<?= urlencode($site) ?>" class="btn btn-warning" data-i18n="btn_dryrun">🔍 Тест (сухая отправка)</a>
    </div>
    <div class="muted" data-i18n="dryrun_desc">Режим «тест» — проверяет какие данные будут отправлены, но сами запросы к API не выполняются.</div>
  </div>
</div>

<details class="card"<?= $apiKeyMissing ? ' open' : '' ?>>
  <summary><span data-i18n="config_title">⚙ Конфигурация</span> <span class="arrow">▶</span></summary>
  <div class="card-body">
    <?= $module->renderSettingsForm() ?>
    <div class="summary-actions" style="margin-top:12px">
      <a href="?action=delete_site&site=<?= urlencode($site) ?>" class="btn btn-sm btn-ghost" style="color:#f44336;border-color:#f44336" data-confirm-delete data-i18n="delete_site">🗑 Удалить настройки сайта</a>
    </div>
  </div>
</details>
