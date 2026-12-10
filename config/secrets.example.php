<?php
// Copy this file to secrets.php and fill in the real values.
// secrets.php is git-ignored. NEVER commit real keys.
return [
    'google' => [
        'client_id'     => 'PASTE_CLIENT_ID_HERE',
        'client_secret' => 'PASTE_CLIENT_SECRET_HERE',
        'redirect_uri'  => 'http://localhost/CredManager/google-callback.php',
    ],
    'ai' => [
        'api_key'  => 'PASTE_YOUR_AI_STUDIO_KEY',
        'base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai',
        'model'    => 'gemini-2.5-flash',
    ],
];
