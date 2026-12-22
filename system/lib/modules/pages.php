<?php
// Boostore.pro AI Manager v2 — site pages module

class PagesModule extends BaseModule
{
    public static function settingsDefinitions(): array
    {
        return array_merge(
            self::baseGeneralSettings(),
            self::dateStatusSettings(false),
            [self::referenceLangSetting('ru')],
            self::fixSettings()
        );
    }

    public static function fixFieldMap(): array
    {
        return [
            'multilangid' => 'multilangid',
            'status' => 'status',
            'datestamp' => 'datestamp',
        ];
    }

    public function dataSubdir(): string { return 'pages'; }
    public function apiPath(): string { return 'pages'; }
    public function listKey(): string { return 'pages'; }
    public function responseItemKeys(): array { return ['page']; }

    protected function importRecord(array $item, array $ctx): ?array
    {
        $id = (int)($item['id'] ?? 0);
        $name = (string)($item['name'] ?? ($item['slug'] ?? (string)$id));
        $slug = (string)($item['slug'] ?? $name);
        $language = (string)($item['language'] ?? 'ru');
        $name = bs_strip_lang_suffix($name);
        $slug = bs_strip_lang_suffix($slug);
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
        $show = (int)($item['show'] ?? 0);
        $schema = (int)($item['schema'] ?? 6);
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
        $catTree = $item['cat_tree'] ?? '';
        $author = $item['author'] ?? '';
        $metaHtml = $item['meta_html'] ?? '';
        $safeName = bs_safe_filename_part($name);
        if ($safeName === '') $safeName = (string)$id;
        $filename = $id . '-' . $safeName . '-' . $language . '.html';

        $meta = [
            'id' => $id, 'name' => $name, 'slug' => $slug,
            'meta_title' => $metaTitle, 'meta_description' => $metaDesc, 'meta_keywords' => $metaKeywords,
            'language' => $language, 'status' => $status, 'short_description' => $shortDesc,
            'priority' => $priority, 'subdomain' => $subdomain, 'view' => $view,
            'settings_comments' => $settingsComments, 'settings_tags' => $settingsTags,
            'comments' => $comments, 'settings_rating' => $settingsRating,
            'password' => $password, 'show_tree' => $showTree, 'show_inlist' => $showInlist, 'show' => $show,
            'schema' => $schema, 'rating' => $rating, 'datestamp' => $datestamp,
            'date_lastedit' => $dateLastedit, 'multilangid' => $multilangid, 'tags' => $tags,
            'meta_html' => $metaHtml, 'cat_tree' => $catTree, 'author' => $author,
        ];
        $html = HtmlDocument::metaTag('title', $title)
            . HtmlDocument::metaLines($meta)
            . HtmlDocument::metaTag('delete', 'false')
            . '<!-- CONTENT SEPARATOR BELOW -->' . "\n" . $description . "\n";

        return [
            'filename' => $filename,
            'subdir' => '',
            'html' => $html,
            'meta' => $meta,
            'preview' => $description,
            'summary' => ['show' => $show, 'catTree' => $catTree, 'author' => $author],
        ];
    }

    protected function shouldSkipExportFile(array $meta, string $file): bool
    {
        return in_array(strtolower((string)($meta['slug'] ?? '')), ['llm', 'webmanifest', 'robots'], true);
    }

    protected function exportPayload(string $html, array $meta, array $ctx): ?array
    {
        $title = (string)($meta['title'] ?? '');
        $metaTitle = (string)($meta['meta_title'] ?? '');
        $metaDesc = (string)($meta['meta_description'] ?? '');
        $metaKeywords = (string)($meta['meta_keywords'] ?? '');
        $slug = (string)($meta['slug'] ?? '');
        $language = (string)($meta['language'] ?? 'ru');
        $shortDesc = (string)($meta['short_description'] ?? '');
        $priority = (int)($meta['priority'] ?? 0);
        $subdomain = (int)($meta['subdomain'] ?? 0);
        $view = (int)($meta['view'] ?? 0);
        $settingsComments = (string)($meta['settings_comments'] ?? '');
        $settingsTags = (int)($meta['settings_tags'] ?? 0);
        $comments = (int)($meta['comments'] ?? 0);
        $settingsRating = (int)($meta['settings_rating'] ?? 0);
        $password = (string)($meta['password'] ?? '');
        $showTree = (string)(int)($meta['show_tree'] ?? 0);
        $schema = (int)($meta['schema'] ?? 6);
        $rating = (int)($meta['rating'] ?? 0);
        $tags = bs_decode_tags((string)($meta['tags'] ?? ''));
        $articleId = (int)($meta['id'] ?? 0);
        if ($articleId === 0 && preg_match('/\/(\d+)[-\/]/', $ctx['file'], $m)) $articleId = (int)$m[1];
        $multilangid = (string)($meta['multilangid'] ?? '');
        $description = HtmlDocument::extractContentAfterMarkers($html);

        $payload = [
            'title' => $title, 'meta_title' => $metaTitle, 'meta_description' => $metaDesc, 'meta_keywords' => $metaKeywords,
            'tags' => $tags, 'description' => $description, 'short_description' => $shortDesc,
            'name' => $slug, 'slug' => $slug, 'slug_search' => $slug, 'language' => $language,
            'status' => (int)$ctx['status'], 'datestamp' => $ctx['datestamp'], 'schema' => $schema,
            'priority' => $priority, 'subdomain' => $subdomain, 'view' => $view,
            'settings_comments' => $settingsComments, 'settings_tags' => $settingsTags,
            'comments' => $comments, 'settings_rating' => $settingsRating,
            'password' => $password, 'show_tree' => $showTree, 'rating' => $rating,
        ];
        $doDelete = isset($meta['delete']) && strtolower((string)$meta['delete']) === 'true';
        if ($doDelete && $articleId > 0) {
            $payload['delete'] = true;
            $payload['id'] = $articleId;
        }
        if ($ctx['export_mode'] !== 'insert') $payload['update_exists'] = true;
        if ($articleId > 0) {
            $payload['id'] = $articleId;
        } elseif ($articleId === 0 && ctype_digit($slug)) {
            $payload['id'] = (int)$slug;
        }
        if ($multilangid !== '') $payload['multilangid'] = $multilangid;
        if ($ctx['text_only']) {
            $keep = ['id', 'slug_search', 'update_exists', 'delete', 'title', 'description', 'name', 'slug', 'language'];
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
