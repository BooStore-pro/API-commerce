<?php
// Boostore.pro AI Manager v2 — shared page header
/** @var BaseModule $module */
/** @var string $pageTitle */
/** @var array $crumbs */
$moduleLabels = $module->labels();
$ruLabels = $moduleLabels['ru'] ?? ['title' => $pageTitle];
$site = $module->site();
$configStore = $module->configStore();
$siteOptionsHtml = '';
foreach (array_keys($configStore->sites) as $domain) {
    $sel = ((string)$domain === (string)$site) ? ' selected' : '';
    $siteOptionsHtml .= '<option value="' . e($domain) . '"' . $sel . '>' . e($domain) . '</option>';
}
$siteOptionsHtml .= '<option value="__add__" data-i18n="add_site_option">+ Добавить сайт</option>';
$ruDict = bs_i18n_data()['ru'];
?><!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<div class="wrap">
  <div class="topbar">
    <div class="topbar-row">
      <h1 class="page-title"><?= e($module->descriptor()['icon'] ?? '▸') ?> <span data-i18n="title"><?= e($ruLabels['title']) ?></span></h1>
      <div class="topbar-controls">
        <select class="site-switcher" data-site-switcher data-current-site="<?= e($site) ?>">
          <?= $siteOptionsHtml ?>
        </select>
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
      <a href="../index.php" target="_blank" title="Home">🏠</a>
      &nbsp;|&nbsp; <a href="https://boostore.pro/ru/docs/api-integration/#hotengine-CommerceAPI" target="_blank" data-i18n="api_docs">API Docs</a>
      &nbsp;|&nbsp; <span data-i18n="version">v2.0</span>
      &nbsp;|&nbsp; <?= date('Y-m-d H:i:s') ?>
      &nbsp;|&nbsp; <span data-i18n="site_label">Сайт:</span> <strong><?= e($site) ?></strong>
      &nbsp;|&nbsp; <a href="sync.php?site=<?= urlencode($site) ?>" data-i18n="sync_nav">🔄 Все данные</a>
    </div>
    <?php if (!empty($crumbs)): ?>
    <div class="breadcrumb">
      <?php $first = true; foreach ($crumbs as $crumb):
        $url = $crumb['url'] ?? null;
        $label = $crumb['label'] ?? '';
        $labelKey = $crumb['label_key'] ?? '';
        $fallback = $label !== '' ? $label : ($ruDict[$labelKey] ?? $labelKey);
        if (!$first): ?><span class="crumb-sep">›</span><?php endif; $first = false;
        if ($url !== null && $url !== ''): ?>
          <a href="<?= e($url) ?>"<?= $labelKey !== '' ? ' data-i18n="' . e($labelKey) . '"' : '' ?>><?= e($fallback) ?></a>
        <?php else: ?>
          <span<?= $labelKey !== '' ? ' data-i18n="' . e($labelKey) . '"' : '' ?>><?= e($fallback) ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <div class="content">
