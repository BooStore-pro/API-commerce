<?php
// Boostore.pro AI Manager v2 — blog articles module

class ArticlesModule extends BaseModule
{
    public static function settingsDefinitions(): array
    {
        return array_merge(
            self::baseGeneralSettings(),
            self::categorySettings(),
            self::folderSettings(true, true),
            self::dateStatusSettings(true),
            [self::referenceLangSetting('pl')],
            self::fixSettings(),
            [
                ['key' => 'export_article_id', 'type' => 'checkbox', 'label' => 'lbl_id_field', 'group' => 'fields', 'default' => false],
                ['key' => 'export_category_id', 'type' => 'checkbox', 'label' => 'lbl_parent_id_field', 'group' => 'fields', 'default' => false],
                ['key' => 'export_category_name', 'type' => 'checkbox', 'label' => 'lbl_parent_name_field', 'group' => 'fields', 'default' => true],
            ]
        );
    }

    public static function fixFieldMap(): array
    {
        return [
            'multilangid' => 'multilangid',
            'planned' => 'planned',
            'status' => 'status',
            'datestamp' => 'datestamp',
        ];
    }

    public function dataSubdir(): string { return 'blog'; }
    public function apiPath(): string { return 'blog/articles'; }
    public function listKey(): string { return 'articles'; }
    public function responseItemKeys(): array { return ['article']; }
    public function hasCategories(): bool { return true; }
    public function plannedOverride(): bool { return true; }
    public function plannedFolderSupport(): bool { return true; }
    public function categoryFolderSupport(): bool { return true; }
    public function importOnlyNamedSupport(): bool { return true; }
    public function exportIdFlagKeys(): array { return ['export_article_id']; }
    public function exportParentIdFlagKeys(): array { return ['export_category_id']; }
    public function exportParentNameFlagKeys(): array { return ['export_category_name']; }

    protected function importRecord(array $item, array $ctx): ?array
    {
        $allowed = $ctx['allowed_categories'] ?? [];
        $catId = (int)($item['category_id'] ?? 0);
        $categoryName = (string)($item['category_name'] ?? ($item['category'] ?? ($allowed[$catId] ?? '')));
        $id = (int)($item['id'] ?? 0);
        $name = (string)($item['name'] ?? ($item['slug'] ?? ''));
        $slug = (string)($item['slug'] ?? $name);
        $language = (string)($item['language'] ?? 'ru');
        $name = bs_strip_lang_suffix($name);
        $slug = bs_strip_lang_suffix($slug);
        if (!empty($ctx['import_only_named']) && trim($name) === '') return null;

        $title = (string)($item['title'] ?? '');
        $metaTitle = (string)($item['meta_title'] ?? '');
        $metaDesc = (string)($item['meta_description'] ?? '');
        $metaKeywords = (string)($item['meta_keywords'] ?? '');
        $description = (string)($item['description'] ?? '');
        $shortDesc = (string)($item['short_description'] ?? '');
        $status = array_key_exists('status', $item) ? (int)$item['status'] : 1;
        $priority = (int)($item['priority'] ?? 0);
        $subdomain = (int)($item['subdomain'] ?? 0);
        $view = (int)($item['view'] ?? 0);
        $settingsComments = (string)($item['settings_comments'] ?? '');
        $settingsTags = (int)($item['settings_tags'] ?? 0);
        $comments = (int)($item['comments'] ?? 0);
        $settingsRating = (int)($item['settings_rating'] ?? 0);
        $password = (string)($item['password'] ?? '');
        $showTree = (int)($item['show_tree'] ?? 0);
        $showInlist = (int)($item['show_inlist'] ?? 0);
        $showPeriod = (int)($item['show_period'] ?? 0);
        $schema = (int)($item['schema'] ?? 6);
        $planned = (int)($item['planned'] ?? 0);
        $rating = (int)($item['rating'] ?? 0);
        $datestamp = $item['datestamp'] ?? '';
        $dateLastedit = (string)($item['date_lastedit'] ?? '');
        if ($datestamp !== '' && $datestamp !== null) {
            $randSec = 21600 + ((int)hexdec(substr(md5($slug), 0, 7)) % 61200);
            if (ctype_digit((string)$datestamp)) {
                $dt = (int)$datestamp;
                if ($dt % 86400 === 0) $datestamp = $dt + $randSec;
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}([ T]00:00(:00)?)?$/', (string)$datestamp)) {
                $datestamp = substr((string)$datestamp, 0, 10) . ' ' . gmdate('H:i:s', $randSec);
            }
        }
        $multilangid = $item['multilangid'] ?? '';
        $tags = (string)($item['tags'] ?? '');

        $subDir = '';
        if (!empty($ctx['planned_folder']) && $planned) $subDir = 'planned' . DIRECTORY_SEPARATOR;
        if (!empty($ctx['category_folder']) && $categoryName !== '') $subDir .= $categoryName . DIRECTORY_SEPARATOR;

        $safeName = bs_safe_filename_part($name);
        if ($safeName === (string)$id) $safeName = '';
        $filename = $id . ($safeName !== '' ? '-' . $safeName : '') . '-' . $language . '.html';

        $meta = [
            'id' => $id,
            'name' => $name,
            'slug' => $slug,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'meta_keywords' => $metaKeywords,
            'language' => $language,
            'status' => $status,
            'category_id' => $catId,
            'category_name' => $categoryName,
            'priority' => $priority,
            'subdomain' => $subdomain,
            'view' => $view,
            'settings_comments' => $settingsComments,
            'settings_tags' => $settingsTags,
            'comments' => $comments,
            'settings_rating' => $settingsRating,
            'password' => $password,
            'show_tree' => $showTree,
            'show_inlist' => $showInlist,
            'show_period' => $showPeriod,
            'schema' => $schema,
            'planned' => $planned,
            'rating' => $rating,
            'datestamp' => $datestamp,
            'date_lastedit' => $dateLastedit,
            'multilangid' => $multilangid,
            'tags' => $tags,
        ];
        $html = HtmlDocument::metaTag('title', $title)
            . HtmlDocument::metaLines($meta)
            . HtmlDocument::metaTag('delete', 'false')
            . '<!-- CONTENT SEPARATOR BELOW -->' . "\n" . $shortDesc . "\n"
            . '<!-- MAIN CONTENT -->' . "\n" . $description . "\n";

        return [
            'filename' => $filename,
            'subdir' => $subDir,
            'html' => $html,
            'meta' => $meta,
            'preview' => $description,
            'summary' => ['category' => $categoryName],
        ];
    }

    protected function exportPayload(string $html, array $meta, array $ctx): ?array
    {
        $p = $ctx['params'];
        $title = (string)($meta['title'] ?? '');
        $metaTitle = (string)($meta['meta_title'] ?? '');
        $metaDesc = (string)($meta['meta_description'] ?? '');
        $metaKeywords = (string)($meta['meta_keywords'] ?? '');
        $slug = (string)($meta['slug'] ?? '');
        $language = (string)($meta['language'] ?? 'ru');
        $categoryName = (string)($meta['category_name'] ?? ('sitecreate_' . $language));
        $catId = (int)($meta['category_id'] ?? 0);
        $priority = (int)($meta['priority'] ?? 0);
        $subdomain = (int)($meta['subdomain'] ?? 0);
        $view = (int)($meta['view'] ?? 0);
        $settingsComments = (string)($meta['settings_comments'] ?? '');
        $settingsTags = (int)($meta['settings_tags'] ?? 0);
        $comments = (int)($meta['comments'] ?? 0);
        $settingsRating = (int)($meta['settings_rating'] ?? 0);
        $password = (string)($meta['password'] ?? '');
        $showTree = (int)($meta['show_tree'] ?? 0);
        $showInlist = (int)($meta['show_inlist'] ?? 0);
        $showPeriod = (int)($meta['show_period'] ?? 0);
        $schema = (int)($meta['schema'] ?? 6);
        $planned = (int)($meta['planned'] ?? 0);
        $rating = (int)($meta['rating'] ?? 0);
        $tags = bs_decode_tags((string)($meta['tags'] ?? ''));
        $articleId = (int)($meta['id'] ?? 0);
        if ($articleId === 0 && preg_match('/\/(\d+)[-\/]/', $ctx['file'], $m)) $articleId = (int)$m[1];
        $multilangid = (string)($meta['multilangid'] ?? '');

        $status = (int)$ctx['status'];
        if ($ctx['override_planned'] !== null) $planned = (int)$ctx['override_planned'];
        $datestamp = $ctx['datestamp'];

        $content = HtmlDocument::extractContentAfterMarkers($html);
        [$shortDesc, $description] = HtmlDocument::splitAtMarker($content, '<!-- MAIN CONTENT -->');
        if ($shortDesc === null) $shortDesc = '';
        $description = trim((string)$description);

        $payload = [
            'title' => $title,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDesc,
            'meta_keywords' => $metaKeywords,
            'tags' => $tags,
            'description' => $description,
            'short_description' => $shortDesc,
            'name' => $slug,
            'slug' => $slug,
            'slug_search' => $slug,
            'language' => $language,
            'status' => $status,
            'planned' => $planned,
            'datestamp' => $datestamp,
            'schema' => $schema,
            'priority' => $priority,
            'view' => $view,
            'settings_comments' => $settingsComments,
            'settings_tags' => $settingsTags,
            'comments' => $comments,
            'settings_rating' => $settingsRating,
            'password' => $password,
            'show_tree' => (string)$showTree,
            'show_inlist' => $showInlist,
            'show_period' => $showPeriod,
            'rating' => $rating,
        ];
        $doDelete = isset($meta['delete']) && strtolower((string)$meta['delete']) === 'true';
        if ($doDelete && $articleId > 0) {
            $payload['delete'] = true;
            $payload['id'] = $articleId;
        }
        if ($ctx['export_mode'] !== 'insert') $payload['update_exists'] = true;
        if ($articleId > 0 && ($ctx['flag_id'] || $ctx['export_mode'] === 'update' || $ctx['text_only'])) {
            $payload['id'] = $articleId;
        } elseif ($articleId === 0 && ctype_digit($slug)) {
            $payload['id'] = (int)$slug;
        }
        if ($ctx['flag_parent_id'] && $catId > 0) $payload['category_id'] = $catId;
        if ($ctx['flag_parent_name'] && $categoryName !== '') $payload['category'] = $categoryName;
        if ($multilangid !== '') $payload['multilangid'] = $multilangid;
        if ($ctx['text_only']) {
            $keep = ['id', 'slug_search', 'update_exists', 'delete', 'title', 'description', 'short_description', 'name', 'slug', 'language'];
            $payload = array_intersect_key($payload, array_flip($keep));
        }
        return [
            'payload' => $payload,
            'slug' => $slug,
            'id' => $articleId,
            'multilangid' => $multilangid,
            'preview' => $description,
        ];
    }
}
