<?php
declare(strict_types=1);

class AnalyticsService
{
    private array $cfg;
    private string $cacheDir;

    public function __construct()
    {
        $cfgFile = __DIR__ . '/../config/analytics.php';
        if (!file_exists($cfgFile)) {
            throw new \RuntimeException('config/analytics.php not found.');
        }
        $this->cfg      = require $cfgFile;
        $this->cacheDir = __DIR__ . '/../storage/cache';
    }

    public function isConfigured(): bool
    {
        return !empty($this->cfg['measurement_id'])
            && $this->cfg['measurement_id'] !== 'G-XXXXXXXXXX'
            && !empty($this->cfg['property_id'])
            && !empty($this->cfg['service_account_json'])
            && file_exists($this->cfg['service_account_json']);
    }

    public function getMeasurementId(): string
    {
        return $this->cfg['measurement_id'] ?? '';
    }

    // ── Fetch sessions & pageviews for last N days ────────────

    public function getSessionData(int $days = 30): array
    {
        $cacheKey = "ga4_sessions_{$days}d";
        $cached   = $this->getCache($cacheKey);
        if ($cached !== null) return $cached;

        $data = $this->runReport([
            'dimensions' => [['name' => 'date']],
            'metrics'    => [
                ['name' => 'sessions'],
                ['name' => 'screenPageViews'],
                ['name' => 'totalUsers'],
            ],
            'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
            'orderBys'   => [['dimension' => ['dimensionName' => 'date'], 'desc' => false]],
        ]);

        $this->setCache($cacheKey, $data);
        return $data;
    }

    // ── Top pages ─────────────────────────────────────────────

    public function getTopPages(int $days = 30, int $limit = 10): array
    {
        $cacheKey = "ga4_toppages_{$days}d_{$limit}";
        $cached   = $this->getCache($cacheKey);
        if ($cached !== null) return $cached;

        $data = $this->runReport([
            'dimensions' => [['name' => 'pagePath']],
            'metrics'    => [
                ['name' => 'screenPageViews'],
                ['name' => 'sessions'],
            ],
            'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
            'orderBys'   => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
            'limit'      => $limit,
        ]);

        $this->setCache($cacheKey, $data);
        return $data;
    }

    // ── Traffic sources ───────────────────────────────────────

    public function getTrafficSources(int $days = 30): array
    {
        $cacheKey = "ga4_sources_{$days}d";
        $cached   = $this->getCache($cacheKey);
        if ($cached !== null) return $cached;

        $data = $this->runReport([
            'dimensions' => [['name' => 'sessionDefaultChannelGrouping']],
            'metrics'    => [['name' => 'sessions']],
            'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
            'orderBys'   => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
            'limit'      => 10,
        ]);

        $this->setCache($cacheKey, $data);
        return $data;
    }

    // ── Summary stats ─────────────────────────────────────────

    public function getSummary(int $days = 30): array
    {
        $cacheKey = "ga4_summary_{$days}d";
        $cached   = $this->getCache($cacheKey);
        if ($cached !== null) return $cached;

        $data = $this->runReport([
            'dimensions' => [],
            'metrics'    => [
                ['name' => 'sessions'],
                ['name' => 'totalUsers'],
                ['name' => 'newUsers'],
                ['name' => 'screenPageViews'],
                ['name' => 'bounceRate'],
                ['name' => 'averageSessionDuration'],
            ],
            'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
        ]);

        $this->setCache($cacheKey, $data);
        return $data;
    }

    // ── Core report runner (REST API, no SDK required) ────────

    private function runReport(array $params): array
    {
        if (!$this->isConfigured()) {
            return ['rows' => [], 'error' => 'GA4 not configured'];
        }

        $propertyId = $this->cfg['property_id'];
        $token      = $this->getAccessToken();
        if (!$token) {
            return ['rows' => [], 'error' => 'Could not obtain access token'];
        }

        $url     = "https://analyticsdata.googleapis.com/v1beta/properties/{$propertyId}:runReport";
        $payload = json_encode($params);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError= curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200) {
            error_log('GA4 API error: ' . ($curlError ?: $response));
            return ['rows' => [], 'error' => 'GA4 API request failed (' . $httpCode . ')'];
        }

        $decoded = json_decode($response, true);
        return $decoded ?? ['rows' => [], 'error' => 'Invalid JSON from GA4'];
    }

    // ── OAuth2 service account token ─────────────────────────

    private function getAccessToken(): ?string
    {
        $cacheKey = 'ga4_access_token';
        $cached   = $this->getCache($cacheKey, 50 * 60); // 50 min TTL
        if ($cached !== null) return $cached['token'] ?? null;

        $saJson = $this->cfg['service_account_json'];
        if (!file_exists($saJson)) return null;

        $sa   = json_decode(file_get_contents($saJson), true);
        $now  = time();
        $exp  = $now + 3600;

        $header  = $this->base64urlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $payload = $this->base64urlEncode(json_encode([
            'iss'   => $sa['client_email'],
            'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
            'aud'   => 'https://oauth2.googleapis.com/token',
            'exp'   => $exp,
            'iat'   => $now,
        ]));

        $signingInput = $header . '.' . $payload;
        $key = openssl_pkey_get_private($sa['private_key']);
        if (!$key) return null;

        openssl_sign($signingInput, $signature, $key, 'SHA256');
        $jwt = $signingInput . '.' . $this->base64urlEncode($signature);

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ]),
            CURLOPT_TIMEOUT        => 10,
        ]);
        $resp = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($resp, true);
        if (!isset($data['access_token'])) return null;

        $this->setCache($cacheKey, ['token' => $data['access_token']], 50 * 60);
        return $data['access_token'];
    }

    private function base64urlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // ── File cache ────────────────────────────────────────────

    private function getCache(string $key, ?int $ttl = null): mixed
    {
        $file = $this->cacheDir . '/' . preg_replace('/[^a-z0-9_]/', '_', $key) . '.json';
        if (!file_exists($file)) return null;

        $ttl = $ttl ?? ($this->cfg['cache_ttl'] ?? 3600);
        if ((time() - filemtime($file)) > $ttl) {
            @unlink($file);
            return null;
        }

        $data = json_decode(file_get_contents($file), true);
        return $data ?? null;
    }

    private function setCache(string $key, mixed $data, ?int $ttl = null): void
    {
        $file = $this->cacheDir . '/' . preg_replace('/[^a-z0-9_]/', '_', $key) . '.json';
        @file_put_contents($file, json_encode($data));
    }
}
