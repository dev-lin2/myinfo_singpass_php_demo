@extends('myinfo.layout')

@section('content')
<div class="card">
    <h2>Raw MyInfo Response</h2>
    <pre style="white-space: pre-wrap; word-break: break-word; background:#1a202c; color:#e2e8f0; padding:12px; border-radius:8px; overflow:auto; max-height:70vh;">{{ $json }}</pre>
    <a class="btn" href="{{ route('myinfo.profile') }}">Back to Profile</a>
</div>
@endsection

