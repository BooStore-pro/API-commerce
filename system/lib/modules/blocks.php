<?php
// Boostore.pro AI Manager v2 — site blocks/menus module

class BlocksModule extends BaseModule
{
    public static function settingsDefinitions(): array
    {
        return array_merge(
            self::baseGeneralSettings(),
            self::dateStatusSettings(false),
            [self::referenceLangSetting('pl')],
            self::fixSettings()
        );
    }

    public static function fixFieldMap(): array
    {
        return ['status' => 'status'];
    }

    public function dataSubdir(): string { return 'blocks'; }
    public function apiPath(): string { return 'blocks'; }
    public function listKey(): string { return 'blocks'; }
    public function responseItemKeys(): array { return ['block']; }

    protected function importRecord(array $item, array $ctx): ?array
    {
        $id = (int)($item['id'] ?? 0);
        $name = (string)($item['name'] ?? ($item['slug'] ?? (string)$id));
        $slug = (string)($item['slug'] ?? $name);
        $language = (string)($item['language'] ?? 'ru');
        $name = bs_strip_lang_suffix($name);
        $slug = bs_strip_lang_suffix($slug);
        $title = (string)($item['title'] ?? '');
        $description = (string)($item['description'] ?? '');
        $position = (string)($item['position'] ?? '');
        $menuOrder = $item['menu_order'] ?? ($item['priority'] ?? 0);
        $show = $item['show'] ?? ($item['status'] ?? 1);
        $showOnPage = $item['show_on_page'] ?? 0;
        $showOnDevice = $item['show_on_device'] ?? 0;
        $access = $item['access'] ?? 0;
        $qsShow = $item['querystring_show'] ?? '';
        $qsHide = $item['querystring_hide'] ?? '';
        $qspShow = $item['querystrpos_show'] ?? '';
        $qspHide = $item['querystrpos_hide'] ?? '';
        $script = $item['script'] ?? 0;
        $scriptAsync = $item['script_async'] ?? 0;
        $div = $item['div'] ?? 0;

        $meta = [
            'id' => $id, 'name' => $name, 'slug' => $slug, 'language' => $language,
            'position' => $position, 'menu_order' => $menuOrder, 'show' => $show,
            'show_on_page' => $showOnPage, 'show_on_device' => $showOnDevice, 'access' => $access,
            'script' => $script, 'script_async' => $scriptAsync, 'div' => $div,
        ];
        foreach (['querystring_show' => $qsShow, 'querystring_hide' => $qsHide, 'querystrpos_show' => $qspShow, 'querystrpos_hide' => $qspHide] as $k => $v) {
            if (!empty($v)) $meta[$k] = $v;
        }

        $safeName = bs_safe_filename_part($name);
        if ($safeName === '') $safeName = (string)$id;
        $filename = $slug . '-' . $safeName . '-' . $language . '.html';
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
            'summary' => ['status' => (int)$show, 'planned' => 0],
        ];
    }

    protected function shouldSkipExportFile(array $meta, string $file): bool
    {
        return in_array(strtolower((string)($meta['slug'] ?? '')), ['llm', 'webmanifest', 'robots'], true);
    }

    protected function exportPayload(string $html, array $meta, array $ctx): ?array
    {
        $title = (string)($meta['title'] ?? '');
        $slug = (string)($meta['slug'] ?? '');
        $language = (string)($meta['language'] ?? 'ru');
        $position = (string)($meta['position'] ?? '');
        $menuOrder = (int)($meta['menu_order'] ?? 0);
        $show = (int)($meta['show'] ?? 1);
        $showOnPage = (int)($meta['show_on_page'] ?? 0);
        $showOnDevice = (int)($meta['show_on_device'] ?? 0);
        $access = (int)($meta['access'] ?? 0);
        $qsShow = (string)($meta['querystring_show'] ?? '');
        $qsHide = (string)($meta['querystring_hide'] ?? '');
        $qspShow = (string)($meta['querystrpos_show'] ?? '');
        $qspHide = (string)($meta['querystrpos_hide'] ?? '');
        $script = (int)($meta['script'] ?? 0);
        $scriptAsync = (int)($meta['script_async'] ?? 0);
        $div = (int)($meta['div'] ?? 0);
        $blockId = (int)($meta['id'] ?? 0);
        $multilangid = (string)($meta['multilangid'] ?? '');
        $description = HtmlDocument::extractContentAfterMarkers($html);

        $payload = ['name' => $slug, 'slug_search' => $slug, 'language' => $language, 'description' => $description, 'update_exists' => true];
        if ($title !== '') $payload['title'] = $title;
        if ($position !== '') $payload['position'] = $position;
        if ($menuOrder) $payload['menu_order'] = $menuOrder;
        if ($show !== '') $payload['show'] = $show;
        if ($showOnPage) $payload['show_on_page'] = $showOnPage;
        if ($showOnDevice) $payload['show_on_device'] = $showOnDevice;
        if ($access) $payload['access'] = $access;
        if ($qsShow !== '') $payload['querystring_show'] = $qsShow;
        if ($qsHide !== '') $payload['querystring_hide'] = $qsHide;
        if ($qspShow !== '') $payload['querystrpos_show'] = $qspShow;
        if ($qspHide !== '') $payload['querystrpos_hide'] = $qspHide;
        if ($script) $payload['script'] = $script;
        if ($scriptAsync) $payload['script_async'] = $scriptAsync;
        if ($div) $payload['div'] = $div;
        $doDelete = isset($meta['delete']) && strtolower((string)$meta['delete']) === 'true';
        if ($doDelete && $blockId > 0) {
            $payload['delete'] = true;
            $payload['id'] = $blockId;
        }
        if ($ctx['export_mode'] !== 'insert') $payload['update_exists'] = true;
        if ($blockId > 0) {
            $payload['id'] = $blockId;
        } elseif ($blockId === 0 && ctype_digit($slug)) {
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
            'id' => $blockId,
            'multilangid' => $multilangid,
            'preview' => $description,
        ];
    }
}
