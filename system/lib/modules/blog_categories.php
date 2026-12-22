<?php
// Boostore.pro AI Manager v2 ? blog catalog categories module

class BlogCategoriesModule extends TaxonomyModule
{
    public static function settingsDefinitions(): array
    {
        return self::taxonomySettingsDefinitions(self::taxonomyFlagDefs());
    }

    public function prefix(): string { return 'category'; }
    public function collectionKey(): string { return 'categories'; }
    public function apiPath(): string { return 'blog/categories'; }
    public function dataSubdir(): string { return 'blog_categories'; }

    protected function extraImportMeta(array $item): array
    {
        return [
            'category_allow_submit_page' => (int)($item['category_allow_submit_page'] ?? 0),
            'category_inside_text_style' => (int)($item['category_inside_text_style'] ?? 0),
            'category_onpage' => (int)($item['category_onpage'] ?? 0),
            'category_seemore_blog' => (int)($item['category_seemore_blog'] ?? 0),
            'category_order_by' => (int)($item['category_order_by'] ?? 0),
            'category_sort_by' => (int)($item['category_sort_by'] ?? 0),
        ];
    }

    protected function extraExportPayload(array $meta): array
    {
        return [
            'category_allow_submit_page' => (int)($meta['category_allow_submit_page'] ?? 0),
            'category_inside_text_style' => (int)($meta['category_inside_text_style'] ?? 0),
            'category_onpage' => (int)($meta['category_onpage'] ?? 0),
            'category_seemore_blog' => (int)($meta['category_seemore_blog'] ?? 0),
            'category_order_by' => (int)($meta['category_order_by'] ?? 0),
            'category_sort_by' => (int)($meta['category_sort_by'] ?? 0),
        ];
    }
}
