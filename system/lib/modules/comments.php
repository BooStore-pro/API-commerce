<?php
// Boostore.pro AI Manager v2 — reviews/comments module

class CommentsModule extends BaseModule
{
    public static function pageTypes(): array
    {
        return [
            'page' => ['type' => 'pages', 'internal' => 'hotlist_inshop_page', 'label' => 'Страницы'],
            'product_page' => ['type' => 'shop', 'internal' => 'shop_catalog_page', 'label' => 'Товары'],
            'blog_page' => ['type' => 'pages', 'internal' => 'blog_catalog_page', 'label' => 'Статьи'],
            'blog_category' => ['type' => 'pages', 'internal' => 'blog_catalog_category', 'label' => 'Категории блога'],
            'shop_category' => ['type' => 'pages', 'internal' => 'pers_shop_catalog_category', 'label' => 'Категории магазина'],
            'shop_producer' => ['type' => 'pages', 'internal' => 'shop_cat_producer_category', 'label' => 'Производители'],
            'shop_collection' => ['type' => 'pages', 'internal' => 'shop_cat_collection_category', 'label' => 'Коллекции магазина'],
        ];
    }

    public static function settingsDefinitions(): array
    {
        $typeOptions = [];
        foreach (self::pageTypes() as $key => $info) $typeOptions[$key] = $info['label'];
        return [
            ['key' => 'key', 'type' => 'text', 'label' => 'lbl_key', 'group' => 'general', 'default' => '', 'mono' => true],
            ['key' => 'per_page', 'type' => 'int', 'label' => 'lbl_reviews_per_request', 'group' => 'general', 'default' => 200, 'min' => 1, 'max' => 2000],
            ['key' => 'send_batch_limit', 'type' => 'int', 'label' => 'lbl_send_limit', 'group' => 'general', 'default' => 200, 'min' => 1, 'max' => 5000],
            ['key' => 'page_types', 'type' => 'page_types', 'label' => 'lbl_page_types', 'group' => 'import', 'default' => array_keys(self::pageTypes()), 'options' => $typeOptions],
            ['key' => 'type_folder', 'type' => 'checkbox', 'label' => 'lbl_type_folder', 'group' => 'import', 'default' => true],
        ];
    }

    public function dataSubdir(): string { return 'comments'; }
    public function apiPath(): string { return 'comments'; }
    public function listKey(): string { return 'comments'; }
    public function responseItemKeys(): array { return ['comment']; }

    // BaseModule abstract hooks (not used: comments override import/export)
    protected function importRecord(array $item, array $ctx): ?array { return null; }
    protected function exportPayload(string $html, array $meta, array $ctx): ?array { return null; }

    protected function resolveType(array $pageTypes, string $internal): array
    {
        if (isset($pageTypes[$internal])) return [$internal, $pageTypes[$internal]['type']];
        foreach ($pageTypes as $friendly => $info) {
            if ($info['internal'] === $internal) return [$friendly, $info['type']];
        }
        return ['page', 'pages'];
    }

    // ------------------------------------------------------------------
    // Import
    // ------------------------------------------------------------------

    protected function handleImport(): void
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '256M');
        $pageTypes = self::pageTypes();
        $cfgTypes = is_array($this->cfg['page_types'] ?? null) ? $this->cfg['page_types'] : array_keys($pageTypes);

        $getPerPage = isset($_GET['per_page']) && is_numeric($_GET['per_page']) ? max(1, min(2000, (int)$_GET['per_page'])) : (int)($this->cfg['per_page'] ?? 200);
        $getPageIds = isset($_GET['page_id']) ? array_values(array_filter(array_map('intval', (array)$_GET['page_id']))) : [];
        if (isset($_GET['types_configured'])) {
            $getTypes = (isset($_GET['types']) && is_array($_GET['types'])) ? array_map('strval', $_GET['types']) : [];
        } else {
            $getTypes = $cfgTypes;
        }
        $getTypes = array_values(array_intersect(array_keys($pageTypes), $getTypes));
        $typeFolder = isset($_GET['type_folder']) ? ((int)$_GET['type_folder'] === 1) : (bool)($this->cfg['type_folder'] ?? true);
        $idMin = isset($_GET['id_min']) && is_numeric($_GET['id_min']) ? (int)$_GET['id_min'] : 0;
        $idMax = isset($_GET['id_max']) && is_numeric($_GET['id_max']) ? (int)$_GET['id_max'] : 0;

        if (!isset($_GET['confirm'])) {
            $this->render('comments_import_form', [
                'pageTitle' => $this->labels()['ru']['title'],
                'crumbs' => $this->crumbs('import_form'),
                'activeAction' => 'get',
                'pageTypes' => $pageTypes,
                'getPerPage' => $getPerPage,
                'getPageIds' => $getPageIds,
                'getTypes' => $getTypes,
                'typeFolder' => $typeFolder,
                'idMin' => $idMin,
                'idMax' => $idMax,
            ]);
            return;
        }

        $total = 0;
        $saved = 0;
        $skipped = 0;
        $savedComments = [];
        $fetchErrors = [];

        foreach ($getTypes as $pt) {
            if (!isset($pageTypes[$pt])) continue;
            $info = $pageTypes[$pt];
            $idsToFetch = !empty($getPageIds) ? $getPageIds : [0];
            foreach ($idsToFetch as $pid) {
                $query = [
                    'type' => $info['type'],
                    'page_type' => $pt,
                    'per_page' => $getPerPage,
                ];
                if ($pid > 0) $query['page_id'] = (int)$pid;
                if ($idMin > 0) $query['id_min'] = $idMin;
                if ($idMax > 0) $query['id_max'] = $idMax;
                $res = $this->api->get('comments', $query);
                if (!$res['ok']) {
                    $fetchErrors[] = '[' . $info['label'] . '] ' . ($res['error'] !== '' ? $res['error'] : ('HTTP ' . $res['http']));
                    continue;
                }
                $data = is_array($res['data']) ? $res['data'] : [];
                $comments = (isset($data['comments']) && is_array($data['comments'])) ? $data['comments'] : [];
                $total += count($comments);

                foreach ($comments as $comment) {
                    $cid = (int)($comment['id'] ?? 0);
                    $parentId = (int)($comment['parent_id'] ?? 0);
                    $pageId = (int)($comment['page_id'] ?? 0);
                    $pageType = trim((string)($comment['page_type'] ?? $info['internal']));
                    if ($pageType === '') $pageType = $info['internal'];
                    $authorName = (string)($comment['author_name'] ?? '');
                    $authorEmail = (string)($comment['author_email'] ?? '');
                    $authorUserid = (int)($comment['author_userid'] ?? 0);
                    $rating = (int)($comment['rating'] ?? 0);
                    $text = (string)($comment['text'] ?? '');
                    $textGood = (string)($comment['text_good'] ?? '');
                    $textBad = (string)($comment['text_bad'] ?? '');
                    $hide = (int)($comment['hide'] ?? 0);
                    $datestump = (int)($comment['datestump'] ?? time());
                    $ip = (string)($comment['ip'] ?? '');
                    $positnum = (int)($comment['positnum'] ?? 0);

                    $subDir = $typeFolder ? $pt . DIRECTORY_SEPARATOR : '';
                    $filename = $cid . '-page-' . $pageId . '-p' . $parentId . '.html';
                    $meta = [
                        'id' => $cid, 'parent_id' => $parentId, 'page_id' => $pageId, 'page_type' => $pageType,
                        'author_userid' => $authorUserid, 'author_name' => $authorName, 'author_email' => $authorEmail,
                        'rating' => $rating, 'hide' => $hide, 'datestump' => $datestump, 'ip' => $ip, 'positnum' => $positnum,
                    ];
                    $html = HtmlDocument::metaLines($meta)
                        . HtmlDocument::metaTag('delete', 'false')
                        . '<!-- CONTENT SEPARATOR BELOW -->' . "\n"
                        . '<div class="comment-text">' . $text . '</div>' . "\n"
                        . '<!-- TEXT_GOOD -->' . $textGood . "\n"
                        . '<!-- TEXT_BAD -->' . $textBad . "\n";

                    $dir = $this->store->baseDir . ($subDir !== '' ? DIRECTORY_SEPARATOR . rtrim($subDir, DIRECTORY_SEPARATOR) : '');
                    bs_ensure_dir($dir);
                    $abs = $dir . DIRECTORY_SEPARATOR . $filename;
                    $this->store->writeFile($abs, $html);
                    $this->store->forgetMeta($abs);
                    $saved++;
                    $savedComments[] = [
                        'id' => $cid,
                        'parent_id' => $parentId,
                        'page_id' => $pageId,
                        'path' => $this->store->relativePath($abs),
                        'rating' => $rating,
                        'page_type' => $pageType,
                        'text' => $text,
                    ];
                }
            }
        }

        $this->render('comments_import_results', [
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('import_results'),
            'activeAction' => 'get',
            'total' => $total,
            'saved' => $saved,
            'skipped' => $skipped,
            'savedComments' => $savedComments,
            'fetchErrors' => $fetchErrors,
            'getPageIds' => $getPageIds,
        ]);
    }

    // ------------------------------------------------------------------
    // Export
    // ------------------------------------------------------------------

    protected function commentsScanFiles(array $types, bool $typeFolder, array $pageIds = []): array
    {
        $base = $this->store->baseDir;
        $files = [];
        if ($typeFolder) {
            foreach ($types as $pt) {
                $dir = $base . DIRECTORY_SEPARATOR . $pt;
                if (!is_dir($dir)) continue;
                $rdi = new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS);
                $rii = new RecursiveIteratorIterator($rdi);
                foreach ($rii as $f) {
                    if ($f->isFile() && strtolower($f->getExtension()) === 'html') $files[] = $f->getPathname();
                }
            }
        } else {
            $files = $this->store->allHtmlFiles();
        }
        $files = array_values(array_unique($files));
        sort($files);
        if (!empty($pageIds)) {
            $files = $this->store->filterFiles($files, ['page_ids' => $pageIds]);
        }
        return $files;
    }

    protected function handleExport(): void
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '256M');
        $pageTypes = self::pageTypes();
        $cfgTypes = is_array($this->cfg['page_types'] ?? null) ? $this->cfg['page_types'] : array_keys($pageTypes);
        if (isset($_GET['types_configured'])) {
            $exportTypes = (isset($_GET['types']) && is_array($_GET['types'])) ? array_map('strval', $_GET['types']) : [];
        } else {
            $exportTypes = $cfgTypes;
        }
        $exportTypes = array_values(array_intersect(array_keys($pageTypes), $exportTypes));
        $exportMode = bs_str($_GET['export_mode'] ?? 'all');
        if (!in_array($exportMode, ['all', 'insert', 'update'], true)) $exportMode = 'all';
        $dryRun = isset($_GET['dry-run']);
        $exportId = !isset($_GET['export_id']) || (int)$_GET['export_id'] === 1;
        $typeFolder = isset($_GET['type_folder']) ? ((int)$_GET['type_folder'] === 1) : (bool)($this->cfg['type_folder'] ?? true);
        $pageIds = isset($_GET['page_id']) ? array_values(array_filter(array_map('intval', (array)$_GET['page_id']))) : [];
        $batchLimit = isset($_GET['batch']) ? max(1, (int)$_GET['batch']) : (int)($this->cfg['send_batch_limit'] ?? 200);

        if (!isset($_GET['step'])) {
            $this->render('comments_export_step1', [
                'pageTitle' => $this->labels()['ru']['title'],
                'crumbs' => $this->crumbs('export_step1'),
                'activeAction' => 'update',
                'pageTypes' => $pageTypes,
                'exportTypes' => $exportTypes,
                'exportMode' => $exportMode,
                'dryRun' => $dryRun,
                'exportId' => $exportId,
                'typeFolder' => $typeFolder,
                'pageIds' => $pageIds,
            ]);
            return;
        }

        if ((int)$_GET['step'] === 2) {
            $files = $this->commentsScanFiles($exportTypes, $typeFolder, $pageIds);
            $this->render('comments_export_step2', [
                'pageTitle' => $this->labels()['ru']['title'],
                'crumbs' => $this->crumbs('export_step2'),
                'activeAction' => 'update',
                'pageTypes' => $pageTypes,
                'exportTypes' => $exportTypes,
                'exportMode' => $exportMode,
                'dryRun' => $dryRun,
                'exportId' => $exportId,
                'typeFolder' => $typeFolder,
                'pageIds' => $pageIds,
                'files' => $files,
                'batchLimit' => $batchLimit,
            ]);
            return;
        }

        // Step 3
        if (!empty($_GET['all_files'])) {
            $files = $this->commentsScanFiles($exportTypes, $typeFolder, $pageIds);
        } elseif (isset($_GET['files']) && is_array($_GET['files'])) {
            $files = $this->store->filesFromRelative($_GET['files']);
        } else {
            $files = [];
        }
        $files = array_slice(array_values($files), 0, $batchLimit);

        $items = [];
        $idx = 0;
        $forApi = [];
        foreach ($files as $file) {
            $idx++;
            $relPath = $this->store->relativePath($file);
            $html = $this->store->readFile($file);
            $meta = HtmlDocument::extractAllMeta($html);
            $cid = (int)($meta['id'] ?? 0);
            $parentId = (int)($meta['parent_id'] ?? 0);
            $pageId = (int)($meta['page_id'] ?? 0);
            $pageTypeInternal = trim((string)($meta['page_type'] ?? ''));
            [$friendly, $typeFor] = $this->resolveType($pageTypes, $pageTypeInternal);
            $authorName = (string)($meta['author_name'] ?? '');
            $authorEmail = (string)($meta['author_email'] ?? '');
            $authorUserid = (int)($meta['author_userid'] ?? 0);
            $rating = (int)($meta['rating'] ?? 0);
            $hide = (int)($meta['hide'] ?? 0);

            $legacyMarkers = ['<!-- CONTENT SEPARATOR BELOW -->', '<!-- ARTICLE SEPARATOR BELOW -->', '<-- РАЗДЕЛИТЕЛЬ СТАТЬЯ НИЖЕ --!>', '<!-- PAGE SEPARATOR BELOW -->'];
            $text = HtmlDocument::extractContentAfterMarkers($html, $legacyMarkers);
            $textGood = '';
            $textBad = '';
            if (preg_match('/<!-- TEXT_GOOD -->(.*?)(?=<!-- TEXT_BAD -->|$)/s', $html, $m)) $textGood = trim($m[1]);
            if (preg_match('/<!-- TEXT_BAD -->(.*)$/s', $html, $m)) $textBad = trim($m[1]);

            $payload = [
                'type' => $typeFor,
                'page_type' => $friendly,
                'page_id' => $pageId,
                'parent_id' => $parentId,
                'author_name' => $authorName,
                'author_email' => $authorEmail,
                'author_userid' => $authorUserid,
                'rating' => $rating,
                'text' => $text,
                'text_good' => $textGood,
                'text_bad' => $textBad,
                'hide' => $hide,
            ];
            if ($exportId && $cid > 0) $payload['id'] = $cid;

            $items[] = [
                'idx' => $idx,
                'rel_path' => $relPath,
                'meta' => $meta,
                'payload' => $payload,
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'preview' => $text,
                'slug' => (string)$cid,
                'id' => $cid,
                'multilangid' => '',
                'result' => null,
                'type_for' => $typeFor,
                'friendly' => $friendly,
            ];
            $forApi[] = ['idx' => $idx, 'payload' => $payload, 'type' => $typeFor, 'friendly' => $friendly];
        }

        $summary = ['created' => 0, 'updated' => 0, 'errors' => 0, 'skipped_exist' => 0];
        $errorDetails = [];
        $batchResponses = [];
        $batchError = '';

        if (!$dryRun && !empty($forApi)) {
            $create = [];
            $update = [];
            foreach ($forApi as $entry) {
                $hasId = $exportId && !empty($entry['payload']['id']) && (int)$entry['payload']['id'] > 0;
                if ($hasId && $exportMode !== 'insert') $update[] = $entry;
                else $create[] = $entry;
            }
            $resultByIdx = [];
            $batchMeta = [];
            foreach ([['items' => $create, 'method' => 'POST'], ['items' => $update, 'method' => 'PUT']] as $group) {
                if (empty($group['items'])) continue;
                $payloads = array_map(function ($e) { return $e['payload']; }, $group['items']);
                $first = $forApi[0];
                $query = ['type' => ($first['type_for'] ?? 'pages'), 'page_type' => ($first['friendly'] ?? 'page')];
                $res = $this->api->batch('comments', 'comments', $payloads, $group['method'], $query);
                $batchMeta[] = [
                    'method' => $group['method'],
                    'count' => count($group['items']),
                    'ok' => $res['ok'],
                    'http' => $res['http'],
                    'error' => $res['error'],
                    'raw' => $res['raw'],
                ];
                if (!$res['ok']) {
                    $batchError = $batchError !== '' ? $batchError : $res['error'];
                    foreach ($group['items'] as $entry) {
                        $resultByIdx[$entry['idx']] = ['state' => 'error', 'messages' => [$res['error']]];
                    }
                    continue;
                }
                $data = is_array($res['data']) ? $res['data'] : [];
                $list = ApiClient::extractResults($data, 'comments', ['comment']);
                foreach ($group['items'] as $pos => $entry) {
                    $r = $list[$pos] ?? [];
                    if (!is_array($r)) $r = [];
                    $gl = $r['errors_global'] ?? [];
                    if (is_string($gl)) $gl = $gl !== '' ? [$gl] : [];
                    $fe = $r['errors'] ?? [];
                    if (!empty($gl) || !empty($fe) || empty($r)) {
                        $msgs = array_merge((array)$gl, array_map(function ($v) {
                            return is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v;
                        }, (array)$fe));
                        if (empty($r)) $msgs[] = 'Нет ответа для данной записи';
                        $resultByIdx[$entry['idx']] = ['state' => 'error', 'messages' => $msgs, 'raw' => $r];
                    } else {
                        $added = array_key_exists('added', $r);
                        $resultByIdx[$entry['idx']] = [
                            'state' => 'ok',
                            'added' => $added,
                            'id' => $r['id'] ?? ($r['comment_id'] ?? '?'),
                            'skipped_fields' => $r['skipped'] ?? [],
                        ];
                    }
                }
            }
            foreach ($items as &$it) {
                $res = $resultByIdx[$it['idx']] ?? ['state' => 'error', 'messages' => ['Нет ответа']];
                $it['result'] = $res;
                if ($res['state'] === 'ok') {
                    if (!empty($res['added'])) $summary['created']++; else $summary['updated']++;
                } else {
                    $summary['errors']++;
                    $errorDetails[] = '#' . $it['idx'] . ' ' . $it['rel_path'] . ': ' . implode('; ', $res['messages'] ?? []);
                }
            }
            unset($it);
            $batchResponses = $batchMeta;
        }

        $backQuery = $_GET;
        unset($backQuery['files'], $backQuery['all_files'], $backQuery['step']);
        $backQuery['action'] = 'update';
        $backQuery['step'] = '2';
        $this->render('comments_export_step3', [
            'backUrl' => '?' . http_build_query($backQuery),
            'pageTitle' => $this->labels()['ru']['title'],
            'crumbs' => $this->crumbs('export_step3'),
            'activeAction' => 'update',
            'items' => $items,
            'dryRun' => $dryRun,
            'exportId' => $exportId,
            'exportMode' => $exportMode,
            'summary' => $summary,
            'errorDetails' => $errorDetails,
            'batchResponses' => $batchResponses,
            'batchError' => $batchError,
            'processedCount' => $idx,
        ]);
    }

    // ------------------------------------------------------------------
    // Full-sync (all comments)
    // ------------------------------------------------------------------

    public function fetchAllCommentsImport(): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        $pageTypes = self::pageTypes();
        $cfgTypes = is_array($this->cfg['page_types'] ?? null) && !empty($this->cfg['page_types'])
            ? array_values(array_intersect(array_keys($pageTypes), $this->cfg['page_types']))
            : array_keys($pageTypes);
        $typeFolder = (bool)($this->cfg['type_folder'] ?? true);
        $perPage = max(1, min(2000, (int)($this->cfg['per_page'] ?? 200)));
        $total = 0;
        $saved = 0;
        $skipped = 0;
        $fetchErrors = [];
        $savedComments = [];

        foreach ($cfgTypes as $pt) {
            if (!isset($pageTypes[$pt])) continue;
            $info = $pageTypes[$pt];
            $page = 1;
            $totalPages = 1;
            $prevSig = '';
            while ($page <= $totalPages && $page <= 200) {
                $query = ['type' => $info['type'], 'page_type' => $pt, 'per_page' => $perPage];
                if ($page > 1) $query['page'] = $page;
                $res = $this->api->get('comments', $query);
                if (!$res['ok']) {
                    $fetchErrors[] = '[' . $info['label'] . '] ' . ($res['error'] !== '' ? $res['error'] : ('HTTP ' . $res['http']));
                    break;
                }
                $data = is_array($res['data']) ? $res['data'] : [];
                $comments = isset($data['comments']) && is_array($data['comments']) ? array_values($data['comments']) : [];
                $tp = max(1, (int)($data['total_pages'] ?? 1));
                if ($page === 1 && $tp > 1) $totalPages = $tp;
                $sig = count($comments) . ':' . (string)($comments[0]['id'] ?? '') . ':' . (string)($comments[count($comments) - 1]['id'] ?? '');
                if ($page > 1 && $sig === $prevSig) break;
                $prevSig = $sig;
                $total += count($comments);

                foreach ($comments as $comment) {
                    $cid = (int)($comment['id'] ?? 0);
                    $parentId = (int)($comment['parent_id'] ?? 0);
                    $pageId = (int)($comment['page_id'] ?? 0);
                    $pageType = trim((string)($comment['page_type'] ?? $info['internal']));
                    if ($pageType === '') $pageType = $info['internal'];
                    $authorName = (string)($comment['author_name'] ?? '');
                    $authorEmail = (string)($comment['author_email'] ?? '');
                    $authorUserid = (int)($comment['author_userid'] ?? 0);
                    $rating = (int)($comment['rating'] ?? 0);
                    $text = (string)($comment['text'] ?? '');
                    $textGood = (string)($comment['text_good'] ?? '');
                    $textBad = (string)($comment['text_bad'] ?? '');
                    $hide = (int)($comment['hide'] ?? 0);
                    $datestump = (int)($comment['datestump'] ?? time());
                    $ip = (string)($comment['ip'] ?? '');
                    $positnum = (int)($comment['positnum'] ?? 0);

                    $subDir = $typeFolder ? $pt . DIRECTORY_SEPARATOR : '';
                    $filename = $cid . '-page-' . $pageId . '-p' . $parentId . '.html';
                    $meta = [
                        'id' => $cid, 'parent_id' => $parentId, 'page_id' => $pageId, 'page_type' => $pageType,
                        'author_userid' => $authorUserid, 'author_name' => $authorName, 'author_email' => $authorEmail,
                        'rating' => $rating, 'hide' => $hide, 'datestump' => $datestump, 'ip' => $ip, 'positnum' => $positnum,
                    ];
                    $html = HtmlDocument::metaLines($meta)
                        . HtmlDocument::metaTag('delete', 'false')
                        . '<!-- CONTENT SEPARATOR BELOW -->' . "\n"
                        . '<div class="comment-text">' . $text . '</div>' . "\n"
                        . '<!-- TEXT_GOOD -->' . $textGood . "\n"
                        . '<!-- TEXT_BAD -->' . $textBad . "\n";
                    $dir = $this->store->baseDir . ($subDir !== '' ? DIRECTORY_SEPARATOR . rtrim($subDir, DIRECTORY_SEPARATOR) : '');
                    bs_ensure_dir($dir);
                    $abs = $dir . DIRECTORY_SEPARATOR . $filename;
                    $this->store->writeFile($abs, $html);
                    $this->store->forgetMeta($abs);
                    $saved++;
                    $savedComments[] = ['id' => $cid, 'path' => $this->store->relativePath($abs)];
                }

                if ($totalPages <= 1 && count($comments) < $perPage) break;
                $page++;
            }
        }

        return [
            'saved' => $saved,
            'skipped' => $skipped,
            'total' => $total,
            'pages' => 0,
            'total_pages' => 0,
            'fixes' => [],
            'fix_lang' => '',
            'error' => !empty($fetchErrors) ? implode(' | ', $fetchErrors) : null,
        ];
    }

    public function runFullCommentsExport(array $overrides = []): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');
        $pageTypes = self::pageTypes();
        $cfgTypes = is_array($this->cfg['page_types'] ?? null) && !empty($this->cfg['page_types'])
            ? array_values(array_intersect(array_keys($pageTypes), $this->cfg['page_types']))
            : array_keys($pageTypes);
        $typeFolder = (bool)($this->cfg['type_folder'] ?? true);
        $exportMode = (string)($overrides['export_mode'] ?? 'all');
        if (!in_array($exportMode, ['all', 'insert', 'update'], true)) $exportMode = 'all';
        $dryRun = !empty($overrides['dry_run']);
        $batchLimit = max(1, (int)($overrides['batch'] ?? ($this->cfg['send_batch_limit'] ?? 200)));
        $exportId = true;

        $files = $this->commentsScanFiles($cfgTypes, $typeFolder, []);
        $items = [];
        $idx = 0;
        $legacyMarkers = ['<!-- CONTENT SEPARATOR BELOW -->', '<!-- ARTICLE SEPARATOR BELOW -->', '<-- РАЗДЕЛИТЕЛЬ СТАТЬЯ НИЖЕ --!>', '<!-- PAGE SEPARATOR BELOW -->'];

        foreach ($files as $file) {
            $idx++;
            $relPath = $this->store->relativePath($file);
            $html = $this->store->readFile($file);
            $meta = HtmlDocument::extractAllMeta($html);
            $cid = (int)($meta['id'] ?? 0);
            $parentId = (int)($meta['parent_id'] ?? 0);
            $pageId = (int)($meta['page_id'] ?? 0);
            $pageTypeInternal = trim((string)($meta['page_type'] ?? ''));
            [$friendly, $typeFor] = $this->resolveType($pageTypes, $pageTypeInternal);
            $text = HtmlDocument::extractContentAfterMarkers($html, $legacyMarkers);
            $textGood = '';
            $textBad = '';
            if (preg_match('/<!-- TEXT_GOOD -->(.*?)(?=<!-- TEXT_BAD -->|$)/s', $html, $m)) $textGood = trim($m[1]);
            if (preg_match('/<!-- TEXT_BAD -->(.*)$/s', $html, $m)) $textBad = trim($m[1]);

            $payload = [
                'type' => $typeFor,
                'page_type' => $friendly,
                'page_id' => $pageId,
                'parent_id' => $parentId,
                'author_name' => (string)($meta['author_name'] ?? ''),
                'author_email' => (string)($meta['author_email'] ?? ''),
                'author_userid' => (int)($meta['author_userid'] ?? 0),
                'rating' => (int)($meta['rating'] ?? 0),
                'text' => $text,
                'text_good' => $textGood,
                'text_bad' => $textBad,
                'hide' => (int)($meta['hide'] ?? 0),
            ];
            if ($exportId && $cid > 0) $payload['id'] = $cid;

            $items[] = [
                'idx' => $idx,
                'payload' => $payload,
                'type_for' => $typeFor,
                'friendly' => $friendly,
            ];
        }

        $summary = ['created' => 0, 'updated' => 0, 'errors' => 0, 'skipped_exist' => 0];
        $errorDetails = [];
        $batchErrors = [];
        $batches = 0;
        $processed = count($items);

        if (!$dryRun && !empty($items)) {
            $create = [];
            $update = [];
            foreach ($items as $pos => $it) {
                $hasId = $exportId && !empty($it['payload']['id']) && (int)$it['payload']['id'] > 0;
                if ($hasId && $exportMode !== 'insert') $update[] = $pos;
                else $create[] = $pos;
            }
            foreach ([['idx' => $create, 'method' => 'POST'], ['idx' => $update, 'method' => 'PUT']] as $group) {
                foreach (array_chunk($group['idx'], $batchLimit) as $posChunk) {
                    $payloads = [];
                    foreach ($posChunk as $pIdx) $payloads[] = $items[$pIdx]['payload'];
                    $first = $items[$posChunk[0]];
                    $query = ['type' => ($first['type_for'] ?? 'pages'), 'page_type' => ($first['friendly'] ?? 'page')];
                    $batches++;
                    $res = $this->api->batch('comments', 'comments', $payloads, $group['method'], $query);
                    if (!$res['ok']) {
                        $msg = $res['error'] !== '' ? $res['error'] : ('HTTP ' . $res['http']);
                        $batchErrors[] = $msg;
                        $summary['errors'] += count($posChunk);
                        foreach ($posChunk as $pIdx) $errorDetails[] = '#' . $items[$pIdx]['idx'] . ': ' . $msg;
                        continue;
                    }
                    $data = is_array($res['data']) ? $res['data'] : [];
                    $list = ApiClient::extractResults($data, 'comments', ['comment']);
                    foreach ($posChunk as $k => $pIdx) {
                        $r = $list[$k] ?? [];
                        if (!is_array($r)) $r = [];
                        $gl = $r['errors_global'] ?? [];
                        if (is_string($gl)) $gl = $gl !== '' ? [$gl] : [];
                        $fe = $r['errors'] ?? [];
                        if (!empty($gl) || !empty($fe) || empty($r)) {
                            $summary['errors']++;
                            $parts = array_merge((array)$gl, array_map(function ($v) {
                                return is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v;
                            }, (array)$fe));
                            if (empty($r)) $parts[] = 'Нет ответа для данной записи';
                            $errorDetails[] = '#' . $items[$pIdx]['idx'] . ': ' . implode('; ', $parts);
                        } else {
                            if (array_key_exists('added', $r)) $summary['created']++; else $summary['updated']++;
                        }
                    }
                }
            }
        }

        return [
            'files' => count($files),
            'processed' => $processed,
            'skipped' => 0,
            'created' => $summary['created'],
            'updated' => $summary['updated'],
            'errors' => $summary['errors'],
            'skipped_exist' => 0,
            'error_details' => $errorDetails,
            'skipped_details' => [],
            'batch_errors' => $batchErrors,
            'batches' => $batches,
            'dry_run' => $dryRun,
            'export_mode' => $exportMode,
            'chunk' => $batchLimit,
        ];
    }
}
