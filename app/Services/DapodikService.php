<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class DapodikService
{
    public function __construct(
        protected string $baseUrl,
        protected string $token,
        protected string $npsn,
    ) {
        $this->baseUrl = self::normalizeBaseUrl($baseUrl);
    }

    /**
     * Rapikan alamat Dapodik: tambah skema dan port bawaan kalau belum ditulis.
     * Contoh: "localhost" menjadi "http://localhost:5774".
     */
    public static function normalizeBaseUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        if (!preg_match('#^https?://#i', $url)) {
            $url = 'http://' . $url;
        }

        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            return rtrim($url, '/');
        }

        $scheme = strtolower($parts['scheme'] ?? 'http');
        $port = $parts['port'] ?? null;

        // Web Service Dapodik lokal berjalan di port 5774.
        if ($port === null && $scheme === 'http') {
            $port = 5774;
        }

        $path = preg_replace('#/webservice/?$#i', '', $parts['path'] ?? '');
        $path = rtrim((string) $path, '/');

        $normalized = $scheme . '://' . $parts['host'];
        if ($port !== null) {
            $normalized .= ':' . $port;
        }
        $normalized .= $path;

        if (!empty($parts['query'])) {
            $normalized .= '?' . $parts['query'];
        }

        return $normalized;
    }

    public function baseUrl(): string
    {
        return $this->baseUrl;
    }

    public static function fromConfig(string $ipDapodik, string $token, string $npsn): self
    {
        return new self($ipDapodik, $token, $npsn);
    }

    public function get(string $endpoint, array $params = []): array
    {
        $url = $this->baseUrl . '/WebService/' . ltrim($endpoint, '/');
        $params = array_merge(['npsn' => $this->npsn], $params);

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Authorization' => 'Bearer ' . $this->token])
                ->acceptJson()
                ->get($url, $params);
        } catch (ConnectionException $e) {
            throw new \RuntimeException("Tidak bisa terhubung ke {$this->baseUrl}. Pastikan aplikasi Dapodik berjalan dan alamat/port-nya benar.", 0, $e);
        }

        $body = $response->body();

        if ($this->isAccessDenied($body)) {
            throw new \RuntimeException('Dapodik menolak akses. Periksa token Web Service, pastikan disalin dari aplikasi Dapodik.');
        }

        if (!$response->successful()) {
            if (in_array($response->status(), [401, 403], true)) {
                throw new \RuntimeException('Dapodik menolak akses (HTTP ' . $response->status() . '). Periksa token Web Service.');
            }
            throw new \RuntimeException("HTTP {$response->status()} saat memanggil {$endpoint}: " . mb_substr($body, 0, 300));
        }

        $json = $response->json();
        if (!is_array($json)) {
            throw new \RuntimeException("Respons Dapodik tidak valid untuk {$endpoint}. Periksa apakah alamat mengarah ke Web Service Dapodik.");
        }
        return $json;
    }

    public function post(string $endpoint, array $payload = [], array $query = []): array
    {
        $url = $this->baseUrl . '/WebService/' . ltrim($endpoint, '/');
        $query = array_merge(['npsn' => $this->npsn], $query);

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Authorization' => 'Bearer ' . $this->token, 'Content-Type' => 'application/json'])
                ->acceptJson()
                ->post($url . '?' . http_build_query($query), $payload);
        } catch (ConnectionException $e) {
            throw new \RuntimeException("Tidak bisa terhubung ke {$this->baseUrl}. Pastikan aplikasi Dapodik berjalan dan alamat/port-nya benar.", 0, $e);
        }

        $body = $response->body();

        if ($this->isAccessDenied($body)) {
            throw new \RuntimeException('Dapodik menolak akses. Periksa token Web Service, pastikan disalin dari aplikasi Dapodik.');
        }

        if (!$response->successful()) {
            if (in_array($response->status(), [401, 403], true)) {
                throw new \RuntimeException('Dapodik menolak akses (HTTP ' . $response->status() . '). Periksa token Web Service.');
            }
            throw new \RuntimeException("HTTP {$response->status()} saat memanggil {$endpoint}: " . mb_substr($body, 0, 300));
        }

        $start = strpos($body, '{');
        $json = $start === false ? null : json_decode(substr($body, $start), true);
        if (!is_array($json)) $json = $response->json();
        if (!is_array($json)) {
            throw new \RuntimeException("Respons Dapodik tidak valid untuk {$endpoint}: " . mb_substr($body, 0, 300));
        }
        return $json;
    }

    protected function isAccessDenied(string $body): bool
    {
        return str_contains(strtolower($body), 'access denied');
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
            throw new \RuntimeException("Koneksi berhasil, tetapi data sekolah untuk NPSN {$this->npsn} tidak ditemukan. Periksa NPSN.");
        }
        return $sekolah;
    }
}
