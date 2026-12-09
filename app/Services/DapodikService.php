<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DapodikService
{
    public function __construct(
        protected string $baseUrl,
        protected string $token,
        protected string $npsn,
    ) {
        $baseUrl = trim($baseUrl);
        if ($baseUrl !== '' && !preg_match('#^https?://#i', $baseUrl)) {
            $baseUrl = 'http://' . $baseUrl;
        }
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public static function fromConfig(string $ipDapodik, string $token, string $npsn): self
    {
        return new self($ipDapodik, $token, $npsn);
    }

    public function get(string $endpoint, array $params = []): array
    {
        $url = $this->baseUrl . '/WebService/' . ltrim($endpoint, '/');
        $params = array_merge(['npsn' => $this->npsn], $params);

        $response = Http::timeout(30)
            ->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->acceptJson()
            ->get($url, $params);

        if (!$response->successful()) {
            throw new \RuntimeException("HTTP {$response->status()} saat memanggil {$endpoint}: " . mb_substr($response->body(), 0, 300));
        }

        $json = $response->json();
        if (!is_array($json)) {
            throw new \RuntimeException("Respons Dapodik tidak valid untuk {$endpoint}.");
        }
        return $json;
    }

    public function post(string $endpoint, array $payload = [], array $query = []): array
    {
        $url = $this->baseUrl . '/WebService/' . ltrim($endpoint, '/');
        $query = array_merge(['npsn' => $this->npsn], $query);

        $response = Http::timeout(30)
            ->withHeaders(['Authorization' => 'Bearer ' . $this->token, 'Content-Type' => 'application/json'])
            ->acceptJson()
            ->post($url . '?' . http_build_query($query), $payload);

        if (!$response->successful()) {
            throw new \RuntimeException("HTTP {$response->status()} saat memanggil {$endpoint}: " . mb_substr($response->body(), 0, 300));
        }
        $body = $response->body();
        $start = strpos($body, '{');
        $json = $start === false ? null : json_decode(substr($body, $start), true);
        if (!is_array($json)) $json = $response->json();
        if (!is_array($json)) {
            throw new \RuntimeException("Respons Dapodik tidak valid untuk {$endpoint}: " . mb_substr($body, 0, 300));
        }
        return $json;
    }

    /**
     * Normalize 'rows' to a list (array of records).
     */
    public function getRows(string $endpoint, array $params = []): array
    {
        $json = $this->get($endpoint, $params);
        $rows = $json['rows'] ?? [];
        if (is_array($rows) && array_is_list($rows)) {
            return $rows;
        }
        if (is_array($rows) && !empty($rows)) {
            // single object
            return [$rows];
        }
        return [];
    }

    public function getSekolah(): ?array
    {
        $rows = $this->getRows('getSekolah');
        return $rows[0] ?? null;
    }

    public function getGtk(string $semesterId): array
    {
        return $this->getRows('getGtk', ['semester_id' => $semesterId]);
    }

    public function getPesertaDidik(string $semesterId): array
    {
        return $this->getRows('getPesertaDidik', ['semester_id' => $semesterId]);
    }

    public function getRombonganBelajar(string $semesterId): array
    {
        return $this->getRows('getRombonganBelajar', ['semester_id' => $semesterId]);
    }

    public function getPengguna(string $semesterId): array
    {
        return $this->getRows('getPengguna', ['semester_id' => $semesterId]);
    }

    public function getEkstrakurikuler(string $semesterId): array
    {
        try {
            return $this->getRows('getEkstrakurikuler', ['semester_id' => $semesterId]);
        } catch (\Throwable $e) {
            return []; // endpoint may not exist on some Dapodik versions
        }
    }

    public function testConnection(): array
    {
        $sekolah = $this->getSekolah();
        if (!$sekolah) {
            throw new \RuntimeException('Koneksi berhasil, tetapi data sekolah tidak ditemukan untuk NPSN ini.');
        }
        return $sekolah;
    }
}
