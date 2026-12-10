<?php
// Copy this file to secrets.php and fill in the real values.
// secrets.php is git-ignored. NEVER commit real keys.
return [
    'google' => [
        'client_id'     => 'PASTE_CLIENT_ID_HERE',
        'client_secret' => 'PASTE_CLIENT_SECRET_HERE',
        'redirect_uri'  => 'http://localhost/CredManager/google-callback.php',
    ],
    'anthropic' => [
        'api_key' => 'PASTE_LATER',
        'model'   => 'claude-sonnet-5-5',
    ],
];
