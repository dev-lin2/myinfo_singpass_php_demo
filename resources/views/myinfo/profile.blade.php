@extends('myinfo.layout')

@section('title', 'Your MyInfo Profile')

@section('content')
<div class="card">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
        <div>
            <h2 style="font-size:18px; font-weight:700; color:#111827;">MyInfo Response</h2>
            <p style="font-size:13px; color:#6B7280; margin-top:4px;">
                Raw payload from <code style="background:#F3F4F6;padding:1px 5px;border-radius:4px;">/userinfo</code>
            </p>
        </div>
        <a href="{{ route('myinfo.logout') }}" class="btn btn-ghost" style="font-size:13px;">Sign Out</a>
    </div>

    <pre style="
        background: #0F172A;
        color: #94A3B8;
        padding: 20px 22px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.7;
        overflow: auto;
        max-height: 75vh;
        white-space: pre-wrap;
        word-break: break-word;
    ">{{ json_encode($person, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
</div>
@endsection
