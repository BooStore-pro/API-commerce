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
                    'pl' => ['title' => 'Zarządzanie artykułami na blogu — Boostore.pro', 'entity' => 'artykuł', 'plural' => 'artykuły'],
                    'de' => ['title' => 'Blog-Artikelverwaltung – Boostore.pro', 'entity' => 'Artikel', 'plural' => 'Artikel'],
                    'fr' => ['title' => 'Gestion des articles de blog — Boostore.pro', 'entity' => 'article', 'plural' => 'articles'],
                    'es' => ['title' => 'Gestión de artículos de blog - Boostore.pro', 'entity' => 'artículo', 'plural' => 'artículos'],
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
                    'pl' => ['title' => 'Zarządzanie stroną — Boostore.pro', 'entity' => 'strona', 'plural' => 'strony'],
                    'de' => ['title' => 'Seitenverwaltung – Boostore.pro', 'entity' => 'Seite', 'plural' => 'Seiten'],
                    'fr' => ['title' => 'Gestion des pages — Boostore.pro', 'entity' => 'page', 'plural' => 'pages'],
                    'es' => ['title' => 'Gestión de páginas — Boostore.pro', 'entity' => 'página', 'plural' => 'paginas'],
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
                    'pl' => ['title' => 'Zarządzanie blokami — Boostore.pro', 'entity' => 'blok', 'plural' => 'bloki'],
                    'de' => ['title' => 'Blockverwaltung – Boostore.pro', 'entity' => 'Block', 'plural' => 'Blöcke'],
                    'fr' => ['title' => 'Gestion des blocs — Boostore.pro', 'entity' => 'bloc', 'plural' => 'blocs'],
                    'es' => ['title' => 'Gestión de bloques — Boostore.pro', 'entity' => 'bloquear', 'plural' => 'bloques'],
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
                    'pl' => ['title' => 'Zarządzanie produktem — Boostore.pro', 'entity' => 'produkt', 'plural' => 'produkty'],
                    'de' => ['title' => 'Produktmanagement – ​​Boostore.pro', 'entity' => 'Produkt', 'plural' => 'Produkte'],
                    'fr' => ['title' => 'Gestion de produits — Boostore.pro', 'entity' => 'produit', 'plural' => 'produits'],
                    'es' => ['title' => 'Gestión de productos — Boostore.pro', 'entity' => 'producto', 'plural' => 'productos'],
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
                    'pl' => ['title' => 'Zarządzanie kategorią — Boostore.pro', 'entity' => 'kategoria', 'plural' => 'kategorie'],
                    'de' => ['title' => 'Kategoriemanagement – ​​Boostore.pro', 'entity' => 'Kategorie', 'plural' => 'Kategorien'],
                    'fr' => ['title' => 'Gestion des catégories — Boostore.pro', 'entity' => 'catégorie', 'plural' => 'catégories'],
                    'es' => ['title' => 'Gestión de categorías - Boostore.pro', 'entity' => 'categoría', 'plural' => 'categorias'],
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
                    'pl' => ['title' => 'Zarządzanie producentami — Boostore.pro', 'entity' => 'producent', 'plural' => 'producenci'],
                    'de' => ['title' => 'Produzentenmanagement – ​​Boostore.pro', 'entity' => 'Produzent', 'plural' => 'Produzenten'],
                    'fr' => ['title' => 'Gestion des producteurs — Boostore.pro', 'entity' => 'producteur', 'plural' => 'producteurs'],
                    'es' => ['title' => 'Gestión de productores — Boostore.pro', 'entity' => 'productor', 'plural' => 'productores'],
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
                    'pl' => ['title' => 'Zarządzanie zbiorami — Boostore.pro', 'entity' => 'kolekcja', 'plural' => 'zbiory'],
                    'de' => ['title' => 'Sammlungsmanagement – ​​Boostore.pro', 'entity' => 'Sammlung', 'plural' => 'Sammlungen'],
                    'fr' => ['title' => 'Gestion des collections — Boostore.pro', 'entity' => 'collection', 'plural' => 'collections'],
                    'es' => ['title' => 'Gestión de Cobranzas — Boostore.pro', 'entity' => 'recopilación', 'plural' => 'colecciones'],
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
                    'pl' => ['title' => 'Zarządzanie recenzjami — Boostore.pro', 'entity' => 'recenzja', 'plural' => 'recenzje'],
                    'de' => ['title' => 'Bewertungsmanagement – ​​Boostore.pro', 'entity' => 'Rezension', 'plural' => 'Bewertungen'],
                    'fr' => ['title' => 'Gestion des avis — Boostore.pro', 'entity' => 'revoir', 'plural' => 'avis'],
                    'es' => ['title' => 'Gestión de reseñas — Boostore.pro', 'entity' => 'revisar', 'plural' => 'opiniones'],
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
                    'pl' => ['title' => 'Zarządzanie kategorią bloga — Boostore.pro', 'entity' => 'kategoria', 'plural' => 'kategorie'],
                    'de' => ['title' => 'Blog-Kategoriemanagement – ​​Boostore.pro', 'entity' => 'Kategorie', 'plural' => 'Kategorien'],
                    'fr' => ['title' => 'Gestion des catégories de blog — Boostore.pro', 'entity' => 'catégorie', 'plural' => 'catégories'],
                    'es' => ['title' => 'Gestión de categorías de blogs - Boostore.pro', 'entity' => 'categoría', 'plural' => 'categorias'],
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
                    'pl' => ['title' => 'Zarządzanie stylem witryny — Boostore.pro', 'entity' => 'styl', 'plural' => 'style'],
                    'de' => ['title' => 'Site-Style-Management – ​​Boostore.pro', 'entity' => 'Stil', 'plural' => 'Stile'],
                    'fr' => ['title' => 'Gestion du style de site — Boostore.pro', 'entity' => 'style', 'plural' => 'modèles'],
                    'es' => ['title' => 'Gestión de estilo del sitio — Boostore.pro', 'entity' => 'estilo', 'plural' => 'estilos'],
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
