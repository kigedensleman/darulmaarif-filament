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
        $baseUrl = config('services.smart.url');
        $token = config('services.smart.token');

        if (! $baseUrl || ! $token) {
            return [
                'ok' => false,
                'message' => 'Integrasi API SMART belum dikonfigurasi.',
            ];
        }

        try {
            $response = Http::baseUrl($baseUrl)
                ->withToken($token)
                ->acceptJson()
                ->asJson()
                ->timeout(10)
                ->post('/integrations/ppdb', $payload);

            if ($response->successful()) {
                Cache::forget('smart_portal_summary');
                return [
                    'ok' => true,
                    'data' => $response->json() ?? [],
                ];
            }

            return [
                'ok' => false,
                'message' => $response->json('message') ?? 'Gagal mengirim pendaftaran ke sistem SMART.',
                'errors' => $response->json('errors') ?? [],
            ];
        } catch (\Throwable $e) {
            Log::error('SMART PPDB API error', ['error' => $e->getMessage()]);
            return [
                'ok' => false,
                'message' => 'Koneksi ke server SMART sedang bermasalah. Silakan coba beberapa saat lagi.',
            ];
        }
    }

    public function portalUrl(?string $smartUnitCode = null): string
    {
        $base = config('services.smart.portal_url', 'https://smart.darulmaarif.biz.id');
        if ($smartUnitCode) {
            return $base . '?unit=' . urlencode($smartUnitCode);
        }
        return $base;
    }
}
