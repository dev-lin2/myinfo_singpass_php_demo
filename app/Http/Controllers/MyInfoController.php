<?php

namespace App\Http\Controllers;

use App\Services\MyInfoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MyInfoController extends Controller
{
    public function index(Request $request)
    {
        return view('myinfo.index', [
            'mock' => (bool) config('myinfo.mock', false),
        ]);
    }

    public function start(Request $request, MyInfoService $service)
    {
        $request->validate([
            '_token' => 'required',
        ]);

        $state = Str::random(32);
        $request->session()->put('myinfo.state', $state);

        try {
            $authorizeUrl = $service->buildAuthorizeUrl($state);
        } catch (\Throwable $e) {
            Log::error('MyInfo authorize URL build failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['myinfo' => 'Failed to initiate MyInfo flow. Check configuration.']);
        }

        return redirect()->away($authorizeUrl);
    }

    public function callback(Request $request, MyInfoService $service)
    {
        $expectedState = $request->session()->pull('myinfo.state');
        $state = $request->query('state');
        $code = $request->query('code');
        $sub = $request->query('sub'); // optional; some flows may include it

        if (!$expectedState || !$state || !hash_equals($expectedState, $state)) {
            return redirect()->route('myinfo.index')->withErrors(['myinfo' => 'Invalid or missing state. Please try again.']);
        }
        if (!$code) {
            return redirect()->route('myinfo.index')->withErrors(['myinfo' => 'Missing authorization code.']);
        }

        try {
            $tokens = $service->exchangeToken($code);
            $accessToken = $tokens['access_token'] ?? null;
            $subject = $tokens['sub'] ?? $sub;
            if (!$accessToken) {
                throw new \RuntimeException('Access token missing from token response');
            }
            if (!$subject) {
                // Some implementations derive subject from token or a separate call
                // TODO: Adjust if your package exposes subject differently
                $subject = 'subject-missing';
            }

            $personRaw = $service->getPerson($subject, $accessToken);
            $personMap = MyInfoService::mapProfile($personRaw);

            $request->session()->put('myinfo.tokens', $tokens);
            $request->session()->put('myinfo.person_raw', $personRaw);
            $request->session()->put('myinfo.person_map', $personMap);
        } catch (\Throwable $e) {
            Log::error('MyInfo callback failed', ['error' => $e->getMessage()]);
            return redirect()->route('myinfo.index')->withErrors(['myinfo' => 'Failed to fetch profile from MyInfo.']);
        }

        return redirect()->route('myinfo.profile');
    }

    public function profile(Request $request)
    {
        $personMap = $request->session()->get('myinfo.person_map');
        if (!$personMap) {
            return redirect()->route('myinfo.index');
        }
        return view('myinfo.profile', [
            'profile' => $personMap,
        ]);
    }

    public function raw(Request $request)
    {
        if (!app()->isLocal() && !config('myinfo.enable_raw', false)) {
            abort(404);
        }
        $raw = $request->session()->get('myinfo.person_raw');
        if (!$raw) {
            return redirect()->route('myinfo.index');
        }
        return view('myinfo.raw', [
            'json' => json_encode($raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['myinfo.state', 'myinfo.tokens', 'myinfo.person_raw', 'myinfo.person_map']);
        return redirect()->route('myinfo.index')->with('status', 'Signed out of MyInfo demo.');
    }
}

