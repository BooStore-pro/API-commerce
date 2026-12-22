<?php
// Boostore.pro AI Manager v2 — import results
/** @var BaseModule $module */
/** @var array $params */
/** @var string|null $fetchError */
/** @var array $groups */
/** @var int $savedCount */
/** @var int $skipped */
/** @var array $fixes */
/** @var string $fixLang */
/** @var array $descBad */
/** @var array $checkFields */
/** @var int $requestedPage */
/** @var int $totalPages */
/** @var int $totalItems */
$site = $module->site();
$ru = bs_i18n_data()['ru'];
$searchTerms = $params['search'] ?? [];
?>
<h2 data-i18n="import_results_title">▸ Импорт записей — получено с API</h2>
<?php include __DIR__ . '/back_bar.php'; ?>

<?php if ($fetchError): ?>
  <div class="card">
    <div class="card-header"><span class="error" data-i18n="fetch_error">✗ Ошибка</span></div>
    <div class="card-body"><span class="error"><?= e($fetchError) ?></span></div>
  </div>
<?php else: ?>
  <div class="meta-info">
    <span data-i18n="all_total">Всего:</span> <strong><?= (int)($totalItems ?: $savedCount) ?></strong>
    <span data-i18n="entity_plural">записей</span> |
    <span data-i18n="loaded_count">Загружено:</span> <strong class="success"><?= (int)$savedCount ?></strong> |
    <span data-i18n="skipped_count">Пропущено:</span> <strong><?= (int)$skipped ?></strong> |
    <span data-i18n="page_label">Страница</span> <strong><?= (int)$requestedPage ?></strong>
    <span data-i18n="from_label">из</span> <strong><?= (int)$totalPages ?></strong>
    <?php if (!empty($fixes)): ?>|
      <span data-i18n="fixed_label">Исправлено:</span> <strong class="warning"><?= count($fixes) ?></strong>
    <?php endif; ?>
    <?php if (!empty($searchTerms)): ?>|
      <span data-i18n="search_label">Поиск:</span> <strong style="color:#00d4ff"><?= e(implode(', ', $searchTerms)) ?></strong>
    <?php endif; ?>
  </div>

  <?php if ($totalPages > 1):
    $pageQp = $_GET;
    unset($pageQp['p']);
    $pageQueryStr = http_build_query($pageQp);
  ?>
  <div class="pager">
    <form method="get" action="?">
      <?= bs_hidden_inputs($pageQp, '', ['p']) ?>
      <label style="margin:0" data-i18n="page_label">Страница</label>
      <input type="number" name="p" value="<?= (int)$requestedPage ?>" min="1" max="<?= (int)$totalPages ?>">
      <button type="submit" class="btn btn-sm btn-primary" data-i18n="go_to_page">Перейти</button>
    </form>
    <?php if ($requestedPage > 1): ?>
      <a class="btn btn-sm btn-ghost" href="?<?= e($pageQueryStr) ?>&amp;p=<?= (int)$requestedPage - 1 ?>">← <?= (int)$requestedPage - 1 ?></a>
    <?php endif; ?>
    <?php if ($requestedPage < $totalPages): ?>
      <a class="btn btn-sm btn-primary" href="?<?= e($pageQueryStr) ?>&amp;p=<?= (int)$requestedPage + 1 ?>"><?= (int)$requestedPage + 1 ?> →</a>
    <?php endif; ?>
    <span class="muted" style="margin:0" data-i18n="per_page_by">по</span> <?= (int)$params['per_page'] ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($fixes)): ?>
  <div class="fix-box">
    <span class="warning" data-i18n="auto_fix_title">⚡ Авто-исправление по эталону</span> (<?= e($fixLang) ?>):
    <?php foreach ($fixes as $f): ?><div>• <?= e($f) ?></div><?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($descBad)): ?>
  <div class="desc-bad">
    <strong style="color:#ffcc80">⚠ Разный размер контента</strong>
    <table>
      <tr style="color:#ff9800"><th>slug</th><th>мин</th><th>макс</th><th>файлы</th></tr>
      <?php foreach ($descBad as $dg => $dd): ?>
      <tr>
        <td><?= e($dg) ?></td>
        <td><?= (int)$dd['min'] ?></td>
        <td><?= (int)$dd['max'] ?></td>
        <td><?php $parts = []; foreach ($dd['arts'] as $da) { $parts[] = '[' . ($da['language'] ?? '') . '] ' . basename($da['path'] ?? ''); } echo e(implode(', ', $parts)); ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
  <?php endif; ?>

  <div class="btn-group">
    <button type="button" class="btn btn-sm btn-primary" data-expand-all="1" data-i18n="expand_all">▸ РАСКРЫТЬ ВСЕ</button>
    <button type="button" class="btn btn-sm btn-ghost" data-expand-all="0" data-i18n="collapse_all">▾ СКРЫТЬ ВСЕ</button>
  </div>

  <?php if (empty($groups)): ?>
    <div class="card card-pad empty-box"><span data-i18n="no_files_found">Нет данных</span></div>
  <?php endif; ?>

  <?php foreach ($groups as $slug => $group):
    $recs = $group['recs'];
    $checks = $group['checks'];
    $ok = $group['ok'];
  ?>
  <details class="summary-card">
    <summary>
      <span><span class="<?= $ok ? 'success' : 'error' ?>">📁 <?= e($slug !== '' ? $slug : '—') ?></span>
        <span class="status-pill"><?= count($recs) ?> <span data-i18n="languages_count">языка(ов)</span></span></span>
      <span class="arrow">▶</span>
    </summary>
    <div class="card-body">
      <div class="meta-grid" style="margin-bottom:10px">
        <?php foreach ($checkFields as $f): $c = $checks[$f] ?? ['ok' => true, 'vals' => []]; ?>
          <span class="key"><?= $f === 'descLen' ? 'content' : e($f) ?>:</span>
          <span class="val">
            <?php if ($c['ok']): ?><span class="success">✓ <?= e(implode(', ', array_map('strval', $c['vals']))) ?></span>
            <?php else: ?><span class="error"><span data-i18n="discrepancy">✗ РАСХОЖДЕНИЕ:</span> <?= e(implode(' | ', array_map('strval', $c['vals']))) ?></span><?php endif; ?>
          </span>
        <?php endforeach; ?>
      </div>
      <?php foreach ($recs as $a): $m = $a['meta'] ?? []; ?>
      <details class="sub-record">
        <summary><span><span class="num" style="color:#00d4ff;font-weight:700">#<?= (int)$a['id'] ?></span> [<?= e($a['language']) ?>] <?= e(basename($a['path'])) ?></span><span>▶</span></summary>
        <div class="sub-body">
          <div class="meta-grid">
            <span class="key">title:</span><span class="val"><?= e(mb_substr((string)$a['title'], 0, 120)) ?: '—' ?></span>
            <span class="key">slug:</span><span class="val"><?= e((string)$a['slug']) ?></span>
            <?php $catDisp = $a['category'] ?? ($m['category_name'] ?? ''); if ($catDisp !== ''): ?>
            <span class="key">category:</span><span class="val"><?= e((string)$catDisp) ?></span>
            <?php endif; ?>
            <span class="key">multilangid:</span><span class="val"><?= e((string)($a['multilangid'] ?? '')) ?: '—' ?></span>
            <?php if (array_key_exists('planned', $m) || !empty($a['planned'])): ?>
            <span class="key">planned:</span><span class="val"><?= !empty($a['planned']) ? '<span class="warning">1</span>' : '0' ?></span>
            <?php endif; ?>
            <span class="key">datestamp:</span><span class="val"><?= e((string)($a['datestamp'] ?? '')) ?: '—' ?></span>
            <span class="key">status:</span><span class="val"><?= !empty($a['status']) ? '<span class="success" data-i18n="status_published_short">1 (опубликовано)</span>' : '<span data-i18n="status_hidden_short">0 (скрыто)</span>' ?></span>
            <span class="key">content:</span><span class="val"><?= (int)$a['descLen'] ?> <span data-i18n="chars_count">символов</span></span>
          </div>
          <div class="muted" style="margin:0">date_lastedit: <?= e((string)($a['dateLastedit'] ?? '')) ?: '—' ?></div>
        </div>
      </details>
      <?php endforeach; ?>
    </div>
  </details>
  <?php endforeach; ?>
<?php endif; ?>

<div class="summary-actions">
  <a class="btn btn-primary" href="?action=get&site=<?= urlencode($site) ?>" data-i18n="back_to_settings">← Назад к настройкам</a>
  <a class="btn btn-ghost" href="?site=<?= urlencode($site) ?>" data-i18n="back_button">← НАЗАД</a>
</div>
