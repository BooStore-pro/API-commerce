<?php
// Boostore.pro AI Manager v2 — per-module multi-site configuration store

class ConfigStore
{
    public $file;
    public $moduleKey;
    public $defaults = [];
    public $sites = [];
    public $site = '';
    public $cfg = [];

    public function __construct(string $file, string $moduleKey, array $defaults, bool $resolve = true)
    {
        $this->file = $file;
        $this->moduleKey = $moduleKey;
        $this->defaults = $defaults;
        $this->load();
        if ($resolve) $this->resolveSite();
    }

    public static function baseDir(): string
    {
        return defined('BS2_ROOT') ? BS2_ROOT : dirname(__DIR__);
    }

    public static function readSites(string $file): array
    {
        $SITES = [];
        if (is_file($file)) {
            require $file;
        }
        return (isset($SITES) && is_array($SITES)) ? $SITES : [];
    }

    public static function writeSites(string $file, array $sites, string $comment = ''): void
    {
        ksort($sites);
        $label = $comment !== '' ? $comment : basename($file);
        $content = "<?php\n// Settings for {$label} — Boostore.pro AI Manager v2\n\$SITES = " . var_export($sites, true) . ";\n";
        file_put_contents($file, $content, LOCK_EX);
    }

    public static function defaultsFromDefinitions(array $defs): array
    {
        $defaults = [];
        foreach ($defs as $def) {
            $key = $def['key'] ?? null;
            if ($key === null) continue;
            $defaults[$key] = $def['default'] ?? (($def['type'] ?? 'text') === 'checkbox' ? false : ((($def['type'] ?? '') === 'int') ? 0 : ''));
        }
        return $defaults;
    }

    public function load(): void
    {
        $raw = self::readSites($this->file);
        $this->sites = [];
        foreach ($raw as $domain => $cfg) {
            $cfg = is_array($cfg) ? $cfg : [];
            $this->sites[(string)$domain] = array_merge($this->defaults, $cfg);
        }
    }

    public function resolveSite(): void
    {
        $activeFile = self::baseDir() . DIRECTORY_SEPARATOR . '_active_site.inc';
        if (!empty($_GET['site'])) {
            $site = bs_normalize_domain((string)$_GET['site']);
            if ($site !== '' && !isset($this->sites[$site])) {
                $this->sites[$site] = $this->defaults;
                $this->save();
            }
            if ($site !== '') {
                file_put_contents($activeFile, $site, LOCK_EX);
            }
        }
        if (!empty($_GET['site']) && isset($this->sites[bs_normalize_domain((string)$_GET['site'])])) {
            $this->site = bs_normalize_domain((string)$_GET['site']);
        } elseif (is_file($activeFile)) {
            $active = trim((string)file_get_contents($activeFile));
            if ($active !== '' && isset($this->sites[$active])) $this->site = $active;
        }
        if ($this->site === '') {
            $keys = array_keys($this->sites);
            $this->site = $keys[0] ?? '';
        }
        if ($this->site === '' && empty($this->sites)) {
            $this->sites['site.boostore.pro'] = $this->defaults;
            $this->site = 'site.boostore.pro';
            $this->save();
        }
        $this->cfg = $this->sites[$this->site] ?? $this->defaults;
    }

    public function save(): void
    {
        foreach ($this->sites as $domain => $cfg) {
            $this->sites[$domain] = array_merge($this->defaults, is_array($cfg) ? $cfg : []);
        }
        self::writeSites($this->file, $this->sites, basename($this->file));
    }

    public function get(string $key, $default = null)
    {
        if (array_key_exists($key, $this->cfg)) return $this->cfg[$key];
        if (array_key_exists($key, $this->defaults)) return $this->defaults[$key];
        return $default;
    }

    public function set(string $key, $value): void
    {
        $this->cfg[$key] = $value;
        $this->sites[$this->site] = $this->cfg;
    }

    public function saveFromPost(array $post, array $defs): void
    {
        if (!isset($this->sites[$this->site])) $this->sites[$this->site] = $this->defaults;
        $cfg = $this->sites[$this->site];

        foreach ($defs as $def) {
            $key = $def['key'] ?? null;
            if ($key === null) continue;
            $type = $def['type'] ?? 'text';

            if ($key === 'key') {
                if (array_key_exists('key', $post)) {
                    $cfg['key'] = bs_str($post['key']);
                } elseif (isset($post['site_key']) && is_array($post['site_key'])) {
                    $cfg['key'] = bs_str($post['site_key'][0] ?? '');
                }
                continue;
            }

            switch ($type) {
                case 'checkbox':
                    $cfg[$key] = bs_bool_from_post($post, $key, (bool)($def['default'] ?? false));
                    break;
                case 'int':
                    $val = array_key_exists($key, $post) ? (int)$post[$key] : (int)($def['default'] ?? 0);
                    if (isset($def['min'])) $val = max((int)$def['min'], $val);
                    if (isset($def['max'])) $val = min((int)$def['max'], $val);
                    $cfg[$key] = $val;
                    break;
                case 'category_list':
                    $ids = $post['cat_id'] ?? [];
                    $names = $post['cat_name'] ?? [];
                    if (!is_array($ids)) $ids = [$ids];
                    if (!is_array($names)) $names = [$names];
                    $cats = [];
                    $count = max(count($ids), count($names));
                    for ($i = 0; $i < $count; $i++) {
                        $id = (int)($ids[$i] ?? 0);
                        $name = trim((string)($names[$i] ?? ''));
                        if ($id > 0 || $name !== '') $cats[$id] = $name !== '' ? $name : ('cat_' . $id);
                    }
                    $cfg[$key] = $cats;
                    break;
                case 'page_types':
                    $allowed = array_keys($def['options'] ?? []);
                    $values = isset($post[$key]) && is_array($post[$key]) ? $post[$key] : [];
                    $values = array_values(array_intersect($allowed, array_map('strval', $values)));
                    $cfg[$key] = $values;
                    break;
                case 'select':
                case 'date':
                case 'text':
                default:
                    $cfg[$key] = array_key_exists($key, $post) ? bs_str($post[$key]) : (string)($def['default'] ?? '');
                    break;
            }
        }

        $this->cfg = $cfg;
        $this->sites[$this->site] = $cfg;
        $this->save();
    }

    public static function addDomainToFile(string $file, string $domain, array $defaults): void
    {
        $sites = self::readSites($file);
        if (!isset($sites[$domain])) {
            $sites[$domain] = $defaults;
            self::writeSites($file, $sites, basename($file));
        }
    }

    public static function removeDomainFromFile(string $file, string $domain): void
    {
        $sites = self::readSites($file);
        if (isset($sites[$domain])) {
            unset($sites[$domain]);
            self::writeSites($file, $sites, basename($file));
        }
    }
}
