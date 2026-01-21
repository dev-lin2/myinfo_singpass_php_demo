@extends('myinfo.layout')

@section('content')
<div class="card">
    <h2>MyInfo Profile</h2>
    <table>
        <tbody>
        @foreach($profile as $label => $value)
            <tr>
                <th style="width: 240px;">{{ $label }}</th>
                <td>{{ $value }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">
        <a class="btn" href="{{ route('myinfo.raw') }}">View Raw JSON</a>
        <form method="POST" action="{{ route('myinfo.logout') }}" style="display:inline-block;margin-left:8px;">
            @csrf
            <button class="btn secondary" type="submit">Logout</button>
        </form>
    </div>
    <p class="note" style="margin-top:8px;">Only selected attributes are shown above. Adjust mapping in <code>App\Services\MyInfoService::mapProfile()</code>.</p>
@endsection

