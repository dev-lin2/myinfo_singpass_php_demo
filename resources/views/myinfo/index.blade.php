@extends('myinfo.layout')

@section('title', 'MyInfo Singpass Demo')

@section('head')
<style>
    /* ── Hero ── */
    .hero {
        text-align: center;
        padding: 56px 32px 48px;
        background: linear-gradient(160deg, #fff 60%, #FEF2F2 100%);
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,.07), 0 4px 12px rgba(0,0,0,.05);
        margin-bottom: 24px;
    }
    .hero-icon {
        width: 64px;
        height: 64px;
        background: #C0272D;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    .hero h1 {
        font-size: 28px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
        letter-spacing: -.3px;
    }
    .hero p {
        font-size: 16px;
        color: #6B7280;
        max-width: 480px;
        margin: 0 auto 32px;
        line-height: 1.6;
    }
    .hero p code {
        background: #F3F4F6;
        color: #C0272D;
        padding: 1px 6px;
        border-radius: 4px;
        font-size: 14px;
    }

    /* ── Singpass button ── */
    .btn-singpass {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #1D1D1B;
        color: #fff;
        padding: 14px 28px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        letter-spacing: .02em;
        transition: transform .15s, box-shadow .15s, background .15s;
        font-family: inherit;
        border: none;
        cursor: pointer;
    }
    .btn-singpass:hover {
        background: #333;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,.22);
    }
    .btn-singpass:active { transform: scale(.98); box-shadow: none; }

    /* ── Steps ── */
    .steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .step {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        padding: 22px 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,.05);
    }
    .step-num {
        width: 32px;
        height: 32px;
        background: #FEF2F2;
        color: #C0272D;
        border-radius: 8px;
        font-weight: 700;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }
    .step h3 { font-size: 14px; font-weight: 700; color: #111827; margin-bottom: 6px; }
    .step p  { font-size: 13px; color: #6B7280; line-height: 1.5; }
    .step code { background: #F3F4F6; padding: 1px 4px; border-radius: 3px; font-size: 12px; }

    /* ── Config card ── */
    .config-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 14px;
    }
    .config-item {
        background: #F9FAFB;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 10px 14px;
    }
    .config-label { font-size: 11px; color: #9CA3AF; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 2px; }
    .config-value { font-size: 13px; color: #374151; font-family: monospace; word-break: break-all; }
    .config-value.ok   { color: #16A34A; }
    .config-value.warn { color: #D97706; }

    @media (max-width: 640px) {
        .steps       { grid-template-columns: 1fr; }
        .config-grid { grid-template-columns: 1fr; }
        .hero        { padding: 36px 18px 32px; }
        .hero h1     { font-size: 22px; }
    }
</style>
@endsection

@section('content')

{{-- Hero --}}
<div class="hero">
    <div class="hero-icon">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="white" opacity=".3"/>
            <path d="M12 11.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z" fill="white"/>
        </svg>
    </div>
    <h1>MyInfo + Singpass Demo</h1>
    <p>
        A minimal demo app for the <code>devlin/myinfo-singpass-laravel</code> package.
        Click below to kick off the Singpass OIDC flow.
    </p>

    <a href="{{ route('myinfo.start') }}" class="btn-singpass">
        <svg width="20" height="20" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="20" cy="20" r="20" fill="white" fill-opacity="0.15"/>
            <text x="20" y="26" text-anchor="middle" font-family="Arial" font-size="16" font-weight="bold" fill="white">S</text>
        </svg>
        Sign in with Singpass
    </a>
</div>

{{-- How it works --}}
<div class="steps">
    <div class="step">
        <div class="step-num">1</div>
        <h3>Authorize</h3>
        <p>The app generates a <code>state</code>, <code>nonce</code>, and <code>code_verifier</code>, then redirects you to Singpass via PAR.</p>
    </div>
    <div class="step">
        <div class="step-num">2</div>
        <h3>Callback</h3>
        <p>Singpass returns an authorization <code>code</code> to <code>/myinfo/callback</code>, where tokens are exchanged securely.</p>
    </div>
    <div class="step">
        <div class="step-num">3</div>
        <h3>Profile</h3>
        <p>The access token is used to call <code>/userinfo</code> and retrieve your MyInfo person data.</p>
    </div>
</div>

{{-- Config status --}}
<div class="card">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
        <strong style="font-size:15px; color:#111827;">Configuration</strong>
        <span style="font-size:12px; color:#9CA3AF;">from <code style="background:#F3F4F6;padding:1px 5px;border-radius:3px;">.env</code></span>
    </div>
    <p style="font-size:13px;color:#6B7280;margin-bottom:14px;">
        These values are read by the package automatically. Set them in your <code>.env</code> file.
    </p>
    <div class="config-grid">
        <div class="config-item">
            <div class="config-label">MYINFO_CLIENT_ID</div>
            <div class="config-value {{ config('myinfo.client_id') ? 'ok' : 'warn' }}">
                {{ config('myinfo.client_id') ? '● Set' : '○ Not set' }}
            </div>
        </div>
        <div class="config-item">
            <div class="config-label">MYINFO_REDIRECT_URI</div>
            <div class="config-value {{ config('myinfo.redirect_uri') ? 'ok' : 'warn' }}">
                {{ config('myinfo.redirect_uri') ?: '○ Not set' }}
            </div>
        </div>
        <div class="config-item">
            <div class="config-label">MYINFO_ISSUER_URL</div>
            <div class="config-value">{{ config('myinfo.oidc.issuer_url', 'stg-id.singpass.gov.sg/fapi') }}</div>
        </div>
        <div class="config-item">
            <div class="config-label">MYINFO_SCOPES</div>
            <div class="config-value">{{ config('myinfo.oidc.scope', 'openid uinfin name') }}</div>
        </div>
    </div>
</div>

@endsection
