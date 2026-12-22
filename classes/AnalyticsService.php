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
            && ($this->isOAuthConnected() || $this->hasServiceAccount());
    }

    private function hasServiceAccount(): bool
    {
        return !empty($this->cfg['service_account_json'])
            && file_exists($this->cfg['service_account_json']);
    }

    // ── OAuth (sign in with a Google account that can read the property) ──

    private function oauthClientFile(): string
    {
        return $this->cfg['oauth_client_json'] ?? (__DIR__ . '/../storage/google-oauth-client.json');
    }

    private function oauthTokenFile(): string
    {
        return $this->cfg['oauth_token_file'] ?? (__DIR__ . '/../storage/google-oauth-token.json');
    }

    /** OAuth client (client_id / client_secret) from the JSON downloaded from Google Cloud. */
    private function oauthClient(): ?array
    {
        $file = $this->oauthClientFile();
        if (!file_exists($file)) return null;
        $json = json_decode((string) file_get_contents($file), true);
        $c    = $json['web'] ?? $json['installed'] ?? null;
        return (!empty($c['client_id']) && !empty($c['client_secret'])) ? $c : null;
    }

    public function hasOAuthClient(): bool
    {
        return $this->oauthClient() !== null;
    }

    public function isOAuthConnected(): bool
    {
        return $this->getOAuthToken() !== null;
    }

    private function getOAuthToken(): ?array
    {
        $file = $this->oauthTokenFile();
        if (!file_exists($file)) return null;
        $t = json_decode((string) file_get_contents($file), true);
        return !empty($t['refresh_token']) ? $t : null;
    }

    public function getConnectedEmail(): string
    {
        return $this->getOAuthToken()['email'] ?? '';
    }

    public function getAuthUrl(string $redirectUri, string $state): ?string
    {
        $c = $this->oauthClient();
        if (!$c) return null;
        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id'     => $c['client_id'],
            'redirect_uri'  => $redirectUri,
            'response_type' => 'code',
            'scope'         => 'openid email https://www.googleapis.com/auth/analytics.readonly',
            'access_type'   => 'offline',
            'prompt'        => 'consent',   // always return a refresh token
            'state'         => $state,
        ]);
    }

    /** Exchange the authorization code for tokens and store the refresh token. Returns an error message or null. */
    public function completeOAuth(string $code, string $redirectUri): ?string
    {
        $c = $this->oauthClient();
        if (!$c) return 'OAuth client file not found.';

        $data = $this->postToken([
            'code'          => $code,
            'client_id'     => $c['client_id'],
            'client_secret' => $c['client_secret'],
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code',
        ]);
        if (empty($data['refresh_token'])) {
            return 'Google did not return a refresh token: ' . ($data['error_description'] ?? $data['error'] ?? 'unknown error');
        }
        // Google lets the user untick individual permissions on the consent screen.
        if (!str_contains((string) ($data['scope'] ?? ''), 'analytics.readonly')) {
            return 'Google Analytics access was not granted. Click "Connect Google Analytics" again and tick '
                 . '"See and download your Google Analytics data" on the Google permission screen.';
        }

        $email = '';
        if (!empty($data['id_token'])) {
            $parts   = explode('.', $data['id_token']);
            $payload = json_decode((string) base64_decode(strtr($parts[1] ?? '', '-_', '+/')), true);
            $email   = $payload['email'] ?? '';
        }

        $saved = @file_put_contents($this->oauthTokenFile(), json_encode([
            'refresh_token' => $data['refresh_token'],
            'email'         => $email,
            'connected_at'  => date('c'),
        ], JSON_PRETTY_PRINT));
        if ($saved === false) return 'Could not write the token file in storage/.';

        $this->clearCache();
        return null;
    }

    public function disconnectOAuth(): void
    {
        @unlink($this->oauthTokenFile());
        $this->clearCache();
    }

    private function clearCache(): void
    {
        foreach (glob($this->cacheDir . '/ga4_*.json') ?: [] as $f) {
            @unlink($f);
        }
    }

    private function postToken(array $fields): array
    {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($fields),
            CURLOPT_TIMEOUT        => 10,
        ]);
        $resp = curl_exec($ch);
        return json_decode((string) $resp, true) ?? [];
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

        if (empty($data['error'])) $this->setCache($cacheKey, $data);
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

        if (empty($data['error'])) $this->setCache($cacheKey, $data);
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

        if (empty($data['error'])) $this->setCache($cacheKey, $data);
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

        if (empty($data['error'])) $this->setCache($cacheKey, $data);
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
            CURLOPT_HTTPHEADER     => array_merge([
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ], empty($this->cfg['quota_project']) ? [] : ['x-goog-user-project: ' . $this->cfg['quota_project']]),
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError= curl_error($ch);

        if ($curlError || $httpCode !== 200) {
            error_log('GA4 API error: ' . ($curlError ?: $response));
            $apiMsg = json_decode((string)$response, true)['error']['message'] ?? $curlError;
            return ['rows' => [], 'error' => 'GA4 API request failed (' . $httpCode . ')' . ($apiMsg ? ': ' . $apiMsg : '')];
        }

        $decoded = json_decode($response, true);
        return $decoded ?? ['rows' => [], 'error' => 'Invalid JSON from GA4'];
    }

    // ── OAuth2 service account token ─────────────────────────

    private function getAccessToken(): ?string
    {
        // Prefer the signed-in Google account when one is connected.
        $oauth = $this->getOAuthToken();
        if ($oauth !== null) {
            $cached = $this->getCache('ga4_oauth_access_token', 50 * 60);
            if ($cached !== null) return $cached['token'] ?? null;

            $c = $this->oauthClient();
            if (!$c) return null;
            $data = $this->postToken([
                'refresh_token' => $oauth['refresh_token'],
                'client_id'     => $c['client_id'],
                'client_secret' => $c['client_secret'],
                'grant_type'    => 'refresh_token',
            ]);
            if (empty($data['access_token'])) {
                error_log('GA4 OAuth refresh failed: ' . json_encode($data));
                return null;
            }
            $this->setCache('ga4_oauth_access_token', ['token' => $data['access_token']]);
            return $data['access_token'];
        }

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
