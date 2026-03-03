# MyInfo Singpass Laravel Demo

A minimal demo app showcasing the [devlin/myinfo-singpass-laravel](https://packagist.org/packages/devlin/myinfo-singpass-laravel) package — a PHP Laravel package for Singpass / MyInfo v5 integration using OIDC + FAPI 2.0.

## What this demo does

1. Shows a landing page with a **Sign in with Singpass** button
2. Redirects to Singpass for authentication
3. Handles the callback and exchanges the authorization code for tokens
4. Fetches and displays the raw MyInfo profile

## Requirements

- PHP >= 7.4
- Composer
- A registered Singpass client (from [developer.singpass.gov.sg](https://developer.singpass.gov.sg))
- JWK key files for signing and encryption (see package README for generation steps)

## Setup

**1. Install dependencies**

```bash
composer install
```

**2. Configure environment**

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your Singpass credentials:

```dotenv
MYINFO_CLIENT_ID=your_client_id
MYINFO_REDIRECT_URI=http://localhost:8080/verification/singpass/callback
MYINFO_ISSUER_URL=https://stg-id.singpass.gov.sg/fapi
MYINFO_SCOPES="openid uinfin name email"

MYINFO_OIDC_PRIVATE_SIG_JWK_PATH=./myinfo/private_sig.jwk.json
MYINFO_OIDC_PRIVATE_ENC_JWK_PATH=./myinfo/private_enc.jwk.json
```

**3. Run**

```bash
php artisan serve --port=8080
```

Visit [http://localhost:8080](http://localhost:8080)

## Package

This demo uses **[devlin/myinfo-singpass-laravel](https://packagist.org/packages/devlin/myinfo-singpass-laravel)**.

The entire integration fits in a single controller (`app/Http/Controllers/TestController.php`) using the `MyInfo` facade:

```php
use MyInfo\Laravel\Facades\MyInfo;

// Build authorization URL
$url = MyInfo::buildAuthorizeUrl(['state' => $state, 'nonce' => $nonce, 'code_verifier' => $codeVerifier]);

// Exchange code for tokens
$token = MyInfo::exchangeToken($code, null, ['code_verifier' => $codeVerifier, 'nonce' => $nonce]);

// Fetch person data
$person = MyInfo::getPerson($token->getValue())->toArray();
```
