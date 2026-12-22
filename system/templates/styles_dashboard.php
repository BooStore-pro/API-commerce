<?php
// Boostore.pro AI Manager v2 — site CSS style dashboard
/** @var BaseModule $module */
/** @var bool $saveSuccess */
/** @var bool $apiKeyMissing */
/** @var bool $cssExists */
/** @var int $cssSize */
/** @var string $cssModified */
/** @var string $cssPathLabel */
/** @var string $flashOk */
/** @var string $flashError */
$site = $module->site();
?>
<?php if ($apiKeyMissing): ?>
<div class="warn-msg" data-i18n="warn_nokey">⚠ Необходимо указать <strong>ключ доступа API</strong> (Consumer Secret) в разделе «Конфигурация» ниже, иначе скрипты не будут работать.</div>
<div class="error-msg" data-i18n="warn_domain">⚠ Для работы API обязательно нужно открывать его с использованием адреса вашего сайта, созданного на платформе <strong>Boostore.pro</strong>.</div>
<?php endif; ?>
<?php if ($saveSuccess): ?>
<div class="success-msg" data-i18n="saved">✓ Конфигурация сохранена</div>
<?php endif; ?>
<?php if ($flashOk !== ''): ?>
<div class="success-msg">✓ <?= e($flashOk) ?></div>
<?php endif; ?>
<?php if ($flashError !== ''): ?>
<div class="error-msg">✗ <?= e($flashError) ?></div>
<?php endif; ?>

<div class="plaque">
  <span><strong>Boostore.pro</strong> — управление CSS-стилем сайта <strong><?= e($site) ?></strong> через Commerce API.</span>
</div>
<?php include __DIR__ . '/back_bar.php'; ?>

<details class="card" open>
  <summary><span>📖 Как это работает</span> <span class="arrow">▶</span></summary>
  <div class="card-body">
    <ol class="instr-list">
      <li>Нажмите <strong>«📥 СКАЧАТЬ CSS»</strong> — пользовательский CSS из «Редактора дизайна → CSS стили» сохранится в файл <code>style.css</code> в папке сайта (<code><?= e($site) ?>/style.css</code>).</li>
      <li>Отредактируйте файл <code>style.css</code> локально или с помощью ИИ.</li>
      <li>Нажмите <strong>«📤 ОТПРАВИТЬ CSS»</strong>, отметьте файл <code>style.css</code> в списке и подтвердите отправку — стили на сайте обновятся сразу, кеш сбросится.</li>
    </ol>
    <p class="muted">Отправка выполняется только если файл <code>style.css</code> уже есть в папке домена. Полное скачивание и полная отправка («Все данные») также включают CSS-стиль сайта.</p>
  </div>
</details>

<div class="card">
  <div class="card-header">🎨 CSS-файл сайта</div>
  <div class="card-body">
    <p class="muted">Файл в папке сайта: <code><?= e($cssPathLabel) ?></code></p>
    <?php if ($cssExists): ?>
      <p><strong>Файл есть:</strong> <?= (int)$cssSize ?> символов, изменён <?= e($cssModified) ?></p>
    <?php else: ?>
      <p class="muted">Файл <code>style.css</code> ещё не скачан.</p>
    <?php endif; ?>
    <div class="btn-group">
      <a href="?action=get&site=<?= urlencode($site) ?>" class="btn btn-primary">📥 СКАЧАТЬ CSS</a>
      <?php if ($cssExists): ?>
        <a href="?action=update&site=<?= urlencode($site) ?>" class="btn btn-success">📤 ОТПРАВИТЬ CSS</a>
        <a href="?action=download&site=<?= urlencode($site) ?>" class="btn">⬇ Скачать локальный style.css</a>
      <?php else: ?>
        <span class="btn btn-success" style="opacity:.5;pointer-events:none" aria-disabled="true">📤 ОТПРАВИТЬ CSS</span>
      <?php endif; ?>
    </div>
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
