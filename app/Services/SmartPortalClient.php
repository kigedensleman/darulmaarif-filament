<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmartPortalClient
{
    public function summary(): array
    {
        return Cache::remember('smart_portal_summary', 600, function () {
            $baseUrl = config('services.smart.url');
            $token = config('services.smart.token');

            if (! $baseUrl || ! $token) {
                return [
                    'configured' => false,
                    'students_total' => null,
                    'applicants_total' => null,
                    'units' => [],
                ];
            }

            try {
                $response = Http::baseUrl($baseUrl)
                    ->withToken($token)
                    ->acceptJson()
                    ->timeout((int) config('services.smart.timeout', 6))
                    ->get('/integrations/summary');

                if ($response->successful()) {
                    $data = $response->json() ?? [];
                    $data['configured'] = true;

                    return $data;
                }

                Log::warning('SMART summary API non-200', ['status' => $response->status()]);
            } catch (\Throwable $e) {
                Log::warning('SMART summary API error', ['error' => $e->getMessage()]);
            }

            return [
                'configured' => true,
                'offline' => true,
                'students_total' => null,
                'applicants_total' => null,
                'units' => [],
            ];
        });
    }

    public function submitPpdb(array $payload): array
    {
        return [
            'ok' => false,
            'message' => 'Pendaftaran harus dilakukan melalui alur resmi PPDB SMART.',
        ];
    }

    public function portalUrl(?string $smartUnitCode = null): string
    {
        $base = rtrim(config('services.smart.portal_url', 'https://smart.darulmaarif.biz.id'), '/');
        $url = $base.'/ppdb/pendaftaran';

        if ($smartUnitCode) {
            $url .= '?unit='.urlencode($smartUnitCode);
        }

        return $url;
    }

    public function loginUrl(): string
    {
        return rtrim(config('services.smart.portal_url', 'https://smart.darulmaarif.biz.id'), '/').'/portal/login';
    }
}
