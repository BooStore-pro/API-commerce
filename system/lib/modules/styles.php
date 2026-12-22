<?php
// Boostore.pro AI Manager v2 — site CSS style module (Design CSS)

class StylesModule extends BaseModule
{
    public static function settingsDefinitions(): array
    {
        return [
            ['key' => 'key', 'type' => 'text', 'label' => 'lbl_key', 'group' => 'general', 'default' => '', 'mono' => true],
        ];
    }

    public function dataSubdir(): string { return ''; }
    public function apiPath(): string { return 'styles'; }
    public function listKey(): string { return 'styles'; }

    protected function importRecord(array $item, array $ctx): ?array { return null; }
    protected function exportPayload(string $html, array $meta, array $ctx): ?array { return null; }

    protected function cssPath(): string
    {
        return $this->store->baseDir . DIRECTORY_SEPARATOR . 'style.css';
    }

    protected function extractApiError(string $raw): string
    {
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && isset($decoded['error']) && $decoded['error'] !== '' && $decoded['error'] !== null) {
            return is_array($decoded['error']) ? json_encode($decoded['error'], JSON_UNESCAPED_UNICODE) : (string)$decoded['error'];
        }
        return '';
    }

    public function run(): void
    {
        $this->handleSiteActions();
        $action = (string)($_GET['action'] ?? '');
        if ($action === 'get') {
            $this->handleCssDownload();
            return;
        }
        if ($action === 'update') {
            if (!isset($_GET['confirm'])) {
                $this->showCssExportConfirm();
                return;
            }
            $files = isset($_GET['files']) && is_array($_GET['files']) ? array_map('strval', $_GET['files']) : [];
            if (!in_array('style.css', $files, true)) {
                $this->handleCssDashboard('', 'Файл style.css не выбран — отправка отменена.');
                return;
            }
            $this->handleCssUpload();
            return;
        }
        if ($action === 'download') {
            $this->serveLocalCss();
            return;
        }
        $this->handleCssDashboard();
    }

    protected function handleCssDashboard(string $flashOk = '', string $flashError = ''): void
    {
        $saveSuccess = false;
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['save_config'])) {
            $this->config->saveFromPost($_POST, $this->settingsDefs);
            if (isset($_POST['site']) && bs_normalize_domain((string)$_POST['site']) !== '') {
                $postedSite = bs_normalize_domain((string)$_POST['site']);
                if (isset($this->config->sites[$postedSite])) {
                    $this->config->site = $postedSite;
                    $this->config->cfg = $this->config->sites[$postedSite];
                    file_put_contents(BS2_ROOT . '/_active_site.inc', $postedSite, LOCK_EX);
                }
            }
            $this->reloadConfig();
            $saveSuccess = true;
        }
        $path = $this->cssPath();
        $exists = is_file($path);
        $this->render('styles_dashboard', [
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('dashboard'),
            'saveSuccess' => $saveSuccess,
            'apiKeyMissing' => empty($this->cfg['key']),
            'cssExists' => $exists,
            'cssSize' => $exists ? filesize($path) : 0,
            'cssModified' => $exists ? date('Y-m-d H:i:s', filemtime($path)) : '',
            'cssPathLabel' => $this->site . '/style.css',
            'flashOk' => $flashOk,
            'flashError' => $flashError,
            'backUrl' => '../index.php',
        ]);
    }

    protected function showCssExportConfirm(): void
    {
        $path = $this->cssPath();
        if (!is_file($path)) {
            $this->handleCssDashboard('', 'Файл ' . $this->site . '/style.css не найден. Сначала скачайте CSS с сайта.');
            return;
        }
        $this->render('styles_export_confirm', [
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('dashboard'),
            'site' => $this->site,
            'relPath' => $this->site . '/style.css',
            'cssSize' => filesize($path),
            'cssModified' => date('Y-m-d H:i:s', filemtime($path)),
            'backUrl' => '?site=' . urlencode($this->site),
        ]);
    }

    protected function handleCssDownload(): void
    {
        @set_time_limit(300);
        $res = $this->api->rawRequest('GET', 'styles/css', null, 'text/css');
        if (!$res['ok']) {
            $this->handleCssDashboard('', 'Не удалось скачать CSS: ' . $res['error']);
            return;
        }
        $this->store->writeFile($this->cssPath(), $res['raw']);
        $this->handleCssDashboard('CSS скачан с сайта и сохранён в ' . $this->site . '/style.css (' . strlen($res['raw']) . ' символов).');
    }

    protected function handleCssUpload(): void
    {
        @set_time_limit(300);
        $path = $this->cssPath();
        if (!is_file($path)) {
            $this->handleCssDashboard('', 'Файл ' . $this->site . '/style.css не найден. Сначала скачайте CSS с сайта.');
            return;
        }
        $body = $this->store->readFile($path);
        if (trim($body) === '') {
            $this->handleCssDashboard('', 'Файл ' . $this->site . '/style.css пустой — отправка отменена.');
            return;
        }
        $res = $this->api->rawRequest('PUT', 'styles', $body, 'text/css');
        $apiErr = $res['ok'] ? $this->extractApiError($res['raw']) : $res['error'];
        if ($res['ok'] && $apiErr === '') {
            $this->handleCssDashboard('CSS отправлен на сайт — стили обновлены (' . strlen($body) . ' символов).');
        } else {
            $this->handleCssDashboard('', 'Не удалось отправить CSS: ' . ($apiErr !== '' ? $apiErr : 'ошибка API'));
        }
    }

    protected function serveLocalCss(): void
    {
        $path = $this->cssPath();
        if (!is_file($path)) {
            http_response_code(404);
            exit('CSS file not found');
        }
        header('Content-Type: text/css; charset=utf-8');
        header('Content-Disposition: attachment; filename="style-' . preg_replace('/[^a-z0-9._-]+/i', '_', $this->site) . '.css"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function fetchAllImportPages(array $overrides = []): array
    {
        @set_time_limit(300);
        $res = $this->api->rawRequest('GET', 'styles/css', null, 'text/css');
        $error = '';
        $saved = 0;
        if (!$res['ok']) {
            $error = $res['error'] !== '' ? $res['error'] : ('HTTP ' . $res['http']);
        } else {
            $this->store->writeFile($this->cssPath(), $res['raw']);
            $saved = 1;
        }
        return [
            'saved' => $saved,
            'skipped' => 0,
            'total' => 1,
            'pages' => 1,
            'total_pages' => 1,
            'fixes' => [],
            'fix_lang' => '',
            'error' => $error,
        ];
    }

    public function runFullExport(array $overrides = []): array
    {
        @set_time_limit(300);
        $dryRun = !empty($overrides['dry_run']);
        $out = [
            'files' => 0,
            'processed' => 0,
            'created' => 0,
            'updated' => 0,
            'errors' => 0,
            'skipped_exist' => 0,
            'skipped' => 0,
            'batches' => 0,
            'batch_errors' => [],
            'error_details' => [],
            'skipped_details' => [],
        ];
        $path = $this->cssPath();
        if (!is_file($path)) {
            $out['errors'] = 1;
            $out['error_details'][] = 'Файл ' . $this->site . '/style.css не найден';
            return $out;
        }
        $body = $this->store->readFile($path);
        if (trim($body) === '') {
            $out['errors'] = 1;
            $out['error_details'][] = 'Файл ' . $this->site . '/style.css пустой';
            return $out;
        }
        $out['files'] = 1;
        $out['processed'] = 1;
        if ($dryRun) return $out;

        $res = $this->api->rawRequest('PUT', 'styles', $body, 'text/css');
        $apiErr = $res['ok'] ? $this->extractApiError($res['raw']) : $res['error'];
        if ($res['ok'] && $apiErr === '') {
            $out['updated'] = 1;
            $out['batches'] = 1;
        } else {
            $msg = $apiErr !== '' ? $apiErr : ('HTTP ' . $res['http']);
            $out['errors'] = 1;
            $out['batch_errors'][] = $msg;
            $out['error_details'][] = 'style.css: ' . $msg;
        }
        return $out;
    }
}
