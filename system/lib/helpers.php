<?php
// Boostore.pro AI Manager v2 — core helper functions

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function bs_get(string $key, $default = null)
{
    return $_GET[$key] ?? $default;
}

function bs_post(string $key, $default = null)
{
    return $_POST[$key] ?? $default;
}

function bs_str($value): string
{
    return is_scalar($value) ? trim((string)$value) : '';
}

function bs_int($value, int $default = 0): int
{
    return is_numeric($value) ? (int)$value : $default;
}

function bs_bool_from_post(array $post, string $key, bool $default = false): bool
{
    if (!array_key_exists($key, $post)) return false;
    $v = $post[$key];
    if (is_array($v)) return !empty($v);
    return $v === true || $v === '1' || $v === 1 || $v === 'on' || $v === 'true';
}

function bs_array_strings($value): array
{
    if (!is_array($value)) $value = [$value];
    $out = [];
    foreach ($value as $v) {
        if (is_scalar($v)) {
            $v = trim((string)$v);
            if ($v !== '') $out[] = $v;
        }
    }
    return array_values($out);
}

function bs_array_ints($value): array
{
    if (!is_array($value)) $value = preg_split('/[,\s]+/', (string)$value);
    $out = [];
    foreach ($value as $v) {
        $v = (int)$v;
        if ($v > 0) $out[] = $v;
    }
    return array_values(array_unique($out));
}

function bs_ensure_dir(string $dir): void
{
    if (!is_dir($dir)) @mkdir($dir, 0777, true);
}

function bs_normalize_domain(string $value): string
{
    $value = trim($value);
    if ($value === '') return '';
    $parsed = parse_url($value);
    if (!empty($parsed['host'])) {
        $value = $parsed['host'];
    } else {
        $value = preg_replace('#^https?://#i', '', $value);
        $value = preg_replace('#/.*$#', '', $value);
    }
    $value = preg_replace('#^www\.#i', '', (string)$value);
    return strtolower(trim((string)$value));
}

function bs_date_to_timestamp($date)
{
    if ($date === null || $date === '') return null;
    if (is_int($date)) return $date;
    $date = trim((string)$date);
    if ($date === '') return null;
    if (ctype_digit($date)) return (int)$date;
    try {
        return (new DateTimeImmutable($date))->getTimestamp();
    } catch (Exception $e) {
        return null;
    }
}

function bs_decode_tags(string $value): string
{
    $guard = 0;
    while (($decoded = html_entity_decode($value, ENT_QUOTES, 'UTF-8')) !== $value && $guard++ < 10) {
        $value = $decoded;
    }
    return $value;
}

function bs_safe_filename_part(string $value): string
{
    $value = preg_replace('/[^a-zA-Z0-9_-]/', '', $value);
    return trim((string)$value, '-_');
}

function bs_strip_lang_suffix(string $value): string
{
    return (string)preg_replace('/-(ua|pl|en|ru|uz)$/i', '', $value);
}

function bs_log_debug(array $data): void
{
    if (empty($_GET['debug'])) return;
    echo '<div class="bs-debug"><strong>DEBUG</strong><pre>' . e(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) . '</pre></div>';
}

function bs_redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function bs_query_url(array $params): string
{
    return http_build_query($params);
}

function bs_lang_options(): array
{
    return [
        '' => 'all_languages',
        'ru' => 'lang_ru',
        'ua' => 'lang_ua',
        'en' => 'lang_en',
        'pl' => 'lang_pl',
        'de' => 'lang_de',
        'fr' => 'lang_fr',
        'es' => 'lang_es',
        'it' => 'lang_it',
        'kk' => 'lang_kk',
        'be' => 'lang_be',
        'uz' => 'lang_uz',
    ];
}

function bs_reference_langs(): array
{
    return [ 'be', 'de', 'en', 'es', 'fr', 'it', 'kk', 'pl', 'ru', 'ua','uz' ];
}

function bs_hidden_inputs(array $data, string $prefix = '', array $skip = []): string
{
    $html = '';
    foreach ($data as $key => $value) {
        if ($prefix === '' && in_array((string)$key, $skip, true)) continue;
        $name = $prefix === '' ? (string)$key : $prefix . '[' . $key . ']';
        if (is_array($value)) {
            $html .= bs_hidden_inputs($value, $name, []);
        } else {
            $html .= '<input type="hidden" name="' . e($name) . '" value="' . e((string)$value) . '">';
        }
    }
    return $html;
}

function bs_i18n_attr(string $key, string $fallback = ''): string
{
    return 'data-i18n="' . e($key) . '">' . e($fallback !== '' ? $fallback : $key) . '<';
}
