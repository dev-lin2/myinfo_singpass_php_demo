@extends('myinfo.layout')

@section('content')
<div class="card">
    <h2>MyInfo + Singpass Demo</h2>
    <p>This demo starts the consent flow, returns to this app, exchanges the code for a token, and fetches your MyInfo profile via your devlin package.</p>
    <form method="POST" action="{{ route('myinfo.start') }}" style="margin-top:12px;">
        @csrf
        <button class="btn" type="submit">Continue with Singpass/MyInfo</button>
    </form>
    @if($mock)
        <p class="note" style="margin-top:8px;">Mock mode is enabled (MYINFO_MOCK=true). The flow will short-circuit and return sample data.</p>
    @endif
    <form method="POST" action="{{ route('myinfo.logout') }}" style="margin-top:8px;">
        @csrf
        <button class="btn secondary" type="submit">Reset/Logout</button>
    </form>
</div>
@endsection

