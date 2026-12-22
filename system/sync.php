<?php
// ===================================================================
// Boostore.pro AI Manager v2 — Full sync (all sections)
// ===================================================================
require __DIR__ . '/lib/bootstrap.php';

$modules = ModuleRegistry::all();
$activeSiteFile = BS2_ROOT . '/_active_site.inc';

// Resolve current site
$site = '';
if (!empty($_GET['site'])) {
    $site = bs_normalize_domain((string)$_GET['site']);
    if ($site !== '') file_put_contents($activeSiteFile, $site, LOCK_EX);
}
if ($site === '' && is_file($activeSiteFile)) $site = trim((string)file_get_contents($activeSiteFile));
if ($site === '') {
    foreach ($modules as $desc) {
        $s = ConfigStore::readSites(BS2_ROOT . '/' . $desc['config_file']);
        if (!empty($s)) { $site = (string)array_key_first($s); break; }
    }
}
if ($site === '') $site = 'site.boostore.pro';

$allSites = [];
$moduleHasSite = [];
$moduleKeyStatus = [];
foreach ($modules as $key => $desc) {
    $sites = ConfigStore::readSites(BS2_ROOT . '/' . $desc['config_file']);
    foreach (array_keys($sites) as $d) $allSites[(string)$d] = true;
    $moduleHasSite[$key] = isset($sites[$site]);
    $moduleKeyStatus[$key] = $moduleHasSite[$key] ? (string)($sites[$site]['key'] ?? '') : '';
}
$allSites = array_keys($allSites);
sort($allSites);

$action = $_GET['action'] ?? '';
$i18nJson = json_encode(bs_i18n_data(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);

if ($action === 'import_all' || $action === 'export_all') {
    $selected = isset($_GET['modules']) && is_array($_GET['modules']) ? array_map('strval', $_GET['modules']) : [];
    $selected = array_values(array_intersect(array_keys($modules), $selected));
    if (empty($selected)) {
        $flashError = 'sync_no_modules';
        include __DIR__ . '/templates/sync_page.php';
        exit;
    }
    $results = [];
    foreach ($selected as $key) {
        $desc = $modules[$key];
        $module = ModuleFactory::make($key);
        if ($action === 'import_all') {
            $res = ($module instanceof CommentsModule)
                ? $module->fetchAllCommentsImport()
                : $module->fetchAllImportPages();
        } else {
            $overrides = [
                'export_mode' => $_GET['export_mode'] ?? 'all',
                'dry_run' => isset($_GET['dry-run']),
                'text_only' => !empty($_GET['export_text_only']),
            ];
            $res = ($module instanceof CommentsModule)
                ? $module->runFullCommentsExport($overrides)
                : $module->runFullExport($overrides);
        }
        $results[] = [
            'key' => $key,
            'icon' => $desc['icon'] ?? '',
            'color' => $desc['color'] ?? '#00d4ff',
            'result' => $res,
        ];
    }
    $isImport = ($action === 'import_all');
    $exportMode = $_GET['export_mode'] ?? 'all';
    $dryRun = isset($_GET['dry-run']);
    include __DIR__ . '/templates/sync_results.php';
    exit;
}

include __DIR__ . '/templates/sync_page.php';
