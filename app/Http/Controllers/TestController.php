<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use MyInfo\Laravel\Facades\MyInfo;

class TestController extends Controller
{
    public function index()
    {
        return view('myinfo.index');
    }

    public function start(Request $request)
    {
        $state        = Str::random(32);
        $nonce        = Str::random(32);
        $codeVerifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');

        $request->session()->put('myinfo_state_' . $state, [
            'code_verifier' => $codeVerifier,
            'nonce'         => $nonce,
        ]);

        $url = MyInfo::buildAuthorizeUrl([
            'state'         => $state,
            'nonce'         => $nonce,
            'code_verifier' => $codeVerifier,
        ]);

        // Explicitly save the session to disk before the browser leaves this app.
        // Without this, the session may not be persisted before Singpass redirects back.
        $request->session()->save();

        return redirect()->away($url);
    }

    public function callback(Request $request)
    {
        $code  = (string) $request->query('code', '');
        $state = (string) $request->query('state', '');
        $ctx   = (array) $request->session()->pull('myinfo_state_' . $state, []);

        if (empty($ctx)) {
            return redirect()->route('myinfo.index')
                ->withErrors(['myinfo' => 'Session expired or invalid state. Please try again.']);
        }

        $token  = MyInfo::exchangeToken($code, null, [
            'code_verifier' => (string) ($ctx['code_verifier'] ?? ''),
            'nonce'         => (string) ($ctx['nonce'] ?? ''),
        ]);

        $person = MyInfo::getPerson($token->getValue())->toArray();

        session(['myinfo_person' => $person]);

        return redirect()->route('myinfo.profile');
    }

    public function profile(Request $request)
    {
        $person = session('myinfo_person');

        if (!$person) {
            return redirect()->route('myinfo.index');
        }

        return view('myinfo.profile', compact('person'));
    }

    public function raw()
    {
        if (!session('myinfo_person')) {
            return redirect()->route('myinfo.index');
        }

        return view('myinfo.raw');
    }

    public function logout(Request $request)
    {
        session()->forget('myinfo_person');

        return redirect()->route('myinfo.index');
    }
}
