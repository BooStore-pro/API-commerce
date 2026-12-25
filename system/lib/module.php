<?php
// Boostore.pro AI Manager v2 — base module (dashboard, import, export pipeline)

abstract class BaseModule
{
    protected $desc;
    protected $key;
    protected $configFile;
    /** @var ConfigStore */
    protected $config;
    protected $site;
    protected $cfg = [];
    /** @var ApiClient */
    protected $api;
    /** @var LocalStore */
    protected $store;
    protected $settingsDefs = [];

    public function __construct(array $desc)
    {
        $this->desc = $desc;
        $this->key = $desc['key'];
        $this->configFile = BS2_ROOT . DIRECTORY_SEPARATOR . $desc['config_file'];
        $this->settingsDefs = static::settingsDefinitions();
        $defaults = ConfigStore::defaultsFromDefinitions($this->settingsDefs);
        $this->config = new ConfigStore($this->configFile, $this->key, $defaults);
        $this->reloadConfig();
        $this->store = new LocalStore(BS2_ROOT . DIRECTORY_SEPARATOR . $this->site . DIRECTORY_SEPARATOR . $this->dataSubdir());
    }

    // ------------------------------------------------------------------
    // Configuration / module metadata
    // ------------------------------------------------------------------

    public static function settingsDefinitions(): array
    {
        return self::baseGeneralSettings();
    }

    public static function baseGeneralSettings(): array
    {
        return [
            ['key' => 'key', 'type' => 'text', 'label' => 'lbl_key', 'group' => 'general', 'default' => '', 'mono' => true],
            ['key' => 'per_page', 'type' => 'int', 'label' => 'lbl_per_page', 'group' => 'general', 'default' => 200, 'min' => 1, 'max' => 2000],
            ['key' => 'send_batch_limit', 'type' => 'int', 'label' => 'lbl_send_limit', 'group' => 'general', 'default' => 200, 'min' => 1, 'max' => 5000],
        ];
    }

    public static function categorySettings(): array
    {
        return [
            ['key' => 'allowed_categories', 'type' => 'category_list', 'label' => 'lbl_categories', 'group' => 'categories', 'default' => [], 'desc' => 'lbl_categories_desc'],
        ];
    }

    public static function folderSettings(bool $planned = false, bool $categoryFolder = false): array
    {
        $out = [];
        if ($planned) $out[] = ['key' => 'planned_separate_folder', 'type' => 'checkbox', 'label' => 'lbl_planned_folder', 'group' => 'folders', 'default' => false];
        if ($categoryFolder) $out[] = ['key' => 'category_folder', 'type' => 'checkbox', 'label' => 'lbl_category_folder', 'group' => 'folders', 'default' => false];
        $out[] = ['key' => 'import_only_named', 'type' => 'checkbox', 'label' => 'lbl_import_only_named', 'group' => 'folders', 'default' => true];
        return $out;
    }

    public static function dateStatusSettings(bool $planned = false): array
    {
        $defs = [
            [
                'key' => 'date_mode', 'type' => 'select', 'label' => 'lbl_date_mode', 'group' => 'export', 'default' => '',
                'options' => ['' => 'lbl_date_meta', 'fixed' => 'lbl_date_fixed_mode', 'offset' => 'lbl_date_offset_mode'],
                'translate_options' => true,
            ],
            ['key' => 'date_fixed', 'type' => 'date', 'label' => 'lbl_date_fixed_label', 'group' => 'export', 'default' => ''],
            ['key' => 'date_offset_base', 'type' => 'date', 'label' => 'lbl_date_base', 'group' => 'export', 'default' => ''],
            ['key' => 'date_offset_days', 'type' => 'int', 'label' => 'lbl_date_offset_days', 'group' => 'export', 'default' => 1, 'min' => 0, 'max' => 365],
        ];
        if ($planned) {
            $defs[] = [
                'key' => 'override_planned', 'type' => 'select', 'label' => 'lbl_override_planned', 'group' => 'export', 'default' => '',
                'options' => ['' => 'lbl_not_set', '0' => 'lbl_planned_0', '1' => 'lbl_planned_1'],
                'translate_options' => true,
            ];
        }
        $defs[] = [
            'key' => 'status_mode', 'type' => 'select', 'label' => 'lbl_status_mode', 'group' => 'export', 'default' => '',
            'options' => ['' => 'lbl_status_meta', 'override' => 'lbl_status_override'],
            'translate_options' => true,
        ];
        $defs[] = [
            'key' => 'status_override', 'type' => 'select', 'label' => 'lbl_status_value', 'group' => 'export', 'default' => '1',
            'options' => ['1' => 'lbl_status_published', '0' => 'lbl_status_hidden'],
            'translate_options' => true,
        ];
        return $defs;
    }

    public static function referenceLangSetting(string $default = 'pl'): array
    {
        $options = [];
        foreach (bs_reference_langs() as $lang) $options[$lang] = strtoupper($lang) . ' (' . $lang . ')';
        return [
            'key' => 'reference_lang', 'type' => 'select', 'label' => 'lbl_ref_lang', 'group' => 'fixes', 'default' => $default,
            'options' => $options, 'translate_options' => false,
        ];
    }

    public static function fixSettings(): array
    {
        $defs = [];
        foreach (static::fixFieldMap() as $key => $meta) {
            $defs[] = [
                'key' => 'fix_' . $key, 'type' => 'checkbox', 'label' => $meta,
                'raw_label' => true, 'group' => 'fixes', 'default' => false,
            ];
        }
        return $defs;
    }

    /**
     * Map of fix "slug" => meta field name for reference synchronization.
     * Example: ['multilangid' => 'multilangid', 'stock' => 'stock_status']
     */
    public static function fixFieldMap(): array
    {
        return [];
    }

    public function dataSubdir(): string
    {
        return $this->key;
    }

    abstract public function apiPath(): string;

    public function listKey(): string
    {
        return $this->key;
    }

    public function envelopeKey(): string
    {
        return $this->listKey();
    }

    public function responseItemKeys(): array
    {
        return [];
    }

    public function hasCategories(): bool
    {
        return false;
    }

    public function plannedOverride(): bool
    {
        return false;
    }

    public function plannedFolderSupport(): bool
    {
        return false;
    }

    public function categoryFolderSupport(): bool
    {
        return false;
    }

    public function importOnlyNamedSupport(): bool
    {
        return false;
    }

    public function referenceFixSupport(): bool
    {
        return !empty(static::fixFieldMap());
    }

    public function categoryFilterRequiresKnown(): bool
    {
        return true;
    }

    public function exportCategoryFilter(): bool
    {
        return $this->hasCategories();
    }

    public function exportIdFlagKeys(): array
    {
        return [];
    }

    public function exportParentIdFlagKeys(): array
    {
        return [];
    }

    public function exportParentNameFlagKeys(): array
    {
        return [];
    }

    public function labels(): array
    {
        return $this->desc['labels'] ?? ['ru' => ['title' => '', 'entity' => '', 'plural' => '']];
    }

    public function descriptor(): array
    {
        return $this->desc;
    }

    public function site(): string
    {
        return $this->site;
    }

    public function cfg(string $key, $default = null)
    {
        return $this->config->get($key, $default);
    }

    public function configStore(): ConfigStore
    {
        return $this->config;
    }

    public function store(): LocalStore
    {
        return $this->store;
    }

    public function reloadConfig(): void
    {
        $this->site = $this->config->site;
        $this->cfg = $this->config->cfg;
        $this->api = new ApiClient($this->site, (string)($this->cfg['key'] ?? ''));
        if (isset($this->store)) {
            $this->store = new LocalStore(BS2_ROOT . DIRECTORY_SEPARATOR . $this->site . DIRECTORY_SEPARATOR . $this->dataSubdir());
        }
    }

    // ------------------------------------------------------------------
    // Entry point
    // ------------------------------------------------------------------

    public function run(): void
    {
        $this->handleSiteActions();
        $action = $_GET['action'] ?? '';
        if ($action === 'get') {
            $this->handleImport();
        } elseif ($action === 'update') {
            $this->handleExport();
        } else {
            $this->handleDashboard();
        }
    }

    protected function handleSiteActions(): void
    {
        $action = $_GET['action'] ?? '';
        if ($action === 'add_site' && !empty($_GET['site'])) {
            $newSite = bs_normalize_domain((string)$_GET['site']);
            if ($newSite !== '' && !isset($this->config->sites[$newSite])) {
                $defaults = ConfigStore::defaultsFromDefinitions($this->settingsDefs);
                $defaults['key'] = isset($_GET['api_key']) ? bs_str($_GET['api_key']) : '';
                $this->config->sites[$newSite] = $defaults;
                $this->config->save();
            }
            $params = $_GET;
            unset($params['action'], $params['api_key'], $params['site']);
            $params['site'] = $newSite;
            $params['added'] = '1';
            bs_redirect('?' . bs_query_url($params));
        }
        if ($action === 'delete_site' && !empty($_GET['site'])) {
            $delSite = bs_normalize_domain((string)$_GET['site']);
            if (isset($this->config->sites[$delSite])) {
                unset($this->config->sites[$delSite]);
                if (empty($this->config->sites)) {
                    $defaults = ConfigStore::defaultsFromDefinitions($this->settingsDefs);
                    $this->config->sites['site.boostore.pro'] = $defaults;
                }
                $this->config->save();
            }
            $first = array_key_first($this->config->sites);
            bs_redirect('?site=' . urlencode((string)$first));
        }
    }

    // ------------------------------------------------------------------
    // Rendering helpers
    // ------------------------------------------------------------------

    protected function render(string $template, array $vars = []): void
    {
        $module = $this;
        $vars['module'] = $this;
        $vars['site'] = $this->site;
        $vars['cfg'] = $this->cfg;
        $vars['pageTitle'] = $vars['pageTitle'] ?? $this->labels()['ru']['title'];
        $vars['crumbs'] = $vars['crumbs'] ?? [];
        $siteQ = urlencode($this->site());
        $backMap = [
            'dashboard' => '../index.php',
            'import_form' => '?site=' . $siteQ,
            'import_results' => '?action=get&site=' . $siteQ,
            'export_step1' => '?site=' . $siteQ,
            'export_step2' => '?action=update&site=' . $siteQ,
            'export_step3' => '?action=update&site=' . $siteQ,
            'comments_import_form' => '?site=' . $siteQ,
            'comments_import_results' => '?action=get&site=' . $siteQ,
            'comments_export_step1' => '?site=' . $siteQ,
            'comments_export_step2' => '?action=update&site=' . $siteQ,
            'comments_export_step3' => '?action=update&site=' . $siteQ,
        ];
        $vars['backUrl'] = $vars['backUrl'] ?? ($backMap[$template] ?? null);
        extract($vars, EXTR_SKIP);
        include BS2_SYSTEM . '/templates/header.php';
        include BS2_SYSTEM . '/templates/' . $template . '.php';
        include BS2_SYSTEM . '/templates/footer.php';
    }

    protected function crumbs(string $stage = 'dashboard', array $extra = []): array
    {
        $site = urlencode($this->site);
        $labelsRu = $this->labels()['ru'];
        $crumbTitle = preg_replace('/\s*—\s*Boostore\.pro\s*$/u', '', (string)($labelsRu['title'] ?? ''));
        $crumbs = [
            ['label_key' => 'home', 'url' => '../index.php'],
            ['label' => $crumbTitle, 'url' => '?site=' . $site],
        ];
        if ($stage === 'import_form' || $stage === 'import_results') {
            if ($stage === 'import_results') {
                $crumbs[] = ['label_key' => 'import', 'url' => '?action=get&site=' . $site];
            }
        } elseif ($stage === 'export_step1') {
            // nothing extra
        } elseif ($stage === 'export_step2') {
            $crumbs[] = ['label_key' => 'export', 'url' => '?action=update&site=' . $site];
            $crumbs[] = ['label_key' => 'file_selection', 'url' => null];
        } elseif ($stage === 'export_step3') {
            $crumbs[] = ['label_key' => 'export', 'url' => '?action=update&site=' . $site];
            $crumbs[] = ['label_key' => 'result_label', 'url' => null];
        }
        return array_merge($crumbs, $extra);
    }

    // ------------------------------------------------------------------
    // Dashboard
    // ------------------------------------------------------------------

    protected function handleDashboard(): void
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
        $this->render('dashboard', [
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('dashboard'),
            'activeAction' => '',
            'saveSuccess' => $saveSuccess,
            'apiKeyMissing' => empty($this->cfg['key']),
        ]);
    }

    protected function renderSettingsField(array $def, $value): string
    {
        $key = $def['key'];
        $type = $def['type'] ?? 'text';
        $label = $def['label'] ?? $key;
        $raw = !empty($def['raw_label']);
        $labelHtml = $raw ? e($label) : '<span data-i18n="' . e($label) . '">' . e($label) . '</span>';

        if ($type === 'checkbox') {
            $checked = !empty($value) ? ' checked' : '';
            return '<div class="form-check"><input type="hidden" name="' . e($key) . '" value="0">'
                . '<input type="checkbox" name="' . e($key) . '" id="chk_' . e($key) . '" value="1"' . $checked . '>'
                . '<label for="chk_' . e($key) . '">' . $labelHtml . '</label></div>';
        }
        if ($type === 'int') {
            $min = isset($def['min']) ? ' min="' . (int)$def['min'] . '"' : '';
            $max = isset($def['max']) ? ' max="' . (int)$def['max'] . '"' : '';
            return '<div class="field"><label>' . $labelHtml . '</label><input type="number" name="' . e($key) . '" value="' . e((string)$value) . '"' . $min . $max . '></div>';
        }
        if ($type === 'date') {
            return '<div class="field"><label>' . $labelHtml . '</label><input type="date" name="' . e($key) . '" value="' . e((string)$value) . '"></div>';
        }
        if ($type === 'select') {
            $html = '<div class="field"><label>' . $labelHtml . '</label><select name="' . e($key) . '">';
            $translate = !empty($def['translate_options']);
            foreach (($def['options'] ?? []) as $optVal => $optLabel) {
                $sel = ((string)$value === (string)$optVal) ? ' selected' : '';
                if ($translate) {
                    $html .= '<option value="' . e($optVal) . '"' . $sel . ' data-i18n="' . e($optLabel) . '">' . e($optLabel) . '</option>';
                } else {
                    $html .= '<option value="' . e($optVal) . '"' . $sel . '>' . e($optLabel) . '</option>';
                }
            }
            $html .= '</select></div>';
            return $html;
        }
        if ($type === 'category_list') {
            $cats = is_array($value) ? $value : [];
            $html = '<div class="category-editor" data-category-editor>';
            $html .= '<div class="cat-head"><span data-i18n="lbl_cat_id">ID</span><span data-i18n="lbl_cat_name">Имя категории</span><span></span></div>';
            $html .= '<div class="cat-rows" data-cat-rows>';
            foreach ($cats as $cid => $cname) {
                $html .= $this->categoryRowHtml((string)$cid, (string)$cname);
            }
            $html .= '</div>';
            $html .= '<button type="button" class="btn btn-sm btn-primary" data-add-cat-row data-i18n="lbl_add_category">+ Добавить категорию</button>';
            $html .= '</div>';
            return $html;
        }
        if ($type === 'page_types') {
            $options = $def['options'] ?? [];
            $selected = is_array($value) ? $value : [];
            $html = '<div class="check-grid">';
            foreach ($options as $optVal => $optLabel) {
                $checked = in_array((string)$optVal, $selected, true) ? ' checked' : '';
                $html .= '<label class="form-check-inline"><input type="checkbox" name="' . e($key) . '[]" value="' . e($optVal) . '"' . $checked . '> ' . e($optLabel) . '</label>';
            }
            $html .= '</div>';
            return $html;
        }
        // text
        $mono = !empty($def['mono']) ? ' style="font-family:monospace;"' : '';
        return '<div class="field"><label>' . $labelHtml . '</label><input type="text" name="' . e($key) . '" value="' . e((string)$value) . '"' . $mono . '></div>';
    }

    protected function categoryRowHtml(string $id, string $name): string
    {
        return '<div class="cat-row">'
            . '<input type="text" name="cat_id[]" value="' . e($id) . '" class="input-sm">'
            . '<input type="text" name="cat_name[]" value="' . e($name) . '">'
            . '<button type="button" class="btn btn-sm btn-danger" data-remove-row>✕</button>'
            . '</div>';
    }

    public function renderSettingsForm(): string
    {
        $html = '<form method="post" class="settings-form">';
        $html .= '<input type="hidden" name="site" value="' . e($this->site) . '">';
        $groups = [];
        foreach ($this->settingsDefs as $def) {
            $groups[$def['group'] ?? 'general'][] = $def;
        }
        $groupLabels = [
            'general' => 'lbl_general', 'categories' => 'lbl_categories', 'folders' => 'lbl_folder_structure',
            'import' => 'lbl_import_settings', 'export' => 'lbl_export_settings', 'fixes' => 'lbl_fix_title',
            'fields' => 'lbl_export_fields', 'extra' => 'lbl_general',
        ];
        foreach ($groups as $group => $defs) {
            if ($group === 'general') continue;
            $html .= '<hr><h3 class="settings-group-title"><span data-i18n="' . e($groupLabels[$group] ?? $group) . '">' . e($groupLabels[$group] ?? $group) . '</span></h3>';
            if ($group === 'categories') {
                $html .= '<p class="muted"><span data-i18n="lbl_categories_desc">Только эти категории будут получены и отправлены. Если список пуст — обрабатываются все.</span></p>';
            }
            if ($group === 'fixes' && $this->referenceFixSupport()) {
                $html .= '<p class="muted"><span data-i18n="lbl_fix_desc">Какие поля автоматически синхронизировать с эталонной записью (по slug)</span></p>';
            }
            $html .= '<div class="form-row wrap">';
            foreach ($defs as $def) {
                // excluded: reference_lang belongs to fixes group, render within fixes
                $value = $this->config->get($def['key'], $def['default'] ?? null);
                $html .= $this->renderSettingsField($def, $value);
            }
            $html .= '</div>';
        }
        // general group (API key + limits)
        $html .= '<hr><h3 class="settings-group-title"><span data-i18n="lbl_general">Общие настройки</span></h3>';
        if (!empty($this->cfg['key'])) {
            $html .= '<p class="muted">' . str_replace('{site}', e($this->site), '<span data-i18n="api_note">⚠ Ключ доступа для текущего сайта <strong>{site}</strong>.</span>') . '</p>';
        }
        $html .= '<div class="form-row wrap">';
        foreach (($groups['general'] ?? []) as $def) {
            $value = $this->config->get($def['key'], $def['default'] ?? null);
            $html .= $this->renderSettingsField($def, $value);
        }
        $html .= '</div>';
        $html .= '<hr><div class="form-actions"><button type="submit" name="save_config" value="1" class="btn btn-success" data-i18n="save">💾 Сохранить конфигурацию</button></div>';
        $html .= '</form>';
        return $html;
    }

    // ------------------------------------------------------------------
    // Import
    // ------------------------------------------------------------------

    protected function parseImportParams(): array
    {
        $p = [];
        $p['per_page'] = isset($_GET['per_page']) ? max(1, min(2000, (int)$_GET['per_page'])) : (int)($this->cfg['per_page'] ?? 200);
        $p['date_after'] = bs_str($_GET['date_after'] ?? '');
        $p['date_before'] = bs_str($_GET['date_before'] ?? '');
        $p['lang'] = bs_str($_GET['lang'] ?? '');
        $p['id_min'] = isset($_GET['id_min']) && is_numeric($_GET['id_min']) ? (int)$_GET['id_min'] : 0;
        $p['id_max'] = isset($_GET['id_max']) && is_numeric($_GET['id_max']) ? (int)$_GET['id_max'] : 0;
        $searchRaw = $_GET['search'] ?? [];
        $p['search'] = bs_array_strings($searchRaw);
        $p['ids'] = bs_array_ints($_GET['ids'] ?? '');
        $p['page'] = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;

        if ($this->importOnlyNamedSupport()) {
            $p['import_only_named'] = array_key_exists('import_only_named', $_GET)
                ? bs_bool_from_post($_GET, 'import_only_named', true)
                : (bool)($this->cfg['import_only_named'] ?? true);
        } else {
            $p['import_only_named'] = false;
        }

        if ($this->plannedFolderSupport()) {
            $p['planned_folder'] = array_key_exists('planned_folder', $_GET)
                ? !empty($_GET['planned_folder'])
                : (bool)($this->cfg['planned_separate_folder'] ?? false);
        } else {
            $p['planned_folder'] = false;
        }
        if ($this->categoryFolderSupport()) {
            $p['category_folder'] = array_key_exists('category_folder', $_GET)
                ? !empty($_GET['category_folder'])
                : (bool)($this->cfg['category_folder'] ?? false);
        } else {
            $p['category_folder'] = false;
        }

        $cats = $this->cfg['allowed_categories'] ?? [];
        if (!is_array($cats)) $cats = [];
        if (isset($_GET['cats_configured'])) {
            $parsed = [];
            $catRows = (isset($_GET['cat']) && is_array($_GET['cat'])) ? $_GET['cat'] : [];
            foreach ($catRows as $gc) {
                if (!is_array($gc)) continue;
                $cid = (int)($gc['id'] ?? 0);
                $cnm = trim((string)($gc['name'] ?? ''));
                if ($cid > 0 || $cnm !== '') $parsed[$cid] = $cnm !== '' ? $cnm : ('cat_' . $cid);
            }
            $cats = $parsed;
        }
        $p['allowed_categories'] = $cats;
        return $p;
    }

    protected function handleImport(): void
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '256M');

        $p = $this->parseImportParams();
        if (!isset($_GET['confirm'])) {
            $this->render('import_form', [
                'pageTitle' => $this->labels()['ru']['title'],
                'crumbs' => $this->crumbs('import_form'),
                'activeAction' => 'get',
                'params' => $p,
            ]);
            return;
        }

        $requestedPage = max(1, $p['page']);
        $perPage = $p['per_page'];
        $query = $this->buildImportQuery($p, $requestedPage);
        $res = $this->api->get($this->apiPath(), $query);

        $fetchError = null;
        $items = null;
        $totalItems = 0;
        $totalPages = 1;

        if (!$res['ok']) {
            $fetchError = $res['error'] !== '' ? $res['error'] : 'HTTP ' . $res['http'];
        } else {
            $data = is_array($res['data']) ? $res['data'] : [];
            $listKey = $this->listKey();
            if (isset($data[$listKey]) && is_array($data[$listKey])) {
                $items = array_values($data[$listKey]);
                $totalItems = (int)($data['total'] ?? count($items));
                $totalPages = max(1, (int)($data['total_pages'] ?? 1));
            } else {
                $fetchError = 'Unexpected API response format: ' . mb_substr($res['raw'], 0, 500);
            }
        }

        $saved = [];
        $skipped = 0;
        $fixes = [];
        $fixLang = '';
        $descBad = [];

        if ($items !== null && !$fetchError) {
            if (count($items) > $perPage) {
                $allCount = count($items);
                $offset = ($requestedPage - 1) * $perPage;
                $items = array_slice($items, $offset, $perPage);
                $totalItems = $allCount;
                $totalPages = max(1, (int)ceil($allCount / $perPage));
            }

            if (!empty($p['search'])) {
                $items = array_values(array_filter($items, function ($it) use ($p) {
                    $name = (string)($it['name'] ?? ($it['slug'] ?? ''));
                    foreach ($p['search'] as $term) {
                        if (mb_stripos($name, $term) !== false) return true;
                    }
                    return false;
                }));
            }
            if (!empty($p['ids'])) {
                $items = array_values(array_filter($items, function ($it) use ($p) {
                    return in_array((int)($it['id'] ?? 0), $p['ids'], true);
                }));
            }
            if ($p['id_min'] > 0 || $p['id_max'] > 0) {
                $items = array_values(array_filter($items, function ($it) use ($p) {
                    $id = (int)($it['id'] ?? 0);
                    if ($p['id_min'] > 0 && $id < $p['id_min']) return false;
                    if ($p['id_max'] > 0 && $id > $p['id_max']) return false;
                    return true;
                }));
            }

            $this->storeImportItems($items, $p, $saved, $skipped);

            if ($this->referenceFixSupport() && !empty($saved)) {
                [$fixes, $fixLang] = $this->applyImportReferenceFixes($saved);
            }

            foreach ($saved as $rec) {
                $this->store->forgetMeta($rec['abs_path']);
            }
        }

        $groups = [];
        foreach ($saved as $rec) {
            $groups[(string)$rec['slug']][] = $rec;
        }
        $checkFields = $this->groupCheckFields();
        foreach ($groups as $slug => $recs) {
            $checks = [];
            $allOk = true;
            foreach ($checkFields as $f) {
                $vals = [];
                foreach ($recs as $r) {
                    $vals[] = (string)($r[$f] ?? ($r['meta'][$f] ?? ''));
                }
                $uniq = array_values(array_unique($vals));
                $ok = count($uniq) === 1;
                if (!$ok) $allOk = false;
                $checks[$f] = ['ok' => $ok, 'vals' => $uniq];
            }
            $lens = array_map(function ($r) { return (int)$r['descLen']; }, $recs);
            $min = min($lens); $max = max($lens);
            $okLen = $min * 2 >= $max;
            if (!$okLen) $allOk = false;
            $checks['descLen'] = ['ok' => $okLen, 'vals' => ['min:' . $min, 'max:' . $max]];
            if (!$okLen) $descBad[$slug] = ['min' => $min, 'max' => $max, 'arts' => $recs];
            $groups[$slug] = ['recs' => $recs, 'checks' => $checks, 'ok' => $allOk];
        }

        $this->render('import_results', [
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('import_results'),
            'activeAction' => 'get',
            'params' => $p,
            'query' => $query,
            'requestedPage' => $requestedPage,
            'perPage' => $perPage,
            'totalItems' => $totalItems,
            'totalPages' => $totalPages,
            'fetchError' => $fetchError,
            'groups' => $groups,
            'savedCount' => count($saved),
            'skipped' => $skipped,
            'fixes' => $fixes,
            'fixLang' => $fixLang,
            'descBad' => $descBad,
            'checkFields' => array_merge($checkFields, ['descLen']),
        ]);
    }

    protected function buildImportQuery(array $p, int $page): array
    {
        $q = ['per_page' => $p['per_page'], 'page' => $page];
        if ($this->hasCategories()) {
            $ids = [];
            $names = [];
            foreach (($p['allowed_categories'] ?? []) as $cid => $cname) {
                $cid = (int)$cid;
                $cname = trim((string)$cname);
                $clean = preg_replace('/^cat_/', '', $cname);
                if ($cid > 0) $ids[] = $cid;
                elseif ($cname !== '' && $clean !== '') $names[] = $cname;
            }
            if (!empty($ids)) $q['category_id'] = implode(',', $ids);
            if (!empty($names)) $q['category'] = implode(',', $names);
        }
        if ($p['date_after'] !== '') $q['date_after'] = $p['date_after'];
        if ($p['date_before'] !== '') $q['date_before'] = $p['date_before'];
        if ($p['lang'] !== '') $q['lang'] = $p['lang'];
        if ($p['id_min'] > 0) $q['id_min'] = $p['id_min'];
        if ($p['id_max'] > 0) $q['id_max'] = $p['id_max'];
        return $q;
    }

    /** Returns [categoryId, categoryName] for the imported item (for allowed-category filtering). */
    protected function importItemCategory(array $item): array
    {
        return [(int)($item['category_id'] ?? 0), (string)($item['category_name'] ?? ($item['category'] ?? ''))];
    }

    /**
     * Build local record from API item.
     * Returns ['filename','subdir','html','meta','preview','summary'=>[optional]] or null to skip.
     */
    abstract protected function importRecord(array $item, array $ctx): ?array;

    protected function groupCheckFields(): array
    {
        return array_values(array_unique(static::fixFieldMap()));
    }

    // ------------------------------------------------------------------
    // Reference fixes
    // ------------------------------------------------------------------

    protected function resolveFixEnabled(array $input, string $prefix, string $fixKey): bool
    {
        $default = (bool)($this->cfg['fix_' . $fixKey] ?? false);
        $candidates = ['fix_' . $fixKey, $prefix . '_fix_' . $fixKey, 'export_fix_' . $fixKey, 'import_fix_' . $fixKey];
        foreach ($candidates as $k) {
            if (array_key_exists($k, $input)) {
                $v = $input[$k];
                if (is_array($v)) return !empty($v);
                return $v === '1' || $v === 1 || $v === 'on' || $v === true || $v === 'true';
            }
        }
        return $default;
    }

    protected function enabledFixMetaFields(array $input, string $prefix): array
    {
        $out = [];
        foreach (static::fixFieldMap() as $fixKey => $metaField) {
            if ($this->resolveFixEnabled($input, $prefix, $fixKey)) $out[] = $metaField;
        }
        return $out;
    }

    public function fixEnabledForForm(array $input, string $prefix, string $fixKey): bool
    {
        return $this->resolveFixEnabled($input, $prefix, $fixKey);
    }

    protected function applyImportReferenceFixes(array &$saved, ?array $input = null): array
    {
        if ($input === null) $input = $_GET;
        $refLang = bs_str($input['import_ref_lang'] ?? ($input['ref_lang'] ?? ($this->cfg['reference_lang'] ?? 'ru')));
        if ($refLang === '') $refLang = 'ru';
        $metaFields = $this->enabledFixMetaFields($input, 'import');
        if (empty($metaFields)) return [[], ''];

        $groups = [];
        foreach ($saved as $i => $rec) {
            $slug = (string)$rec['slug'];
            if ($slug === '') $slug = (string)$rec['title'];
            if ($slug === '') continue;
            $groups[$slug][] = $i;
        }
        $fixes = [];
        foreach ($groups as $slug => $idxs) {
            if (count($idxs) < 2) continue;
            $refIdx = null;
            foreach ($idxs as $i) {
                if ((string)$saved[$i]['language'] === $refLang) { $refIdx = $i; break; }
            }
            if ($refIdx === null) continue;
            $ref = $saved[$refIdx];
            foreach ($idxs as $i) {
                if ($i === $refIdx) continue;
                $rec = &$saved[$i];
                $changes = [];
                foreach ($metaFields as $mf) {
                    $old = (string)($rec['meta'][$mf] ?? ($rec[$mf] ?? ''));
                    if ($mf === 'multilangid') {
                        $refId = (int)($ref['meta']['id'] ?? $ref['id'] ?? 0);
                        if ($refId > 0 && ($old === '' || (int)$old === 0)) $changes[$mf] = (string)$refId;
                        continue;
                    }
                    $new = (string)($ref['meta'][$mf] ?? ($ref[$mf] ?? ''));
                    if ($old !== $new) $changes[$mf] = $new;
                }
                if (!empty($changes)) {
                    $html = $this->store->readFile($rec['abs_path']);
                    foreach ($changes as $mf => $newVal) {
                        if ($html !== '') $html = HtmlDocument::replaceMeta($html, $mf, $newVal);
                        $rec['meta'][$mf] = $newVal;
                        if (array_key_exists($mf, $rec)) $rec[$mf] = $newVal;
                    }
                    if ($html !== '') {
                        $this->store->writeFile($rec['abs_path'], $html);
                        $this->store->forgetMeta($rec['abs_path']);
                    }
                    $fixes[] = '[' . $rec['language'] . '] #' . $rec['id'] . ' — исправлен по ' . $refLang;
                }
                unset($rec);
            }
        }
        return [$fixes, $refLang];
    }

    protected function buildExportFixMap(array $files, array $metaFields, string $refLang): array
    {
        if (empty($metaFields)) return [];
        $scan = [];
        foreach ($files as $file) {
            $meta = $this->store->getMeta($file);
            $slug = trim((string)($meta['slug'] ?? ''));
            $lang = (string)($meta['language'] ?? 'ru');
            $group = $slug !== '' ? $slug : (string)($meta['name'] ?? '');
            if ($group === '') continue;
            $scan[$group][] = ['file' => $file, 'lang' => $lang, 'meta' => $meta];
        }
        $fixMap = [];
        foreach ($scan as $group => $recs) {
            $ref = null;
            foreach ($recs as $r) {
                if ((string)$r['lang'] === $refLang) { $ref = $r; break; }
            }
            if (!$ref) continue;
            $refId = (int)($ref['meta']['id'] ?? 0);
            if ($refId > 0 && in_array('multilangid', $metaFields, true)) {
                $old = (string)($ref['meta']['multilangid'] ?? '');
                if ($old === '' || (int)$old === 0) $fixMap[$ref['file']]['multilangid'] = (string)$refId;
            }
            foreach ($recs as $r) {
                if ((string)$r['lang'] === $refLang) continue;
                $changes = [];
                foreach ($metaFields as $mf) {
                    $old = (string)($r['meta'][$mf] ?? '');
                    if ($mf === 'multilangid') {
                        if ($refId > 0 && ($old === '' || (int)$old === 0)) $changes[$mf] = (string)$refId;
                        continue;
                    }
                    $new = (string)($ref['meta'][$mf] ?? '');
                    if ($old !== $new) $changes[$mf] = $new;
                }
                if (!empty($changes)) {
                    $fixMap[$r['file']] = array_merge($fixMap[$r['file']] ?? [], $changes);
                }
            }
        }
        return $fixMap;
    }

    // ------------------------------------------------------------------
    // Export
    // ------------------------------------------------------------------

    protected function parseExportParams(): array
    {
        $p = [];
        $p['batch'] = isset($_GET['batch']) ? max(1, (int)$_GET['batch']) : (int)($this->cfg['send_batch_limit'] ?? 200);
        $p['search'] = bs_array_strings($_GET['s'] ?? []);
        $p['lang'] = bs_str($_GET['lang'] ?? '');
        $p['id_min'] = isset($_GET['id_min']) && is_numeric($_GET['id_min']) ? (int)$_GET['id_min'] : 0;
        $p['id_max'] = isset($_GET['id_max']) && is_numeric($_GET['id_max']) ? (int)$_GET['id_max'] : 0;
        $p['dry_run'] = isset($_GET['dry-run']);
        $p['date_mode'] = bs_str($_GET['date_mode'] ?? ($this->cfg['date_mode'] ?? ''));
        $p['date_fixed'] = bs_str($_GET['date_fixed'] ?? ($this->cfg['date_fixed'] ?? ''));
        $p['date_offset_base'] = bs_str($_GET['date_offset_base'] ?? ($this->cfg['date_offset_base'] ?? ''));
        $p['date_offset_days'] = isset($_GET['date_offset_days']) ? (int)$_GET['date_offset_days'] : (int)($this->cfg['date_offset_days'] ?? 1);
        if ($this->plannedOverride()) {
            if (array_key_exists('override_planned', $_GET)) {
                $p['override_planned'] = $_GET['override_planned'] !== '' ? (int)$_GET['override_planned'] : null;
            } else {
                $cfgVal = (string)($this->cfg['override_planned'] ?? '');
                $p['override_planned'] = $cfgVal !== '' ? (int)$cfgVal : null;
            }
        } else {
            $p['override_planned'] = null;
        }
        $p['status_mode'] = bs_str($_GET['status_mode'] ?? ($this->cfg['status_mode'] ?? ''));
        $p['status_override'] = isset($_GET['status_override']) ? (int)$_GET['status_override'] : (int)($this->cfg['status_override'] ?? 1);
        $p['export_mode'] = bs_str($_GET['export_mode'] ?? 'all');
        if (!in_array($p['export_mode'], ['all', 'insert', 'update'], true)) $p['export_mode'] = 'all';
        $p['text_only'] = !empty($_GET['export_text_only']);
        $p['ref_lang'] = bs_str($_GET['export_ref_lang'] ?? ($this->cfg['reference_lang'] ?? 'ru'));
        if ($p['ref_lang'] === '') $p['ref_lang'] = 'ru';
        $p['fix_meta_fields'] = $this->enabledFixMetaFields($_GET, 'export');

        // Export field flags
        $p['flag_id'] = $this->resolveExportFlag($_GET, $this->exportIdFlagKeys(), false);
        $p['flag_parent_id'] = $this->resolveExportFlag($_GET, $this->exportParentIdFlagKeys(), false);
        $p['flag_parent_name'] = $this->resolveExportFlag($_GET, $this->exportParentNameFlagKeys(), true);

        // Category filter from step 2
        $p['export_categories'] = null; // null = all
        if (isset($_GET['export_cats_configured']) && isset($_GET['export_cat']) && is_array($_GET['export_cat'])) {
            $map = [];
            foreach ($_GET['export_cat'] as $ec) {
                if (!is_array($ec)) continue;
                if (!isset($ec['checked']) || $ec['checked'] != '1') continue;
                $id = (int)($ec['id'] ?? 0);
                $name = trim((string)($ec['name'] ?? ''));
                if ($id > 0 || $name !== '') $map[$id] = $name !== '' ? $name : ('cat_' . $id);
            }
            if (!empty($map)) $p['export_categories'] = $map;
        }
        return $p;
    }

    protected function resolveExportFlag(array $input, array $keys, bool $default): bool
    {
        foreach ($keys as $k) {
            if (array_key_exists($k, $input)) {
                $v = $input[$k];
                return !($v === '0' || $v === 0 || $v === false || $v === '' || $v === 'false');
            }
        }
        if (!empty($keys)) {
            $first = $keys[0];
            if (array_key_exists($first, $this->cfg)) return (bool)$this->cfg[$first];
        }
        return $default;
    }

    protected function handleExport(): void
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '256M');
        $p = $this->parseExportParams();

        if (!isset($_GET['confirm'])) {
            $this->render('export_step1', [
                'pageTitle' => $this->labels()['ru']['title'],
                'crumbs' => $this->crumbs('export_step1'),
                'activeAction' => 'update',
                'params' => $p,
            ]);
            return;
        }

        if (($_GET['step'] ?? '') === '2') {
            $allFiles = $this->store->allHtmlFiles();
            $filters = [
                'lang' => $p['lang'],
                'search' => $p['search'],
                'id_min' => $p['id_min'],
                'id_max' => $p['id_max'],
            ];
            $files = $this->store->filterFiles($allFiles, $filters);
            $forward = $_GET;
            unset($forward['step'], $forward['files'], $forward['all_files']);
            $this->render('export_step2', [
                'pageTitle' => $this->labels()['ru']['title'],
                'crumbs' => $this->crumbs('export_step2'),
                'activeAction' => 'update',
                'params' => $p,
                'files' => $files,
                'forwardParams' => $forward,
            ]);
            return;
        }

        // Step 3 (or direct confirm) — process files
        $filters = [
            'lang' => $p['lang'],
            'search' => $p['search'],
            'id_min' => $p['id_min'],
            'id_max' => $p['id_max'],
        ];
        $fromStep2 = isset($_GET['files']) && is_array($_GET['files']);
        if (!empty($_GET['all_files'])) {
            $files = $this->store->filterFiles($this->store->allHtmlFiles(), $filters);
        } elseif ($fromStep2) {
            $files = $this->store->filesFromRelative($_GET['files']);
        } elseif (($_GET['step'] ?? '') === '3') {
            $files = [];
        } else {
            $files = $this->store->filterFiles($this->store->allHtmlFiles(), $filters);
        }
        $files = array_slice(array_values($files), 0, $p['batch']);

        $fixMap = $this->buildExportFixMap($files, $p['fix_meta_fields'], $p['ref_lang']);
        $slugDateMap = [];
        if ($p['date_mode'] === 'offset' && $p['date_offset_base'] !== '' && $p['date_offset_days'] > 0) {
            $slugDateMap = $this->store->slugDateMap($p['date_offset_base'], $p['date_offset_days']);
        }

        $items = [];
        $batchPayloads = [];
        $idx = 0;
        $skippedCount = 0;
        $filterCats = $p['export_categories'];
        $skipCardHtml = '';

        foreach ($files as $file) {
            $idx++;
            $built = $this->buildExportItemForFile($file, $idx, $p, $fixMap, $slugDateMap, $skippedCount);
            if ($built === null) {
                $idx--;
                continue;
            }
            if (!empty($built['skip_category'])) {
                $skipCardHtml .= $this->renderSkippedCategoryCard($idx, $this->store->relativePath($file), (int)$built['cat_id'], (string)$built['cat_name']);
                continue;
            }
            $items[] = $built;
            if (!$p['dry_run']) {
                $batchPayloads[] = $built['payload'];
            }
        }

        $batchResponse = null;
        $batchError = '';
        $batchHttp = 0;
        $summary = ['created' => 0, 'updated' => 0, 'errors' => 0, 'skipped_exist' => 0];
        $errorDetails = [];
        $skippedDetails = [];

        if (!$p['dry_run'] && !empty($batchPayloads)) {
            $apiPath = $this->apiPath();
            $method = $p['export_mode'] === 'update' ? 'PUT' : 'POST';
            $batchResponse = $this->api->batch($apiPath, $this->envelopeKey(), $batchPayloads, $method);
            if (!$batchResponse['ok']) {
                $batchError = $batchResponse['error'] !== '' ? $batchResponse['error'] : ('HTTP ' . $batchResponse['http']);
                $batchHttp = (int)$batchResponse['http'];
                foreach ($items as &$it) {
                    $it['result'] = ['state' => 'error', 'messages' => [$batchError]];
                }
                unset($it);
                $summary['errors'] = count($items);
            } else {
                $data = is_array($batchResponse['data']) ? $batchResponse['data'] : [];
                $results = ApiClient::extractResults($data, $this->listKey(), $this->responseItemKeys());
                $map = [];
                $pos = 0;
                foreach ($results as $br) {
                    if (!is_array($br)) { $pos++; continue; }
                    $slugSearch = (string)($br['slug_search'] ?? '');
                    if ($slugSearch !== '') {
                        $map[$slugSearch] = $br;
                        $base = preg_replace('/-(en|ua|pl|ru|uz)$/', '', $slugSearch);
                        if ($base !== $slugSearch) $map[$base] = $br;
                    }
                    $map['_pos_' . $pos] = $br;
                    $pos++;
                }
                foreach ($items as $i => &$it) {
                    $res = $map[$it['slug']] ?? ($map['_pos_' . $i] ?? []);
                    if (!is_array($res)) $res = [];
                    $glErrors = $res['errors_global'] ?? [];
                    if (is_string($glErrors)) $glErrors = $glErrors !== '' ? [$glErrors] : [];
                    $fieldErrors = $res['errors'] ?? [];
                    $hasErrors = !empty($glErrors) || !empty($fieldErrors);
                    $glStr = implode(' ', array_map(function ($v) { return is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v; }, (array)$glErrors));
                    $alreadyExists = (bool)preg_match('/already exists/i', $glStr);
                    $notFound = (bool)preg_match('/not found/i', $glStr);
                    $isSkip = ($alreadyExists && $p['export_mode'] === 'insert') || ($notFound && $p['export_mode'] === 'update');

                    if (empty($res) && !$hasErrors) {
                        $hasErrors = true;
                        $glErrors = ['Нет ответа для данной записи'];
                    }
                    if ($hasErrors) {
                        if ($isSkip) {
                            $summary['skipped_exist']++;
                            $reason = $alreadyExists ? 'уже существует' : 'не найдена';
                            $skippedDetails[] = '#' . $it['idx'] . ' ' . $it['slug'] . ' — ' . $reason;
                            $it['result'] = ['state' => 'skip', 'reason' => $alreadyExists ? 'skipped_already_exists' : 'skipped_not_found'];
                        } else {
                            $summary['errors']++;
                            $msgParts = array_merge((array)$glErrors, array_map(function ($v) {
                                return is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v;
                            }, (array)$fieldErrors));
                            $errorDetails[] = '#' . $it['idx'] . ' ' . $it['slug'] . ': ' . implode('; ', $msgParts);
                            $it['result'] = ['state' => 'error', 'global' => (array)$glErrors, 'fields' => (array)$fieldErrors, 'raw' => $res];
                        }
                    } else {
                        $isAdded = array_key_exists('added', $res);
                        if ($isAdded) $summary['created']++; else $summary['updated']++;
                        $it['result'] = [
                            'state' => 'ok',
                            'added' => $isAdded,
                            'id' => $res['id'] ?? ($it['id'] ?: '?'),
                            'skipped_fields' => $res['skipped'] ?? [],
                        ];
                    }
                }
                unset($it);
            }
        }

        $backQuery = $_GET;
        unset($backQuery['files'], $backQuery['all_files'], $backQuery['export_cats_configured'], $backQuery['step']);
        $backQuery['action'] = 'update';
        $backQuery['confirm'] = '1';
        $backQuery['step'] = '2';
        $this->render('export_step3', [
            'backUrl' => '?' . http_build_query($backQuery),
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('export_step3'),
            'activeAction' => 'update',
            'params' => $p,
            'items' => $items,
            'skippedCount' => $skippedCount,
            'skipCardHtml' => $skipCardHtml,
            'batchResponse' => $batchResponse,
            'batchError' => $batchError,
            'batchHttp' => $batchHttp,
            'summary' => $summary,
            'errorDetails' => $errorDetails,
            'skippedDetails' => $skippedDetails,
            'processedCount' => $idx,
        ]);
    }

    /** Returns [categoryId, categoryName] used by export category filter, or null if module has no categories. */
    protected function exportCategory(array $meta): ?array
    {
        if (!$this->hasCategories()) return null;
        return [(int)($meta['category_id'] ?? 0), (string)($meta['category_name'] ?? '')];
    }

    protected function shouldSkipExportFile(array $meta, string $file): bool
    {
        return false;
    }

    /**
     * Build API payload for a single file.
     * Returns ['payload'=>array, 'slug'=>string, 'id'=>int, 'multilangid'=>string, 'preview'=>string] or null.
     */
    abstract protected function exportPayload(string $html, array $meta, array $ctx): ?array;

    protected function renderSkippedCategoryCard(int $idx, string $relPath, int $catId, string $catName): string
    {
        $html = '<div class="record-card skip-card"><div class="record-head"><span class="num">#' . $idx . '</span> <span class="file">' . e($relPath) . '</span></div>';
        $html .= '<div class="result-skip"><span data-i18n="skipped_category">⏭ Пропущен — категория не входит в разрешённые</span>';
        if ($catId) $html .= '<br><code>category_id: ' . $catId . '</code>';
        if ($catName !== '') $html .= '<br><code>category_name: ' . e($catName) . '</code>';
        $html .= '</div></div>';
        return $html;
    }

    // ------------------------------------------------------------------
    // Full-sync helpers (programmatic import/export for all data)
    // ------------------------------------------------------------------

    protected function storeImportItems(array $items, array $p, array &$saved, int &$skipped): void
    {
        $allowed = $p['allowed_categories'] ?? [];
        $ctx = [
            'site' => $this->site,
            'params' => $p,
            'allowed_categories' => $allowed,
            'planned_folder' => !empty($p['planned_folder']),
            'category_folder' => !empty($p['category_folder']),
            'import_only_named' => !empty($p['import_only_named']),
        ];

        foreach ($items as $item) {
            if (!empty($allowed)) {
                [$catId, $catName] = $this->importItemCategory($item);
                $known = ($catId > 0 && isset($allowed[$catId])) || ($catId === 0 && $this->categoryFilterRequiresKnown() && in_array($catName, $allowed, true));
                if (!$known) {
                    if ($this->categoryFilterRequiresKnown() || $catId > 0) {
                        $skipped++;
                        continue;
                    }
                }
            }
            $rec = $this->importRecord($item, $ctx);
            if ($rec === null) {
                $skipped++;
                continue;
            }
            $subDir = trim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string)($rec['subdir'] ?? '')), DIRECTORY_SEPARATOR);
            $dir = $this->store->baseDir . ($subDir !== '' ? DIRECTORY_SEPARATOR . $subDir : '');
            bs_ensure_dir($dir);
            $abs = $dir . DIRECTORY_SEPARATOR . $rec['filename'];
            $this->store->writeFile($abs, $rec['html']);
            $this->store->forgetMeta($abs);
            $rel = $this->store->relativePath($abs);

            $meta = $rec['meta'] ?? [];
            $summary = array_merge([
                'id' => (int)($meta['id'] ?? 0),
                'language' => (string)($meta['language'] ?? ''),
                'title' => (string)($meta['title'] ?? ''),
                'slug' => (string)($meta['slug'] ?? ''),
                'status' => (int)($meta['status'] ?? 1),
                'planned' => (int)($meta['planned'] ?? 0),
                'datestamp' => (string)($meta['datestamp'] ?? ''),
                'multilangid' => (string)($meta['multilangid'] ?? ''),
                'dateLastedit' => (string)($meta['date_lastedit'] ?? ''),
                'descLen' => mb_strlen((string)($rec['preview'] ?? '')),
                'path' => $rel,
                'abs_path' => $abs,
                'meta' => $meta,
            ], $rec['summary'] ?? []);
            $saved[] = $summary;
        }
    }

    protected function buildImportParamsFromConfig(array $overrides = []): array
    {
        $p = [];
        $p['per_page'] = max(1, min(2000, (int)($overrides['per_page'] ?? ($this->cfg['per_page'] ?? 200))));
        $p['date_after'] = '';
        $p['date_before'] = '';
        $p['lang'] = '';
        $p['id_min'] = 0;
        $p['id_max'] = 0;
        $p['search'] = [];
        $p['ids'] = [];
        $p['page'] = 1;
        $p['import_only_named'] = $this->importOnlyNamedSupport() ? (bool)($this->cfg['import_only_named'] ?? true) : false;
        $p['planned_folder'] = $this->plannedFolderSupport() ? (bool)($this->cfg['planned_separate_folder'] ?? false) : false;
        $p['category_folder'] = $this->categoryFolderSupport() ? (bool)($this->cfg['category_folder'] ?? false) : false;
        $cats = $this->cfg['allowed_categories'] ?? [];
        if (!is_array($cats)) $cats = [];
        $p['allowed_categories'] = $cats;
        return $p;
    }

    public function fetchAllImportPages(array $overrides = []): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        $p = $this->buildImportParamsFromConfig($overrides);
        $allSaved = [];
        $skipped = 0;
        $page = 1;
        $totalPages = 1;
        $totalItems = 0;
        $pagesFetched = 0;
        $fetchError = null;
        $prevSig = '';
        $listKey = $this->listKey();

        while ($page <= $totalPages && $page <= 1000) {
            $query = $this->buildImportQuery($p, $page);
            $res = $this->api->get($this->apiPath(), $query);
            if (!$res['ok']) {
                $fetchError = $res['error'] !== '' ? $res['error'] : ('HTTP ' . $res['http']);
                break;
            }
            $data = is_array($res['data']) ? $res['data'] : [];
            if (!isset($data[$listKey]) || !is_array($data[$listKey])) {
                $fetchError = 'Unexpected API response format';
                break;
            }
            $items = array_values($data[$listKey]);
            $totalItems = max($totalItems, (int)($data['total'] ?? count($items)));
            $rawTp = isset($data['total_pages']) ? (int)$data['total_pages'] : 0;
            $hasTotal = isset($data['total']) || isset($data['total_pages']);
            if ($rawTp > 0) {
                $tp = $rawTp;
            } elseif ($hasTotal) {
                $tp = max(1, (int)ceil(max($totalItems, count($items)) / max(1, $p['per_page'])));
            } else {
                $tp = (count($items) >= $p['per_page']) ? 2 : 1;
            }

            if (count($items) > $p['per_page']) {
                $allCount = count($items);
                $totalItems = max($totalItems, $allCount);
                $items = array_slice($items, ($page - 1) * $p['per_page'], $p['per_page']);
                $tp = max(1, (int)ceil($allCount / $p['per_page']));
            }
            $totalPages = $tp;

            $sig = count($items) . ':' . (string)($items[0]['id'] ?? '') . ':' . (string)($items[count($items) - 1]['id'] ?? '');
            if ($page > 1 && $sig === $prevSig) break;
            $prevSig = $sig;

            if (!empty($items)) {
                $this->storeImportItems($items, $p, $allSaved, $skipped);
                $pagesFetched++;
            } elseif ($page > 1) {
                break;
            } else {
                $pagesFetched++;
            }
            $page++;
        }

        [$fixes, $fixLang] = [[], ''];
        if ($this->referenceFixSupport() && !empty($allSaved)) {
            [$fixes, $fixLang] = $this->applyImportReferenceFixes($allSaved, []);
        }
        foreach ($allSaved as $rec) {
            $this->store->forgetMeta($rec['abs_path']);
        }

        return [
            'saved' => count($allSaved),
            'skipped' => $skipped,
            'total' => $totalItems,
            'pages' => $pagesFetched,
            'total_pages' => $totalPages,
            'fixes' => $fixes,
            'fix_lang' => $fixLang,
            'error' => $fetchError,
        ];
    }

    protected function buildExportParamsFromConfig(array $overrides = []): array
    {
        $p = [];
        $p['batch'] = max(1, (int)($overrides['batch'] ?? ($this->cfg['send_batch_limit'] ?? 200)));
        $p['search'] = [];
        $p['lang'] = '';
        $p['id_min'] = 0;
        $p['id_max'] = 0;
        $p['dry_run'] = !empty($overrides['dry_run']);
        $p['date_mode'] = (string)($this->cfg['date_mode'] ?? '');
        $p['date_fixed'] = (string)($this->cfg['date_fixed'] ?? '');
        $p['date_offset_base'] = (string)($this->cfg['date_offset_base'] ?? '');
        $p['date_offset_days'] = (int)($this->cfg['date_offset_days'] ?? 1);
        if ($this->plannedOverride()) {
            $cfgVal = (string)($this->cfg['override_planned'] ?? '');
            $p['override_planned'] = $cfgVal !== '' ? (int)$cfgVal : null;
        } else {
            $p['override_planned'] = null;
        }
        $p['status_mode'] = (string)($this->cfg['status_mode'] ?? '');
        $p['status_override'] = (int)($this->cfg['status_override'] ?? 1);
        $mode = (string)($overrides['export_mode'] ?? 'all');
        if (!in_array($mode, ['all', 'insert', 'update'], true)) $mode = 'all';
        $p['export_mode'] = $mode;
        $p['text_only'] = !empty($overrides['text_only']);
        $p['ref_lang'] = (string)($this->cfg['reference_lang'] ?? 'ru');
        if ($p['ref_lang'] === '') $p['ref_lang'] = 'ru';
        $p['fix_meta_fields'] = $this->enabledFixMetaFields([], 'export');
        $p['flag_id'] = $this->resolveExportFlag([], $this->exportIdFlagKeys(), false);
        $p['flag_parent_id'] = $this->resolveExportFlag([], $this->exportParentIdFlagKeys(), false);
        $p['flag_parent_name'] = $this->resolveExportFlag([], $this->exportParentNameFlagKeys(), true);
        $p['export_categories'] = null;
        if ($this->exportCategoryFilter()) {
            $cats = $this->cfg['allowed_categories'] ?? [];
            if (is_array($cats) && !empty($cats)) {
                $map = [];
                foreach ($cats as $cid => $cname) {
                    $id = (int)$cid;
                    $name = trim((string)$cname);
                    if ($id > 0 || $name !== '') $map[$id] = $name !== '' ? $name : ('cat_' . $id);
                }
                if (!empty($map)) $p['export_categories'] = $map;
            }
        }
        return $p;
    }

    /**
     * Build one export item from a local file. Increments $skippedCount on skip.
     * Returns null (module/empty skip), ['skip_category'=>true, ...] or item array.
     */
    protected function buildExportItemForFile(string $file, int $idx, array $p, array $fixMap, array $slugDateMap, int &$skippedCount): ?array
    {
        $relPath = $this->store->relativePath($file);
        $html = $this->store->readFile($file);
        $meta = HtmlDocument::extractAllMeta($html);
        if ($this->shouldSkipExportFile($meta, $file)) {
            $skippedCount++;
            return null;
        }

        if (isset($fixMap[$file])) {
            $newHtml = $html;
            $changed = false;
            foreach ($fixMap[$file] as $mf => $newVal) {
                $meta[$mf] = $newVal;
                if (HtmlDocument::hasMeta($newHtml, $mf)) {
                    $newHtml = HtmlDocument::replaceMeta($newHtml, $mf, $newVal);
                    $changed = true;
                }
            }
            if ($changed && !$p['dry_run']) {
                $this->store->writeFile($file, $newHtml);
                $html = $newHtml;
                $this->store->forgetMeta($file);
            }
        }

        $filterCats = $p['export_categories'];
        $catInfo = $this->exportCategory($meta);
        if ($filterCats !== null) {
            $catId = (int)($catInfo[0] ?? 0);
            $catName = trim((string)($catInfo[1] ?? ''));
            $allowed = false;
            if ($catId > 0 && isset($filterCats[$catId])) $allowed = true;
            if (!$allowed && $catName !== '' && in_array($catName, array_map('strval', $filterCats), true)) $allowed = true;
            if (!$allowed) {
                $skippedCount++;
                return ['skip_category' => true, 'cat_id' => $catId, 'cat_name' => $catName];
            }
        }

        if ($p['status_mode'] === 'override') {
            $status = (int)$p['status_override'];
        } else {
            $rawStatus = $meta['status'] ?? null;
            $status = ($rawStatus === '' || $rawStatus === null) ? 1 : (int)$rawStatus;
        }

        $slug = (string)($meta['slug'] ?? '');
        if ($p['date_mode'] === 'fixed' && $p['date_fixed'] !== '') {
            $datestamp = bs_date_to_timestamp($p['date_fixed']);
        } elseif ($p['date_mode'] === 'offset' && isset($slugDateMap[$slug])) {
            $datestamp = $slugDateMap[$slug];
        } else {
            $datestamp = bs_date_to_timestamp($meta['datestamp'] ?? '');
        }

        $ctx = [
            'params' => $p,
            'meta' => $meta,
            'rel_path' => $relPath,
            'file' => $file,
            'status' => $status,
            'datestamp' => $datestamp,
            'override_planned' => $p['override_planned'],
            'export_mode' => $p['export_mode'],
            'text_only' => $p['text_only'],
            'flag_id' => $p['flag_id'],
            'flag_parent_id' => $p['flag_parent_id'],
            'flag_parent_name' => $p['flag_parent_name'],
            'dry_run' => $p['dry_run'],
        ];
        $built = $this->exportPayload($html, $meta, $ctx);
        if ($built === null) {
            $skippedCount++;
            return null;
        }
        $payload = $built['payload'];
        return [
            'idx' => $idx,
            'rel_path' => $relPath,
            'meta' => $meta,
            'payload' => $payload,
            'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            'preview' => (string)($built['preview'] ?? ''),
            'slug' => (string)($built['slug'] ?? $slug),
            'id' => (int)($built['id'] ?? 0),
            'multilangid' => (string)($built['multilangid'] ?? ''),
            'result' => null,
        ];
    }

    public function runFullExport(array $overrides = []): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        $p = $this->buildExportParamsFromConfig($overrides);
        $files = $this->store->allHtmlFiles();
        $fixMap = $this->buildExportFixMap($files, $p['fix_meta_fields'], $p['ref_lang']);
        $slugDateMap = [];
        if ($p['date_mode'] === 'offset' && $p['date_offset_base'] !== '' && $p['date_offset_days'] > 0) {
            $slugDateMap = $this->store->slugDateMap($p['date_offset_base'], $p['date_offset_days']);
        }

        $summary = ['created' => 0, 'updated' => 0, 'errors' => 0, 'skipped_exist' => 0];
        $errorDetails = [];
        $skippedDetails = [];
        $batchErrors = [];
        $processed = 0;
        $skippedCount = 0;
        $batches = 0;
        $itemsTotal = 0;
        $chunkSize = max(1, (int)$p['batch']);
        $chunks = array_chunk($files, $chunkSize);

        foreach ($chunks as $chunk) {
            $items = [];
            $payloads = [];
            foreach ($chunk as $file) {
                $idx = ++$itemsTotal;
                $built = $this->buildExportItemForFile($file, $idx, $p, $fixMap, $slugDateMap, $skippedCount);
                if ($built === null || !empty($built['skip_category'])) continue;
                $items[] = $built;
                if (!$p['dry_run']) $payloads[] = $built['payload'];
            }
            if (empty($items)) continue;
            $processed += count($items);
            if ($p['dry_run'] || empty($payloads)) continue;

            $batches++;
            $method = $p['export_mode'] === 'update' ? 'PUT' : 'POST';
            $res = $this->api->batch($this->apiPath(), $this->envelopeKey(), $payloads, $method);
            if (!$res['ok']) {
                $msg = $res['error'] !== '' ? $res['error'] : ('HTTP ' . $res['http']);
                $batchErrors[] = $msg;
                $summary['errors'] += count($items);
                foreach ($items as $it) $errorDetails[] = '#' . $it['idx'] . ' ' . $it['slug'] . ': ' . $msg;
                continue;
            }
            $data = is_array($res['data']) ? $res['data'] : [];
            $results = ApiClient::extractResults($data, $this->listKey(), $this->responseItemKeys());
            $map = [];
            $pos = 0;
            foreach ($results as $br) {
                if (!is_array($br)) { $pos++; continue; }
                $slugSearch = (string)($br['slug_search'] ?? '');
                if ($slugSearch !== '') {
                    $map[$slugSearch] = $br;
                    $base = preg_replace('/-(en|ua|pl|ru|uz)$/', '', $slugSearch);
                    if ($base !== $slugSearch) $map[$base] = $br;
                }
                $map['_pos_' . $pos] = $br;
                $pos++;
            }
            foreach ($items as $i => $it) {
                $r = $map[$it['slug']] ?? ($map['_pos_' . $i] ?? []);
                if (!is_array($r)) $r = [];
                $gl = $r['errors_global'] ?? [];
                if (is_string($gl)) $gl = $gl !== '' ? [$gl] : [];
                $fe = $r['errors'] ?? [];
                $hasErrors = !empty($gl) || !empty($fe);
                $glStr = implode(' ', array_map(function ($v) { return is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v; }, (array)$gl));
                $alreadyExists = (bool)preg_match('/already exists/i', $glStr);
                $notFound = (bool)preg_match('/not found/i', $glStr);
                $isSkip = ($alreadyExists && $p['export_mode'] === 'insert') || ($notFound && $p['export_mode'] === 'update');
                if (empty($r) && !$hasErrors) { $hasErrors = true; $gl = ['Нет ответа для данной записи']; }
                if ($hasErrors) {
                    if ($isSkip) {
                        $summary['skipped_exist']++;
                        $reason = $alreadyExists ? 'уже существует' : 'не найдена';
                        $skippedDetails[] = '#' . $it['idx'] . ' ' . $it['slug'] . ' — ' . $reason;
                    } else {
                        $summary['errors']++;
                        $parts = array_merge((array)$gl, array_map(function ($v) {
                            return is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v;
                        }, (array)$fe));
                        $errorDetails[] = '#' . $it['idx'] . ' ' . $it['slug'] . ': ' . implode('; ', $parts);
                    }
                } else {
                    if (array_key_exists('added', $r)) $summary['created']++; else $summary['updated']++;
                }
            }
        }

        return [
            'files' => count($files),
            'processed' => $processed,
            'skipped' => $skippedCount,
            'created' => $summary['created'],
            'updated' => $summary['updated'],
            'errors' => $summary['errors'],
            'skipped_exist' => $summary['skipped_exist'],
            'error_details' => $errorDetails,
            'skipped_details' => $skippedDetails,
            'batch_errors' => $batchErrors,
            'batches' => $batches,
            'dry_run' => $p['dry_run'],
            'export_mode' => $p['export_mode'],
            'chunk' => $chunkSize,
        ];
    }
}
