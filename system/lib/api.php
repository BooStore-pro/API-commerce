<?php
// Boostore.pro AI Manager v2 — Commerce API HTTP client

class ApiClient
{
    public $site;
    public $key;
    public $baseUrl;

    public function __construct(string $site, string $key)
    {
        $this->site = $site;
        $this->key = $key;
        $this->baseUrl = 'https://' . $site . '/api/commerce/';
    }

    public function get(string $path, array $query = []): array
    {
        $url = $this->baseUrl . ltrim($path, '/');
        if (!empty($query)) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($query);
        }
        return $this->request('GET', $url);
    }

    public function batch(string $path, string $envelopeKey, array $payloads, string $method = 'POST', array $query = []): array
    {
        $url = $this->baseUrl . ltrim($path, '/');
        if (!empty($query)) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($query);
        }
        $json = json_encode([$envelopeKey => array_values($payloads)], JSON_UNESCAPED_UNICODE);
        return $this->request($method, $url, $json);
    }

    public function request(string $method, string $url, ?string $body = null, int $timeout = 300): array
    {
        $result = [
            'ok' => false,
            'http' => 0,
            'data' => null,
            'raw' => '',
            'error' => '',
            'curl' => '',
            'url' => $url,
            'method' => $method,
        ];

        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->key, 'Content-Type: application/json'],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_ENCODING => '',
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_CUSTOMREQUEST => $method,
        ];
        if ($body !== null) $opts[CURLOPT_POSTFIELDS] = $body;
        if ($method === 'GET') unset($opts[CURLOPT_CUSTOMREQUEST]);
        curl_setopt_array($ch, $opts);

        $response = curl_exec($ch);
        $result['http'] = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $result['curl'] = (string)curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            $result['error'] = 'cURL: ' . $result['curl'];
            return $result;
        }

        $result['raw'] = (string)$response;
        $decoded = json_decode($result['raw'], true);
        $result['data'] = $decoded;

        if ($result['http'] < 200 || $result['http'] >= 300) {
            $msg = '';
            if (is_array($decoded)) {
                $msg = $decoded['error'] ?? ($decoded['message'] ?? '');
                if (is_array($msg)) $msg = json_encode($msg, JSON_UNESCAPED_UNICODE);
            }
            $result['error'] = $msg !== '' ? (string)$msg : ('HTTP ' . $result['http']);
            return $result;
        }
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            $result['error'] = 'JSON parse error';
            return $result;
        }
        if (isset($decoded['error']) && $decoded['error'] !== '' && $decoded['error'] !== null) {
            $err = is_array($decoded['error']) ? json_encode($decoded['error'], JSON_UNESCAPED_UNICODE) : (string)$decoded['error'];
            $result['error'] = $err;
            return $result;
        }

        $result['ok'] = true;
        return $result;
    }

    public function rawRequest(string $method, string $path, ?string $body = null, string $contentType = 'application/json', int $timeout = 300): array
    {
        $url = $this->baseUrl . ltrim($path, '/');
        $result = ['ok' => false, 'http' => 0, 'raw' => '', 'error' => '', 'url' => $url];
        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->key, 'Content-Type: ' . $contentType, 'Accept: */*'],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_ENCODING => '',
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ];
        if ($method !== 'GET') $opts[CURLOPT_CUSTOMREQUEST] = $method;
        if ($body !== null) $opts[CURLOPT_POSTFIELDS] = $body;
        curl_setopt_array($ch, $opts);
        $response = curl_exec($ch);
        $result['http'] = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($response === false) {
            $result['error'] = 'cURL error';
            return $result;
        }
        $result['raw'] = (string)$response;
        if ($result['http'] < 200 || $result['http'] >= 300) {
            $msg = '';
            $decoded = json_decode($result['raw'], true);
            if (is_array($decoded)) {
                $msg = $decoded['error'] ?? ($decoded['message'] ?? '');
                if (is_array($msg)) $msg = json_encode($msg, JSON_UNESCAPED_UNICODE);
            }
            $result['error'] = $msg !== '' ? (string)$msg : ('HTTP ' . $result['http']);
            return $result;
        }
        $result['ok'] = true;
        return $result;
    }

    public static function isListArray($value): bool
    {
        if (!is_array($value)) return false;
        if (function_exists('array_is_list')) return array_is_list($value);
        return array_keys($value) === range(0, count($value) - 1);
    }

    public static function extractResults($data, string $listKey = '', array $itemKeys = []): array
    {
        if (!is_array($data)) return [];
        if (isset($data['results']) && is_array($data['results'])) {
            return array_values($data['results']);
        }
        $candidates = array_merge($listKey !== '' ? [$listKey] : [], $itemKeys);
        foreach ($candidates as $key) {
            if (!array_key_exists($key, $data) || !is_array($data[$key])) continue;
            $val = $data[$key];
            if (self::isListArray($val)) return $val;
            if (isset($val['id']) || isset($val['slug_search']) || isset($val['slug']) || isset($val['errors']) || isset($val['errors_global']) || isset($val['added'])) {
                return [$val];
            }
            return array_values($val);
        }
        return [];
    }
}
