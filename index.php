<?php
// ===================================================================
// Boostore.pro AI Manager v2 — Control Center
// ===================================================================
require __DIR__ . '/system/lib/bootstrap.php';

$modules = ModuleRegistry::all();
$activeSiteFile = BS2_ROOT . '/_active_site.inc';

// Read all module configs
$moduleSites = [];
$allDomains = [];
foreach ($modules as $key => $desc) {
    $file = BS2_ROOT . '/' . $desc['config_file'];
    $sites = ConfigStore::readSites($file);
    $moduleSites[$key] = $sites;
    foreach (array_keys($sites) as $domain) $allDomains[(string)$domain] = true;
}
$allDomains = array_keys($allDomains);
sort($allDomains);
$stylesDefaults = ModuleFactory::defaults('styles');
foreach ($allDomains as $styleDomain) {
    ConfigStore::addDomainToFile(BS2_ROOT . '/_setting_styles.inc', (string)$styleDomain, $stylesDefaults);
}

// Add new domain across all module config files
if (!empty($_POST['new_domain'])) {
    $newDomain = bs_normalize_domain((string)$_POST['new_domain']);
    if ($newDomain !== '') {
        foreach ($modules as $key => $desc) {
            $file = BS2_ROOT . '/' . $desc['config_file'];
            ConfigStore::addDomainToFile($file, $newDomain, ModuleFactory::defaults($key));
        }
        header('Location: index.php?site=' . urlencode($newDomain));
        exit;
    }
}

// Delete domain from all module config files
if (!empty($_POST['delete_domain'])) {
    $delDomain = bs_normalize_domain((string)$_POST['delete_domain']);
    if ($delDomain !== '') {
        foreach ($modules as $key => $desc) {
            $file = BS2_ROOT . '/' . $desc['config_file'];
            ConfigStore::removeDomainFromFile($file, $delDomain);
        }
        if (is_file($activeSiteFile) && trim((string)file_get_contents($activeSiteFile)) === $delDomain) {
            file_put_contents($activeSiteFile, '', LOCK_EX);
        }
    }
    header('Location: index.php');
    exit;
}

// Active site
$activeSite = '';
if (is_file($activeSiteFile)) $activeSite = trim((string)file_get_contents($activeSiteFile));
if (!empty($_GET['site'])) {
    $activeSite = bs_normalize_domain((string)$_GET['site']);
    file_put_contents($activeSiteFile, $activeSite, LOCK_EX);
}

// Reload module sites after possible changes
$moduleSites = [];
foreach ($modules as $key => $desc) {
    $moduleSites[$key] = ConfigStore::readSites(BS2_ROOT . '/' . $desc['config_file']);
}

$firstDomainForModule = function (string $key) use ($moduleSites, $allDomains, $activeSite) {
    if ($activeSite !== '') return $activeSite;
    $sites = $moduleSites[$key] ?? [];
    if (!empty($sites)) return (string)array_key_first($sites);
    return (string)($allDomains[0] ?? 'site.boostore.pro');
};

$i18nJson = json_encode(bs_i18n_data(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
$pageTitle = 'Центр управления — Boostore.pro';
include __DIR__ . '/system/templates/index_page.php';
