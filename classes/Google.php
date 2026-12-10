<?php
class Google
{
    private static function config(): array
    {
        $file = __DIR__ . '/../config/secrets.php';
        $all = is_file($file) ? require $file : [];
        return $all['google'] ?? [];
    }

    // False until real values are in config/secrets.php (the Google buttons hide themselves).
    public static function configured(): bool
    {
        $c = self::config();
        return !empty($c['client_id']) && !empty($c['client_secret']) && !str_starts_with($c['client_id'], 'PASTE');
    }

    // The Google page that asks "which account?".
    public static function authUrl(string $state): string
    {
        $c = self::config();
        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id'     => $c['client_id'],
            'redirect_uri'  => $c['redirect_uri'],
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);
    }

    private static function call(string $url, array $options): ?array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, $options + [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5]);
        $body = curl_exec($ch);
        if ($body === false) { error_log('Google call failed: ' . curl_error($ch)); curl_close($ch); return null; }
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $json = json_decode($body, true);
        if ($http !== 200 || !is_array($json)) { error_log("Google call HTTP $http: " . substr($body, 0, 300)); return null; }
        return $json;
    }

    // Swap the one-time code for the person's verified profile. Returns null on any problem.
    public static function userFromCode(string $code): ?array
    {
        $c = self::config();
        $tok = self::call('https://oauth2.googleapis.com/token', [
            CURLOPT_POST       => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'code' => $code, 'client_id' => $c['client_id'], 'client_secret' => $c['client_secret'],
                'redirect_uri' => $c['redirect_uri'], 'grant_type' => 'authorization_code',
            ]),
        ]);
        if (!$tok || empty($tok['access_token'])) return null;

        $u = self::call('https://openidconnect.googleapis.com/v1/userinfo', [
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $tok['access_token']],
        ]);
        $verified = filter_var($u['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (!$u || empty($u['sub']) || empty($u['email']) || !$verified) return null;  // unverified email = reject
        return $u;
    }
}