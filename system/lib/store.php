<?php
// Boostore.pro AI Manager v2 — local HTML file storage

class LocalStore
{
    public $baseDir;
    private $metaCache = [];

    public function __construct(string $baseDir)
    {
        $this->baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR);
        bs_ensure_dir($this->baseDir);
    }

    public function allHtmlFiles(): array
    {
        $files = [];
        if (!is_dir($this->baseDir)) return $files;
        $rdi = new RecursiveDirectoryIterator($this->baseDir, RecursiveDirectoryIterator::SKIP_DOTS);
        $rii = new RecursiveIteratorIterator($rdi);
        foreach ($rii as $f) {
            if (!$f->isFile()) continue;
            if (strtolower($f->getExtension()) !== 'html') continue;
            $bn = $f->getFilename();
            if ($bn !== '' && $bn[0] === '_') continue;
            $files[] = $f->getPathname();
        }
        sort($files);
        return $files;
    }

    public function relativePath(string $abs): string
    {
        $root = ConfigStore::baseDir() . DIRECTORY_SEPARATOR;
        $norm = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $abs);
        if (strpos($norm, $root) === 0) return substr($norm, strlen($root));
        return basename($abs);
    }

    public function absolutePath(string $rel): string
    {
        $rel = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($rel, '/\\'));
        if (strpos($rel, '..') !== false) return '';
        return ConfigStore::baseDir() . DIRECTORY_SEPARATOR . $rel;
    }

    public function filesFromRelative(array $relPaths): array
    {
        $files = [];
        foreach ($relPaths as $rel) {
            if (!is_scalar($rel)) continue;
            $abs = $this->absolutePath((string)$rel);
            if ($abs !== '' && is_file($abs)) $files[] = $abs;
        }
        return array_values(array_unique($files));
    }

    public function readFile(string $abs): string
    {
        $html = @file_get_contents($abs);
        return $html === false ? '' : $html;
    }

    public function writeFile(string $abs, string $content): bool
    {
        bs_ensure_dir(dirname($abs));
        return file_put_contents($abs, $content, LOCK_EX) !== false;
    }

    public function getMeta(string $abs): array
    {
        if (!isset($this->metaCache[$abs])) {
            $this->metaCache[$abs] = HtmlDocument::extractAllMeta($this->readFile($abs));
        }
        return $this->metaCache[$abs];
    }

    public function forgetMeta(string $abs): void
    {
        unset($this->metaCache[$abs]);
    }

    public function filterFiles(array $files, array $filters = []): array
    {
        $lang = trim((string)($filters['lang'] ?? ''));
        $search = $filters['search'] ?? [];
        if (!is_array($search)) $search = [$search];
        $search = array_values(array_filter(array_map(function ($v) {
            return trim((string)$v);
        }, $search), function ($v) {
            return $v !== '';
        }));
        $idMin = (int)($filters['id_min'] ?? 0);
        $idMax = (int)($filters['id_max'] ?? 0);
        $pageIds = $filters['page_ids'] ?? [];
        $pageIds = is_array($pageIds) ? array_map('intval', $pageIds) : [];

        $out = [];
        foreach ($files as $file) {
            $meta = $this->getMeta($file);
            if ($lang !== '') {
                $fileLang = $meta['language'] ?? ($meta['lang'] ?? ($meta['category_lang'] ?? ''));
                if ($fileLang !== $lang) continue;
            }
            if (!empty($search)) {
                $haystack = [pathinfo($file, PATHINFO_FILENAME)];
                foreach (['slug', 'name', 'title', 'category_name'] as $k) {
                    if (!empty($meta[$k])) $haystack[] = $meta[$k];
                }
                $matched = false;
                foreach ($search as $term) {
                    foreach ($haystack as $hay) {
                        if (mb_stripos((string)$hay, $term) !== false) {
                            $matched = true;
                            break 2;
                        }
                    }
                }
                if (!$matched) continue;
            }
            if ($idMin > 0 || $idMax > 0) {
                $id = (int)($meta['id'] ?? 0);
                if ($id === 0 && preg_match('/\/(\d+)[-\/]/', $file, $m)) $id = (int)$m[1];
                if ($idMin > 0 && $id < $idMin) continue;
                if ($idMax > 0 && $id > $idMax) continue;
            }
            if (!empty($pageIds)) {
                $pid = (int)($meta['page_id'] ?? 0);
                if (!in_array($pid, $pageIds, true)) continue;
            }
            $out[] = $file;
        }
        return array_values($out);
    }

    public function slugDateMap(string $baseDate, int $days): array
    {
        $map = [];
        $baseTs = bs_date_to_timestamp($baseDate);
        if (!$baseTs || $days <= 0) return $map;
        $seen = [];
        $idx = 0;
        foreach ($this->allHtmlFiles() as $file) {
            $meta = $this->getMeta($file);
            $slug = trim((string)($meta['slug'] ?? ''));
            if ($slug === '' || isset($seen[$slug])) continue;
            $seen[$slug] = true;
            $map[$slug] = $baseTs + $idx * $days * 86400;
            $idx++;
        }
        return $map;
    }
}
