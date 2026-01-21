<?php

return [
    // Toggle mock mode to bypass real calls and return sample data
    'mock' => env('MYINFO_MOCK', false),

    // Show /myinfo/raw in non-local environments
    'enable_raw' => env('MYINFO_ENABLE_RAW', false),

    'client_id' => env('MYINFO_CLIENT_ID'),
    'client_secret' => env('MYINFO_CLIENT_SECRET'),
    'redirect_uri' => env('MYINFO_REDIRECT_URI', env('APP_URL').'/myinfo/callback'),
    'scope' => env('MYINFO_SCOPE', 'uinfin,name,sex,dob,mobileno,email,regadd,marital,nationality,residentialstatus'),

    'environment' => env('MYINFO_ENV', 'TEST'),
    'authorize_url' => env('MYINFO_AUTHORIZE_URL'),
    'token_url' => env('MYINFO_TOKEN_URL'),
    'person_url' => env('MYINFO_PERSON_URL'),

    'certs' => [
        'client_cert' => env('MYINFO_CLIENT_CERT'),
        'client_key' => env('MYINFO_CLIENT_KEY'),
        'client_key_pass' => env('MYINFO_CLIENT_KEY_PASS'),
        'signing_cert' => env('MYINFO_SIGNING_CERT'),
        'signing_key' => env('MYINFO_SIGNING_KEY'),
        'signing_key_pass' => env('MYINFO_SIGNING_KEY_PASS'),
    ],
];
