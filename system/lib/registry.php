<?php
// Boostore.pro AI Manager v2 — module registry / factory

class ModuleRegistry
{
    public static function all(): array
    {
        return [
            'articles' => [
                'key' => 'articles',
                'class' => 'ArticlesModule',
                'config_file' => '_setting_articles.inc',
                'route' => 'blog.php',
                'icon' => '📝',
                'color' => '#00d4ff',
                'labels' => [
                    'ru' => ['title' => 'Управление статьями блога — Boostore.pro', 'entity' => 'статья', 'plural' => 'статей'],
                    'en' => ['title' => 'Blog Article Management — Boostore.pro', 'entity' => 'article', 'plural' => 'articles'],
                    'ua' => ['title' => 'Управління статтями блогу — Boostore.pro', 'entity' => 'стаття', 'plural' => 'статей'],
                ],
            ],
            'pages' => [
                'key' => 'pages',
                'class' => 'PagesModule',
                'config_file' => '_setting_pages.inc',
                'route' => 'pages.php',
                'icon' => '📄',
                'color' => '#ff9800',
                'labels' => [
                    'ru' => ['title' => 'Управление страницами — Boostore.pro', 'entity' => 'страница', 'plural' => 'страниц'],
                    'en' => ['title' => 'Page Management — Boostore.pro', 'entity' => 'page', 'plural' => 'pages'],
                    'ua' => ['title' => 'Управління сторінками — Boostore.pro', 'entity' => 'сторінка', 'plural' => 'сторінок'],
                ],
            ],
            'blocks' => [
                'key' => 'blocks',
                'class' => 'BlocksModule',
                'config_file' => '_setting_blocks.inc',
                'route' => 'blocks.php',
                'icon' => '🧩',
                'color' => '#9c27b0',
                'labels' => [
                    'ru' => ['title' => 'Управление блоками — Boostore.pro', 'entity' => 'блок', 'plural' => 'блоков'],
                    'en' => ['title' => 'Block Management — Boostore.pro', 'entity' => 'block', 'plural' => 'blocks'],
                    'ua' => ['title' => 'Управління блоками — Boostore.pro', 'entity' => 'блок', 'plural' => 'блоків'],
                ],
            ],
            'products' => [
                'key' => 'products',
                'class' => 'ProductsModule',
                'config_file' => '_setting_products.inc',
                'route' => 'products.php',
                'icon' => '📦',
                'color' => '#4caf50',
                'labels' => [
                    'ru' => ['title' => 'Управление товарами — Boostore.pro', 'entity' => 'товар', 'plural' => 'товаров'],
                    'en' => ['title' => 'Product Management — Boostore.pro', 'entity' => 'product', 'plural' => 'products'],
                    'ua' => ['title' => 'Управління товарами — Boostore.pro', 'entity' => 'товар', 'plural' => 'товарів'],
                ],
            ],
            'shop_categories' => [
                'key' => 'shop_categories',
                'class' => 'CategoriesModule',
                'config_file' => '_setting_shop_categories.inc',
                'route' => 'shop_categories.php',
                'icon' => '📂',
                'color' => '#ff6f00',
                'labels' => [
                    'ru' => ['title' => 'Управление категориями — Boostore.pro', 'entity' => 'категория', 'plural' => 'категорий'],
                    'en' => ['title' => 'Category Management — Boostore.pro', 'entity' => 'category', 'plural' => 'categories'],
                    'ua' => ['title' => 'Управління категоріями — Boostore.pro', 'entity' => 'категорія', 'plural' => 'категорій'],
                ],
            ],
            'shop_producers' => [
                'key' => 'shop_producers',
                'class' => 'ProducersModule',
                'config_file' => '_setting_shop_producers_categories.inc',
                'route' => 'shop_producers_categories.php',
                'icon' => '🏭',
                'color' => '#7c4dff',
                'labels' => [
                    'ru' => ['title' => 'Управление производителями — Boostore.pro', 'entity' => 'производитель', 'plural' => 'производителей'],
                    'en' => ['title' => 'Producer Management — Boostore.pro', 'entity' => 'producer', 'plural' => 'producers'],
                    'ua' => ['title' => 'Управління виробниками — Boostore.pro', 'entity' => 'виробник', 'plural' => 'виробників'],
                ],
            ],
            'shop_collections' => [
                'key' => 'shop_collections',
                'class' => 'CollectionsModule',
                'config_file' => '_setting_shop_collections_categories.inc',
                'route' => 'shop_collections_categories.php',
                'icon' => '📚',
                'color' => '#00bcd4',
                'labels' => [
                    'ru' => ['title' => 'Управление коллекциями — Boostore.pro', 'entity' => 'коллекция', 'plural' => 'коллекций'],
                    'en' => ['title' => 'Collection Management — Boostore.pro', 'entity' => 'collection', 'plural' => 'collections'],
                    'ua' => ['title' => 'Управління колекціями — Boostore.pro', 'entity' => 'колекція', 'plural' => 'колекцій'],
                ],
            ],
            'comments' => [
                'key' => 'comments',
                'class' => 'CommentsModule',
                'config_file' => '_setting_comments.inc',
                'route' => 'comments.php',
                'icon' => '💬',
                'color' => '#ff5722',
                'labels' => [
                    'ru' => ['title' => 'Управление отзывами — Boostore.pro', 'entity' => 'отзыв', 'plural' => 'отзывов'],
                    'en' => ['title' => 'Review Management — Boostore.pro', 'entity' => 'review', 'plural' => 'reviews'],
                    'ua' => ['title' => 'Управління відгуками — Boostore.pro', 'entity' => 'відгук', 'plural' => 'відгуків'],
                ],
            ],
            'blog_categories' => [
                'key' => 'blog_categories',
                'class' => 'BlogCategoriesModule',
                'config_file' => '_setting_blog_categories.inc',
                'route' => 'blog_categories.php',
                'icon' => '📰',
                'color' => '#8bc34a',
                'labels' => [
                    'ru' => ['title' => 'Управление категориями каталога статей — Boostore.pro', 'entity' => 'категория', 'plural' => 'категорий'],
                    'en' => ['title' => 'Blog Category Management — Boostore.pro', 'entity' => 'category', 'plural' => 'categories'],
                    'ua' => ['title' => 'Управління категоріями каталогу статей — Boostore.pro', 'entity' => 'категорія', 'plural' => 'категорій'],
                ],
            ],
            'styles' => [
                'key' => 'styles',
                'class' => 'StylesModule',
                'config_file' => '_setting_styles.inc',
                'route' => 'styles.php',
                'icon' => '🎨',
                'color' => '#e91e63',
                'labels' => [
                    'ru' => ['title' => 'Управление стилями сайта — Boostore.pro', 'entity' => 'стиль', 'plural' => 'стилей'],
                    'en' => ['title' => 'Site Style Management — Boostore.pro', 'entity' => 'style', 'plural' => 'styles'],
                    'ua' => ['title' => 'Управління стилями сайту — Boostore.pro', 'entity' => 'стиль', 'plural' => 'стилів'],
                ],
            ],
        ];
    }

    public static function descriptor(string $key): array
    {
        $all = self::all();
        if (!isset($all[$key])) throw new InvalidArgumentException('Unknown module: ' . $key);
        return $all[$key];
    }
}

class ModuleFactory
{
    public static function make(string $key): BaseModule
    {
        $desc = ModuleRegistry::descriptor($key);
        $class = $desc['class'];
        if (!class_exists($class)) {
            $file = __DIR__ . '/modules/' . strtolower($key) . '.php';
            if (is_file($file)) require_once $file;
        }
        if (!class_exists($class)) throw new RuntimeException('Module class not found: ' . $class);
        return new $class($desc);
    }

    public static function defaults(string $key): array
    {
        $desc = ModuleRegistry::descriptor($key);
        $class = $desc['class'];
        if (!class_exists($class)) {
            $file = __DIR__ . '/modules/' . strtolower($key) . '.php';
            if (is_file($file)) require_once $file;
        }
        if (!class_exists($class)) return ['key' => ''];
        return ConfigStore::defaultsFromDefinitions($class::settingsDefinitions());
    }
}
