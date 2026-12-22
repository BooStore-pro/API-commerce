<?php
// Boostore.pro AI Manager v2 — HTML record helpers (meta tags + content markers)

class HtmlDocument
{
    public const CONTENT_MARKERS = [
        '<!-- CONTENT SEPARATOR BELOW 2: description -->',
        '<!-- CONTENT SEPARATOR BELOW -->',
        '<!-- ARTICLE SEPARATOR BELOW -->',
        '<-- РАЗДЕЛИТЕЛЬ СТАТЬЯ НИЖЕ --!>',
        '<!-- PAGE SEPARATOR BELOW -->',
    ];

    public static function extractAllMeta(string $html): array
    {
        $meta = [];
        preg_match_all('/<meta\s+name=["\']([^"\']+)["\']\s+content=["\'](.*?)["\']\s*\/?>/is', $html, $matches, PREG_SET_ORDER);
        if (!empty($matches)) {
            foreach ($matches as $m) {
                $meta[trim($m[1])] = html_entity_decode(trim($m[2]), ENT_QUOTES, 'UTF-8');
            }
            return $meta;
        }
        preg_match_all('/<meta\s+content=["\'](.*?)["\']\s+name=["\']([^"\']+)["\']\s*\/?>/is', $html, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            $meta[trim($m[2])] = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        }
        return $meta;
    }

    public static function metaTag(string $name, $value): string
    {
        return '<meta name="' . e($name) . '" content="' . e((string)$value) . '">' . "\n";
    }

    public static function metaLines(array $metaList): string
    {
        $out = '';
        foreach ($metaList as $name => $value) {
            $out .= self::metaTag((string)$name, $value);
        }
        return $out;
    }

    public static function hasMeta(string $html, string $name): bool
    {
        return (bool)preg_match('/<meta\b[^>]*\bname=["\']' . preg_quote($name, '/') . '["\'][^>]*>/is', $html);
    }

    public static function replaceMeta(string $html, string $name, $value): string
    {
        $pattern = '/<meta\b(?=[^>]*\bname=["\']' . preg_quote($name, '/') . '["\'])[^>]*>/is';
        return (string)preg_replace_callback($pattern, function () use ($name, $value) {
            return '<meta name="' . $name . '" content="' . htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') . '">';
        }, $html, 1);
    }

    public static function extractContentAfterMarkers(string $html, array $markers = []): string
    {
        if (empty($markers)) $markers = self::CONTENT_MARKERS;
        foreach ($markers as $marker) {
            $pos = mb_strpos($html, $marker);
            if ($pos !== false) {
                return trim(mb_substr($html, $pos + mb_strlen($marker)));
            }
        }
        $content = preg_replace('/<\/?body[^>]*>/i', '', $html);
        $content = preg_replace('/<\/?html[^>]*>/i', '', (string)$content);
        return trim((string)$content);
    }

    public static function extractSection(string $html, string $startMarker, ?string $endMarker = null): string
    {
        $pos = mb_strpos($html, $startMarker);
        if ($pos === false) return '';
        $content = mb_substr($html, $pos + mb_strlen($startMarker));
        if ($endMarker !== null) {
            $endPos = mb_strpos($content, $endMarker);
            if ($endPos !== false) $content = mb_substr($content, 0, $endPos);
        }
        return trim($content);
    }

    public static function splitAtMarker(string $html, string $marker): array
    {
        $pos = mb_strpos($html, $marker);
        if ($pos === false) return [null, $html];
        return [
            trim(mb_substr($html, 0, $pos)),
            trim(mb_substr($html, $pos + mb_strlen($marker))),
        ];
    }

    public static function extractByNumberedSeparators(string $html, int $num): string
    {
        $seps = [
            1 => '<!-- CONTENT SEPARATOR BELOW 1: short_description -->',
            2 => '<!-- CONTENT SEPARATOR BELOW 2: description -->',
            3 => '<!-- CONTENT SEPARATOR BELOW 3: tab1 -->',
            4 => '<!-- CONTENT SEPARATOR BELOW 4: tab2 -->',
            5 => '<!-- CONTENT SEPARATOR BELOW 5: tab3 -->',
            6 => '<!-- CONTENT SEPARATOR BELOW 6: tab4 -->',
        ];
        $sep = $seps[$num] ?? $seps[2];
        $pos = mb_strpos($html, $sep);
        if ($pos === false) return '';
        $content = mb_substr($html, $pos + mb_strlen($sep));
        for ($i = $num + 1; $i <= 6; $i++) {
            $next = $seps[$i] ?? '';
            $nextPos = mb_strpos($content, $next);
            if ($nextPos !== false) {
                $content = mb_substr($content, 0, $nextPos);
                break;
            }
        }
        return trim($content);
    }

    public static function timestampToDate($value): string
    {
        if ($value === null || $value === '') return '';
        if (is_numeric($value)) return date('Y-m-d H:i:s', (int)$value);
        return (string)$value;
    }
}
