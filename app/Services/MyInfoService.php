<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class MyInfoService
{
    protected $client; // Underlying package client (lazy)

    public function __construct()
    {
        // Lazy; real client is created only when needed.
    }

    protected function isMock(): bool
    {
        return (bool) config('myinfo.mock', false);
    }

    protected function client()
    {
        if ($this->client) {
            return $this->client;
        }

        // TODO: Instantiate your package's client here using config('myinfo.*') values.
        // Example (replace with real namespace and constructor):
        // $this->client = new \Devlin\MyInfo\Client([
        //     'client_id' => config('myinfo.client_id'),
        //     'client_secret' => config('myinfo.client_secret'),
        //     'redirect_uri' => config('myinfo.redirect_uri'),
        //     'scope' => config('myinfo.scope'),
        //     'endpoints' => [
        //         'authorize' => config('myinfo.authorize_url'),
        //         'token' => config('myinfo.token_url'),
        //         'person' => config('myinfo.person_url'),
        //     ],
        //     'certs' => [
        //         'client_cert' => config('myinfo.certs.client_cert'),
        //         'client_key' => config('myinfo.certs.client_key'),
        //         'client_key_pass' => config('myinfo.certs.client_key_pass'),
        //         'signing_cert' => config('myinfo.certs.signing_cert'),
        //         'signing_key' => config('myinfo.certs.signing_key'),
        //         'signing_key_pass' => config('myinfo.certs.signing_key_pass'),
        //     ],
        // ]);

        return $this->client;
    }

    public function buildAuthorizeUrl(string $state): string
    {
        if ($this->isMock()) {
            $callback = rtrim(config('myinfo.redirect_uri'), '/');
            $query = http_build_query(['code' => 'mock-code', 'state' => $state, 'sub' => 'S1234567A']);
            return $callback . '?' . $query;
        }

        // TODO: Replace with your package method for building the URL.
        // Example: return $this->client()->buildAuthorizeUrl($state);
        throw new \RuntimeException('buildAuthorizeUrl not implemented for real mode. Fill in with your package method.');
    }

    public function exchangeToken(string $code): array
    {
        if ($this->isMock()) {
            return [
                'access_token' => 'mock-access-token',
                'token_type' => 'Bearer',
                'expires_in' => 3600,
                'sub' => 'S1234567A',
            ];
        }

        // TODO: Replace with your package token exchange call.
        // Example: return $this->client()->exchange($code);
        throw new \RuntimeException('exchangeToken not implemented for real mode. Fill in with your package method.');
    }

    public function getPerson(string $sub, string $accessToken): array
    {
        if ($this->isMock()) {
            return $this->mockPerson();
        }

        // TODO: Replace with your package person fetch call.
        // Example: return $this->client()->getPerson($sub, $accessToken);
        throw new \RuntimeException('getPerson not implemented for real mode. Fill in with your package method.');
    }

    protected function mockPerson(): array
    {
        // Minimal representative sample based on MyInfo structure
        return [
            'uinfin' => ['value' => 'S1234567A'],
            'name' => ['value' => 'TAN AH KOW'],
            'sex' => ['code' => 'M', 'desc' => 'Male'],
            'dob' => ['value' => '1990-01-23'],
            'mobileno' => ['code' => '+65', 'areacode' => '65', 'prefix' => '+', 'nbr' => ['value' => '91234567']],
            'email' => ['value' => 'ah.kow@example.com'],
            'nationality' => ['code' => 'SG', 'desc' => 'Singapore Citizen'],
            'residentialstatus' => ['code' => 'C', 'desc' => 'Citizen'],
            'marital' => ['code' => 'S', 'desc' => 'Single'],
            'regadd' => [
                'country' => ['code' => 'SG', 'desc' => 'SINGAPORE'],
                'line1' => '10 ANSON ROAD',
                'line2' => '#10-11 INTERNATIONAL PLAZA',
                'postal' => '079903',
            ],
        ];
    }

    public static function mapProfile(array $raw): array
    {
        $getVal = function ($arr, $keys, $default = null) {
            $val = Arr::get($arr, $keys);
            if (is_array($val) && array_key_exists('value', $val)) {
                return $val['value'];
            }
            return $val ?? $default;
        };

        $mobileno = $getVal($raw, 'mobileno.nbr.value') ?? Arr::get($raw, 'mobileno.nbr');
        $sex = $getVal($raw, 'sex.desc') ?? $getVal($raw, 'sex.code');
        $nationality = $getVal($raw, 'nationality.desc') ?? $getVal($raw, 'nationality.code');
        $resstatus = $getVal($raw, 'residentialstatus.desc') ?? $getVal($raw, 'residentialstatus.code');
        $marital = $getVal($raw, 'marital.desc') ?? $getVal($raw, 'marital.code');
        $address = trim(implode(' ', array_filter([
            Arr::get($raw, 'regadd.line1'),
            Arr::get($raw, 'regadd.line2'),
            Arr::get($raw, 'regadd.postal'),
        ])));

        return [
            'UIN/FIN' => $getVal($raw, 'uinfin'),
            'Name' => $getVal($raw, 'name'),
            'Sex' => $sex,
            'Date of Birth' => $getVal($raw, 'dob'),
            'Mobile' => $mobileno,
            'Email' => $getVal($raw, 'email'),
            'Nationality' => $nationality,
            'Residential Status' => $resstatus,
            'Marital Status' => $marital,
            'Registered Address' => $address,
        ];
    }
}

