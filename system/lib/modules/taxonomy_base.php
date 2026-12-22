<?php
// Boostore.pro AI Manager v2 — shared taxonomy module (categories / producers / collections)

abstract class TaxonomyModule extends BaseModule
{
    abstract public function prefix(): string;
    abstract public function collectionKey(): string;

    public static function fixFieldMap(): array
    {
        return [
            'multilangid' => 'multilangid',
            'status' => 'status',
            'datestamp' => 'datestamp',
        ];
    }

    public static function taxonomySettingsDefinitions(array $fieldDefs): array
    {
        return array_merge(
            self::baseGeneralSettings(),
            self::categorySettings(),
            self::folderSettings(false, false),
            self::dateStatusSettings(false),
            [self::referenceLangSetting('pl')],
            self::fixSettings(),
            $fieldDefs
        );
    }

    public function apiPath(): string
    {
        return 'products/' . $this->collectionKey();
    }

    public function listKey(): string
    {
        return $this->collectionKey();
    }

    public function responseItemKeys(): array
    {
        return [$this->prefix(), rtrim($this->prefix(), 'y')];
    }

    public function dataSubdir(): string
    {
        return 'shop_' . $this->collectionKey();
    }

    public function hasCategories(): bool { return true; }
    public function categoryFilterRequiresKnown(): bool { return false; }
    public function importOnlyNamedSupport(): bool { return true; }

    public function exportIdFlagKeys(): array
    {
        $p = $this->prefix();
        $keys = ['export_article_id', 'export_product_id'];
        if ($p !== 'category') $keys[] = 'export_' . $p . '_id';
        return $keys;
    }

    public function exportParentIdFlagKeys(): array
    {
        return ['export_category_id'];
    }

    public function exportParentNameFlagKeys(): array
    {
        $p = $this->prefix();
        $keys = ['export_category_name'];
        if ($p !== 'category') $keys[] = 'export_' . $p . '_name';
        return $keys;
    }

    public static function taxonomyFlagDefs(): array
    {
        return [
            ['key' => 'export_article_id', 'type' => 'checkbox', 'label' => 'lbl_id_field', 'group' => 'fields', 'default' => false],
            ['key' => 'export_category_id', 'type' => 'checkbox', 'label' => 'lbl_parent_id_field', 'group' => 'fields', 'default' => false],
            ['key' => 'export_category_name', 'type' => 'checkbox', 'label' => 'lbl_parent_name_field', 'group' => 'fields', 'default' => true],
        ];
    }

    protected function extraImportMeta(array $item): array { return []; }
    protected function extraExportPayload(array $meta): array { return []; }

    protected function importItemCategory(array $item): array
    {
        $p = $this->prefix();
        return [(int)($item[$p . '_parent_id'] ?? 0), (string)($item[$p . '_name'] ?? '')];
    }

    protected function exportCategory(array $meta): ?array
    {
        $p = $this->prefix();
        return [
            (int)($meta[$p . '_parent_id'] ?? ($meta['category_id'] ?? 0)),
            (string)($meta[$p . '_name'] ?? ($meta['category_name'] ?? '')),
        ];
    }

    protected function importRecord(array $item, array $ctx): ?array
    {
        $p = $this->prefix();
        $id = (int)($item[$p . '_id'] ?? 0);
        $rawName = (string)($item[$p . '_name'] ?? '');
        $name = bs_strip_lang_suffix($rawName);
        $slug = $name;
        $language = (string)($item[$p . '_lang'] ?? 'ru');
        if (!empty($ctx['import_only_named']) && trim($name) === '') return null;

        $title = (string)($item[$p . '_title_inpage'] ?? ($item[$p . '_title'] ?? ''));
        $metaTitle = (string)($item[$p . '_title_seo_append'] ?? '');
        $metaDesc = (string)($item[$p . '_meta_d'] ?? '');
        $metaKeywords = (string)($item[$p . '_meta_k'] ?? '');
        $description = (string)($item[$p . '_description_seo_append'] ?? '');
        $button = (string)($item[$p . '_button'] ?? '');
        $status = (int)($item[$p . '_access'] ?? 0);
        $priority = (int)($item[$p . '_position'] ?? 0);
        $subdomain = (int)($item['subdomain'] ?? 0);
        $view = (int)($item[$p . '_view'] ?? 0);
        $settingsComments = (string)($item[$p . '_settings_comments'] ?? '');
        $settingsTags = (int)($item[$p . '_settings_tags'] ?? 0);
        $comments = (int)($item[$p . '_comments'] ?? 0);
        $settingsRating = (int)($item[$p . '_settings_rating'] ?? 0);
        $showTree = (int)($item[$p . '_show_tree'] ?? 0);
        $showPeriod = (int)($item[$p . '_show_period'] ?? 0);
        $rating = (int)($item[$p . '_rating'] ?? 0);
        $datestamp = $item[$p . '_datestamp'] ?? '';
        $multilangid = $item[$p . '_multilangid'] ?? '';
        $tags = (string)($item['tags'] ?? '');
        $visible = (int)($item[$p . '_visible'] ?? 1);
        $text = (string)($item[$p . '_text'] ?? '');
        $imageRaw = $item[$p . '_image'] ?? '';
        $image = is_array($imageRaw) ? (string)($imageRaw['src'] ?? '') : (string)$imageRaw;
        $imageSettings = (int)($item[$p . '_image_settings'] ?? 0);
        $settingsChild = (int)($item[$p . '_settings_childproductshow'] ?? 0);
        $settingsStyle = (int)($item[$p . '_settings_style'] ?? 0);
        $settingsSibling = (int)($item[$p . '_settings_sibling'] ?? 0);
        $googleCatId = (int)($item[$p . '_googlegoods_catid'] ?? 0);
        $promuaCatId = (int)($item[$p . '_promua_catid'] ?? 0);
        $rozetkaTitle = (string)($item[$p . '_rozetkaua_title'] ?? '');
        $merchantCategory = (string)($item[$p . '_merchant_product_category'] ?? '');
        $gmProductType = (string)($item[$p . '_gm_product_type'] ?? '');
        $gmSizetype = (int)($item[$p . '_gm_sizetype'] ?? 0);
        $priceRozetka = (string)($item[$p . '_priceappend_rozetka'] ?? '');
        $pricePromua = (string)($item[$p . '_priceappend_promua'] ?? '');
        $countProducts = (int)($item[$p . '_count_products'] ?? 0);
        $countSubcategories = (int)($item[$p . '_count_subcategories'] ?? 0);
        $level = (int)($item[$p . '_level'] ?? 0);
        $tree = $item[$p . '_tree'] ?? '';
        $textPosition = (int)($item[$p . '_text_position'] ?? 0);
        $author = (int)($item[$p . '_author'] ?? 0);
        $parentId = (int)($item[$p . '_parent_id'] ?? 0);

        $meta = [
            'id' => $id,
            $p . '_id' => $id,
            'name' => $name,
            'slug' => $slug,
            $p . '_name' => $rawName,
            $p . '_title' => $title,
            $p . '_lang' => $language,
            $p . '_parent_id' => $parentId,
            $p . '_visible' => $visible,
            $p . '_show_tree' => $showTree,
            $p . '_access' => $status,
            $p . '_position' => $priority,
            $p . '_view' => $view,
            $p . '_rating' => $rating,
            $p . '_multilangid' => $multilangid,
            $p . '_image' => $image,
            $p . '_image_settings' => $imageSettings,
            $p . '_level' => $level,
            $p . '_tree' => $tree,
            $p . '_text_position' => $textPosition,
            $p . '_count_products' => $countProducts,
            $p . '_count_subcategories' => $countSubcategories,
            $p . '_title_inpage' => $title,
            $p . '_title_seo_append' => $metaTitle,
            $p . '_description_seo_append' => $description,
            $p . '_meta_d' => $metaDesc,
            $p . '_meta_k' => $metaKeywords,
            $p . '_settings_comments' => $settingsComments,
            $p . '_settings_tags' => $settingsTags,
            $p . '_comments' => $comments,
            $p . '_settings_rating' => $settingsRating,
            $p . '_settings_childproductshow' => $settingsChild,
            $p . '_settings_style' => $settingsStyle,
            $p . '_settings_sibling' => $settingsSibling,
            $p . '_googlegoods_catid' => $googleCatId,
            $p . '_promua_catid' => $promuaCatId,
            $p . '_rozetkaua_title' => $rozetkaTitle,
            $p . '_merchant_product_category' => $merchantCategory,
            $p . '_gm_product_type' => $gmProductType,
            $p . '_gm_sizetype' => $gmSizetype,
            $p . '_priceappend_rozetka' => $priceRozetka,
            $p . '_priceappend_promua' => $pricePromua,
            $p . '_author' => $author,
            'tags' => $tags,
            'language' => $language,
            'status' => $status,
            'subdomain' => $subdomain,
            'priority' => $priority,
            'view' => $view,
            'rating' => $rating,
            'datestamp' => $datestamp,
            'multilangid' => $multilangid,
        ];

        $meta = array_merge($meta, $this->extraImportMeta($item));

        $safeName = bs_safe_filename_part($name);
        if ($safeName === (string)$id) $safeName = '';
        $filename = $id . ($safeName !== '' ? '-' . $safeName : '') . '-' . $language . '.html';

        $upper = strtoupper($p);
        $html = HtmlDocument::metaTag('title', $title)
            . HtmlDocument::metaLines($meta)
            . '<!-- ' . $upper . ' TEXT BELOW -->' . "\n" . $text . "\n"
            . '<!-- ' . $upper . ' BUTTON BELOW -->' . "\n" . $button . "\n";

        return [
            'filename' => $filename,
            'subdir' => '',
            'html' => $html,
            'meta' => $meta,
            'preview' => $text,
            'summary' => ['category' => $rawName],
        ];
    }

    protected function exportPayload(string $html, array $meta, array $ctx): ?array
    {
        $p = $this->prefix();
        $upper = strtoupper($p);
        $textMarker = '<!-- ' . $upper . ' TEXT BELOW -->';
        $buttonMarker = '<!-- ' . $upper . ' BUTTON BELOW -->';

        $title = (string)($meta['title'] ?? ($meta[$p . '_title_inpage'] ?? ($meta[$p . '_title'] ?? '')));
        $metaTitle = (string)($meta['meta_title'] ?? ($meta[$p . '_title_seo_append'] ?? ''));
        $metaDesc = (string)($meta['meta_description'] ?? ($meta[$p . '_meta_d'] ?? ''));
        $metaKeywords = (string)($meta['meta_keywords'] ?? ($meta[$p . '_meta_k'] ?? ''));
        $slug = (string)($meta['slug'] ?? ($meta[$p . '_name'] ?? ''));
        $language = (string)($meta['language'] ?? ($meta[$p . '_lang'] ?? 'ru'));
        $parentId = (int)($meta[$p . '_parent_id'] ?? 0);
        $parentName = (string)($meta[$p . '_name'] ?? ($meta['name'] ?? ('sitecreate_' . $language)));
        $visible = (int)($meta[$p . '_visible'] ?? 1);
        $textPosition = (int)($meta[$p . '_text_position'] ?? 0);
        $image = (string)($meta[$p . '_image'] ?? '');
        $settingsComments = (string)($meta[$p . '_settings_comments'] ?? '');
        $settingsTags = (int)($meta[$p . '_settings_tags'] ?? 0);
        $comments = (int)($meta[$p . '_comments'] ?? 0);
        $settingsRating = (int)($meta[$p . '_settings_rating'] ?? 0);
        $password = (string)($meta[$p . '_password'] ?? ($meta['password'] ?? ''));
        $view = (int)($meta[$p . '_view'] ?? ($meta['view'] ?? 0));
        $rating = (int)($meta[$p . '_rating'] ?? ($meta['rating'] ?? 0));
        $tags = bs_decode_tags((string)($meta['tags'] ?? ''));
        $articleId = (int)($meta['id'] ?? 0);
        if ($articleId === 0 && preg_match('/\/(\d+)[-\/]/', $ctx['file'], $m)) $articleId = (int)$m[1];
        $multilangid = (string)($meta['multilangid'] ?? ($meta[$p . '_multilangid'] ?? ''));
        $button = HtmlDocument::extractSection($html, $buttonMarker);
        $text = HtmlDocument::extractSection($html, $textMarker, $buttonMarker);
        $seoDesc = (string)($meta[$p . '_description_seo_append'] ?? $metaKeywords);

        $payload = [
            $p . '_name' => $slug,
            $p . '_title' => $title,
            $p . '_lang' => $language,
            $p . '_parent_id' => $parentId,
            $p . '_visible' => $visible,
            $p . '_text' => $text,
            $p . '_text_position' => $textPosition,
            $p . '_image' => $image,
            $p . '_meta_d' => $metaDesc,
            $p . '_meta_k' => $metaKeywords,
            $p . '_title_inpage' => $title,
            $p . '_title_seo_append' => $metaTitle,
            $p . '_description_seo_append' => $seoDesc,
            $p . '_button' => $button,
            $p . '_settings_comments' => $settingsComments,
            $p . '_settings_tags' => $settingsTags,
            $p . '_comments' => $comments,
            $p . '_settings_rating' => $settingsRating,
            $p . '_password' => $password,
            $p . '_view' => $view,
            $p . '_rating' => $rating,
            $p . '_datestamp' => $ctx['datestamp'],
            $p . '_multilangid' => $multilangid,
            'tags' => $tags,
            'slug' => $slug,
        ];

        $payload[$p . '_access'] = (int)($meta[$p . '_access'] ?? 0);
        $payload[$p . '_position'] = (int)($meta[$p . '_position'] ?? 0);
        $payload[$p . '_show_tree'] = (int)($meta[$p . '_show_tree'] ?? 0);
        $payload = array_merge($payload, $this->extraExportPayload($meta));

        $doDelete = isset($meta['delete']) && strtolower((string)$meta['delete']) === 'true';
        if ($doDelete && $articleId > 0) {
            $payload['delete'] = true;
            $payload['id'] = $articleId;
        }
        if ($ctx['export_mode'] !== 'insert') $payload['update_exists'] = true;
        if ($articleId > 0) {
            $payload[$p . '_id'] = $articleId;
            $payload['id'] = $articleId;
        }
        $collectionKey = $this->collectionKey();
        if ($ctx['flag_parent_id'] && $parentId > 0) {
            $payload[$collectionKey] = [['id' => $parentId, 'name' => $parentName]];
        } elseif ($ctx['flag_parent_name'] && $parentName !== '') {
            $payload[$collectionKey] = [['name' => $parentName]];
        }
        if ($multilangid !== '') $payload['multilangid'] = $multilangid;
        if ($ctx['text_only']) {
            $keep = [$p . '_id', 'id', 'update_exists', $p . '_name', $p . '_text', $p . '_text_position', $p . '_button', $p . '_lang', 'slug'];
            $payload = array_intersect_key($payload, array_flip($keep));
        }
        return [
            'payload' => $payload,
            'slug' => $slug,
            'id' => $articleId,
            'multilangid' => $multilangid,
            'preview' => $text,
        ];
    }
}
