<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GlowBookClient
{
    public function get(
        string $service,
        string $endpoint,
        string $token,
        array $query = []
    ): ?array {
        $baseUrl = config("services.{$service}.url");

        if (!$baseUrl) {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->connectTimeout(2)
                ->timeout(5)
                ->withoutRedirecting()
                ->get(
                    rtrim($baseUrl, '/') . '/' .
                    ltrim($endpoint, '/'),
                    $query
                );

            if (!$response->successful()) {
                Log::warning('GlowBook API request failed', [
                    'service' => $service,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $data = $response->json();

            return is_array($data) ? $data : null;

        } catch (Throwable $e) {
            Log::warning('GlowBook service unavailable', [
                'service' => $service,
            ]);

            return null;
        }
    }

    public function all(
        string $service,
        string $endpoint,
        string $token,
        array $query = [],
        ?string $wrapper = null
    ): ?array {
        $records = [];

        for ($page = 1; $page <= 50; $page++) {

            $response = $this->get(
                $service,
                $endpoint,
                $token,
                array_merge($query, ['page' => $page])
            );

            if ($response === null) {
                return null;
            }

            $payload = $wrapper
                ? data_get($response, $wrapper)
                : $response;

            if (!is_array($payload)) {
                return null;
            }

            $rows = $payload['data'] ?? $payload;

            if (!is_array($rows)) {
                return null;
            }

            // Support a single booking response.
            if (isset($rows['id'])) {
                $rows = [$rows];
            }

            if (!array_is_list($rows)) {
                return null;
            }

            $records = array_merge($records, $rows);

            $lastPage = $payload['last_page']
                ?? data_get($payload, 'meta.last_page')
                ?? 1;

            if ($page >= (int) $lastPage) {
                return $records;
            }
        }

        // Do not report incomplete totals.
        return null;
    }
}
