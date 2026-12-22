<?php
// Boostore.pro AI Manager v2 — bootstrap

if (!defined('BS2_ROOT')) define('BS2_ROOT', dirname(dirname(__DIR__)));
if (!defined('BS2_SYSTEM')) define('BS2_SYSTEM', dirname(__DIR__));
if (!defined('BS2_VERSION')) define('BS2_VERSION', '2.0');

mb_internal_encoding('UTF-8');
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING);
@ini_set('display_errors', '0');

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/api.php';
require_once __DIR__ . '/meta.php';
require_once __DIR__ . '/store.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/module.php';
require_once __DIR__ . '/registry.php';
require_once __DIR__ . '/modules/taxonomy_base.php';
require_once __DIR__ . '/modules/articles.php';
require_once __DIR__ . '/modules/pages.php';
require_once __DIR__ . '/modules/blocks.php';
require_once __DIR__ . '/modules/products.php';
require_once __DIR__ . '/modules/shop_categories.php';
require_once __DIR__ . '/modules/shop_producers.php';
require_once __DIR__ . '/modules/shop_collections.php';
require_once __DIR__ . '/modules/blog_categories.php';
require_once __DIR__ . '/modules/comments.php';

function bs_i18n_json(?array $moduleLabels = null): string
{
    return json_encode(bs_i18n_data($moduleLabels), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
