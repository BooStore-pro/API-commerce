<?php
// Boostore.pro AI Manager v2 — shop products module

class ProductsModule extends BaseModule
{
    public static function settingsDefinitions(): array
    {
        return array_merge(
            self::baseGeneralSettings(),
            self::categorySettings(),
            self::folderSettings(false, false),
            self::dateStatusSettings(false),
            [self::referenceLangSetting('pl')],
            self::fixSettings(),
            [
                ['key' => 'export_product_id', 'type' => 'checkbox', 'label' => 'lbl_id_field', 'group' => 'fields', 'default' => false],
                ['key' => 'export_category_id', 'type' => 'checkbox', 'label' => 'lbl_parent_id_field', 'group' => 'fields', 'default' => false],
                ['key' => 'export_category_name', 'type' => 'checkbox', 'label' => 'lbl_parent_name_field', 'group' => 'fields', 'default' => true],
            ]
        );
    }

    public static function fixFieldMap(): array
    {
        return [
            'multilangid' => 'multilangid',
            'stock' => 'stock_status',
            'price' => 'price',
            'new' => 'new',
            'hit' => 'featured',
            'sale' => 'promotion',
            'price_old' => 'price_old',
            'additional' => 'additional',
            'currency' => 'currency',
            'status' => 'status',
            'datestamp' => 'datestamp',
        ];
    }

    public function dataSubdir(): string { return 'products'; }
    public function apiPath(): string { return 'products'; }
    public function listKey(): string { return 'products'; }
    public function responseItemKeys(): array { return ['product']; }
    public function hasCategories(): bool { return true; }
    public function categoryFilterRequiresKnown(): bool { return false; }
    public function importOnlyNamedSupport(): bool { return true; }
    public function exportIdFlagKeys(): array { return ['export_product_id']; }
    public function exportParentIdFlagKeys(): array { return ['export_category_id']; }
    public function exportParentNameFlagKeys(): array { return ['export_category_name']; }

    protected function importItemCategory(array $item): array
    {
        $catId = (int)($item['category_id'] ?? 0);
        $catName = (string)($item['category_name'] ?? ($item['category'] ?? ''));
        if (!empty($item['categories']) && is_array($item['categories'])) {
            $first = $item['categories'][0] ?? [];
            if ($catId === 0) $catId = (int)($first['id'] ?? 0);
            if ($catName === '') $catName = (string)($first['name'] ?? ($first['title'] ?? ''));
        }
        return [$catId, $catName];
    }

    protected function importRecord(array $item, array $ctx): ?array
    {
        [$catId, $categoryName] = $this->importItemCategory($item);
        $id = (int)($item['id'] ?? 0);
        $name = (string)($item['name'] ?? ($item['slug'] ?? ''));
        $slug = (string)($item['slug'] ?? '');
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
        $showTree = (int)($item['show_tree'] ?? 0);
        $showInlist = (int)($item['show_inlist'] ?? 0);
        $showPeriod = (int)($item['show_period'] ?? 0);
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

        $json = function ($value) {
            if (empty($value)) return '';
            if (is_string($value)) return $value;
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        };
        $stockStatus = (int)($item['stock_status'] ?? 0);
        $price = $item['price'] ?? '';
        $new = (int)($item['new'] ?? 0);
        $featured = !empty($item['featured']) ? 1 : 0;
        $promotion = (int)($item['promotion'] ?? 0);
        $priceOld = $item['regular_price'] ?? '';
        $sku = (string)($item['sku'] ?? '');
        $additional = (string)($item['additional'] ?? '');
        $currency = (string)($item['currency'] ?? '');
        $access = !empty($item['access']) ? 1 : 0;
        $stockStatusValue = (string)($item['stock_status_value'] ?? '');
        $stockQuantity = (int)($item['stock_quantity'] ?? 0);
        $discount = (string)($item['discount'] ?? '');
        $moq = (int)($item['moq'] ?? 0);
        $promotionText = (string)($item['promotion_text'] ?? '');
        $promotionExpires = (string)($item['promotion_expires'] ?? '');
        $boughtWith = (string)($item['bought_with'] ?? '');
        $productsSynonyms = (string)($item['products_synonyms'] ?? '');
        $producer = $json($item['producer'] ?? '');
        $images = $json($item['images'] ?? '');
        $productType = (int)($item['type'] ?? 0);
        $attributes = $json($item['attributes'] ?? '');
        $variationsExists = (int)($item['variations_exists'] ?? 0);
        $variations = $json($item['variations'] ?? '');
        $weight = (float)($item['weight'] ?? 0);
        $weightUnits = (int)($item['weight_units'] ?? 0);
        $dimensions = $json($item['dimensions'] ?? '');
        $video = (string)($item['video'] ?? '');
        $views = (int)($item['views'] ?? 0);
        $orders = (int)($item['orders'] ?? 0);
        $shippingPrice = (float)($item['shipping_price'] ?? 0);
        $freeDelivery = (int)($item['free_delivery'] ?? 0);
        $freeDeliveryBadge = (int)($item['free_delivery_badge'] ?? 0);
        $addDate = (string)($item['add_date'] ?? '');
        $lastEdit = (string)($item['last_edit'] ?? '');

        $safeName = bs_safe_filename_part($name);
        if ($safeName === (string)$id) $safeName = '';
        $filename = $id . ($safeName !== '' ? '-' . $safeName : '') . '-' . $language . '.html';

        $meta = [
            'id' => $id, 'name' => $name, 'slug' => $slug,
            'meta_title' => $metaTitle, 'meta_description' => $metaDesc, 'meta_keywords' => $metaKeywords,
            'language' => $language, 'status' => $status, 'short_description' => $shortDesc,
            'category_id' => $catId, 'category_name' => $categoryName,
            'priority' => $priority, 'subdomain' => $subdomain, 'view' => $view,
            'settings_comments' => $settingsComments, 'settings_tags' => $settingsTags,
            'comments' => $comments, 'settings_rating' => $settingsRating,
            'show_tree' => $showTree, 'show_inlist' => $showInlist, 'show_period' => $showPeriod,
            'schema' => $schema, 'rating' => $rating, 'datestamp' => $datestamp,
            'date_lastedit' => $dateLastedit, 'multilangid' => $multilangid, 'tags' => $tags,
            'stock_status' => $stockStatus, 'price' => $price, 'new' => $new,
            'featured' => $featured, 'promotion' => $promotion,
            'price_old' => $priceOld, 'sku' => $sku, 'additional' => $additional, 'currency' => $currency,
            'access' => $access, 'stock_status_value' => $stockStatusValue, 'stock_quantity' => $stockQuantity,
            'discount' => $discount, 'moq' => $moq, 'promotion_text' => $promotionText, 'promotion_expires' => $promotionExpires,
            'bought_with' => $boughtWith, 'products_synonyms' => $productsSynonyms, 'producer' => $producer,
            'images' => $images, 'type' => $productType, 'attributes' => $attributes,
            'variations_exists' => $variationsExists, 'variations' => $variations,
            'weight' => $weight, 'weight_units' => $weightUnits, 'dimensions' => $dimensions,
            'video' => $video, 'views' => $views, 'orders' => $orders, 'shipping_price' => $shippingPrice,
            'free_delivery' => $freeDelivery, 'free_delivery_badge' => $freeDeliveryBadge,
            'add_date' => $addDate, 'last_edit' => $lastEdit,
        ];

        $html = HtmlDocument::metaTag('title', $title);
        if (!empty($item['images']) && is_array($item['images'])) {
            foreach ($item['images'] as $imgIdx => $img) {
                if (!empty($img['src'])) $html .= HtmlDocument::metaTag('image_' . $imgIdx, $img['src']);
            }
        }
        $html .= HtmlDocument::metaLines($meta);
        $tabs = [
            1 => '<!-- CONTENT SEPARATOR BELOW 1: short_description -->',
            2 => '<!-- CONTENT SEPARATOR BELOW 2: description -->',
            3 => '<!-- CONTENT SEPARATOR BELOW 3: tab1 -->',
            4 => '<!-- CONTENT SEPARATOR BELOW 4: tab2 -->',
            5 => '<!-- CONTENT SEPARATOR BELOW 5: tab3 -->',
            6 => '<!-- CONTENT SEPARATOR BELOW 6: tab4 -->',
        ];
        $parts = [
            1 => $item['short_description'] ?? $shortDesc,
            2 => $description,
            3 => (string)($item['description_tab_1'] ?? ''),
            4 => (string)($item['description_tab_2'] ?? ''),
            5 => (string)($item['description_tab_3'] ?? ''),
            6 => (string)($item['description_tab_4'] ?? ''),
        ];
        foreach ($tabs as $num => $sep) {
            $html .= $sep . "\n" . $parts[$num] . "\n";
        }

        return [
            'filename' => $filename,
            'subdir' => '',
            'html' => $html,
            'meta' => $meta,
            'preview' => $description,
            'summary' => ['category' => $categoryName],
        ];
    }

    protected function exportPayload(string $html, array $meta, array $ctx): ?array
    {
        $title = (string)($meta['title'] ?? '');
        $metaTitle = (string)($meta['meta_title'] ?? '');
        $metaDesc = (string)($meta['meta_description'] ?? '');
        $metaKeywords = (string)($meta['meta_keywords'] ?? '');
        $slug = (string)($meta['slug'] ?? '');
        $language = (string)($meta['language'] ?? 'ru');
        $categoryName = (string)($meta['category_name'] ?? ('sitecreate_' . $language));
        $catId = (int)($meta['category_id'] ?? 0);
        $shortDesc = (string)($meta['short_description'] ?? '');
        $priority = (int)($meta['priority'] ?? 0);
        $subdomain = (int)($meta['subdomain'] ?? 0);
        $view = (int)($meta['view'] ?? 0);
        $settingsComments = (string)($meta['settings_comments'] ?? '');
        $settingsTags = (int)($meta['settings_tags'] ?? 0);
        $comments = (int)($meta['comments'] ?? 0);
        $settingsRating = (int)($meta['settings_rating'] ?? 0);
        $showTree = (int)($meta['show_tree'] ?? 0);
        $showInlist = (int)($meta['show_inlist'] ?? 0);
        $showPeriod = (int)($meta['show_period'] ?? 0);
        $schema = (int)($meta['schema'] ?? 6);
        $rating = (int)($meta['rating'] ?? 0);
        $tags = bs_decode_tags((string)($meta['tags'] ?? ''));
        $articleId = (int)($meta['id'] ?? 0);
        if ($articleId === 0 && preg_match('/\/(\d+)[-\/]/', $ctx['file'], $m)) $articleId = (int)$m[1];
        $multilangid = (string)($meta['multilangid'] ?? '');

        $dec = function ($v) {
            if (!is_string($v) || $v === '') return null;
            $d = json_decode($v, true);
            return json_last_error() === JSON_ERROR_NONE ? $d : null;
        };
        $producerArr = $dec($meta['producer'] ?? '');
        $imagesArr = $dec($meta['images'] ?? '');
        $attributesArr = $dec($meta['attributes'] ?? '');
        $variationsArr = $dec($meta['variations'] ?? '');
        $dimensionsArr = $dec($meta['dimensions'] ?? '');

        $stockStatus = (int)($meta['stock_status'] ?? 0);
        $productPrice = $meta['price'] ?? '';
        $productNew = $meta['new'] ?? '';
        $productHit = $meta['featured'] ?? '';
        $productSale = $meta['promotion'] ?? '';
        $productPriceOld = $meta['price_old'] ?? '';
        $productAdditional = $meta['additional'] ?? '';
        $productSku = $meta['sku'] ?? '';
        $productCurrency = $meta['currency'] ?? '';
        $access = (int)($meta['access'] ?? 0);
        $stockQuantity = (int)($meta['stock_quantity'] ?? 0);
        $discount = $meta['discount'] ?? '';
        $moq = (int)($meta['moq'] ?? 0);
        $promotionText = $meta['promotion_text'] ?? '';
        $promotionExpires = $meta['promotion_expires'] ?? '';
        $boughtWith = $meta['bought_with'] ?? '';
        $productsSynonyms = $meta['products_synonyms'] ?? '';
        $productType = (int)($meta['type'] ?? 0);
        $variationsExists = (int)($meta['variations_exists'] ?? 0);
        $weight = (float)($meta['weight'] ?? 0);
        $weightUnits = (int)($meta['weight_units'] ?? 0);
        $video = $meta['video'] ?? '';
        $views = (int)($meta['views'] ?? 0);
        $orders = (int)($meta['orders'] ?? 0);
        $shippingPrice = (float)($meta['shipping_price'] ?? 0);
        $freeDelivery = (int)($meta['free_delivery'] ?? 0);
        $freeDeliveryBadge = (int)($meta['free_delivery_badge'] ?? 0);
        $addDate = $meta['add_date'] ?? '';
        $lastEdit = $meta['last_edit'] ?? '';

        $description = HtmlDocument::extractByNumberedSeparators($html, 2);
        $tab1 = HtmlDocument::extractByNumberedSeparators($html, 3);
        $tab2 = HtmlDocument::extractByNumberedSeparators($html, 4);
        $tab3 = HtmlDocument::extractByNumberedSeparators($html, 5);
        $tab4 = HtmlDocument::extractByNumberedSeparators($html, 6);

        $payload = [
            'title' => $title, 'meta_title' => $metaTitle, 'meta_description' => $metaDesc, 'meta_keywords' => $metaKeywords,
            'tags' => $tags, 'description' => $description, 'short_description' => $shortDesc,
            'description_tab_1' => $tab1, 'description_tab_2' => $tab2, 'description_tab_3' => $tab3, 'description_tab_4' => $tab4,
            'name' => $slug, 'slug' => $slug, 'slug_search' => $slug, 'language' => $language,
            'status' => (int)$ctx['status'], 'datestamp' => $ctx['datestamp'], 'schema' => $schema,
            'priority' => $priority, 'view' => $view, 'settings_comments' => $settingsComments,
            'settings_tags' => $settingsTags, 'comments' => $comments, 'settings_rating' => $settingsRating,
            'show_tree' => $showTree, 'show_inlist' => $showInlist, 'show_period' => $showPeriod, 'rating' => $rating,
            'stock_status' => (int)$stockStatus, 'price' => $productPrice,
            'featured' => ((int)$productHit === 1 ? true : false),
            'new' => ((int)$productNew === 1 ? true : false),
            'reducedprice' => ((int)$productSale === 1 ? true : false),
            'promotion' => (int)$productSale,
            'regular_price' => $productPriceOld, 'sku' => $productSku, 'additional' => $productAdditional,
            'currency' => $productCurrency, 'access' => $access, 'stock_quantity' => $stockQuantity,
            'discount' => $discount, 'moq' => $moq, 'promotion_text' => $promotionText,
            'promotion_expires' => $promotionExpires, 'bought_with' => $boughtWith,
            'products_synonyms' => $productsSynonyms, 'producer' => $producerArr, 'images' => $imagesArr,
            'type' => $productType, 'attributes' => $attributesArr, 'variations_exists' => $variationsExists,
            'variations' => $variationsArr, 'weight' => $weight, 'weight_units' => $weightUnits,
            'dimensions' => $dimensionsArr, 'video' => $video, 'views' => $views, 'orders' => $orders,
            'shipping_price' => $shippingPrice, 'free_delivery' => $freeDelivery,
            'free_delivery_badge' => $freeDeliveryBadge, 'add_date' => $addDate, 'last_edit' => $lastEdit,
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
        if ($catId > 0) {
            $payload['shop_cat_page_catid'] = $catId;
            $payload['category_id'] = $catId;
            $payload['categories'] = [['id' => $catId, 'name' => $categoryName]];
        } elseif ($categoryName !== '') {
            $payload['categories'] = [['name' => $categoryName]];
        }
        if ($multilangid !== '') $payload['multilangid'] = $multilangid;
        if ($ctx['text_only']) {
            $keep = ['id', 'slug_search', 'update_exists', 'delete', 'title', 'description', 'short_description', 'description_tab_1', 'description_tab_2', 'description_tab_3', 'description_tab_4', 'name', 'slug', 'language', 'sku'];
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
