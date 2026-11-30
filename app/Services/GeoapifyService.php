<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class GeoapifyService
{
    /**
     * Mengubah alamat menjadi koordinat latitude dan longitude.
     * Mencoba beberapa variasi alamat jika pencarian pertama gagal.
     */
    public function geocode(
        ?string $address,
        string $city,
        string $country
    ): array {
        $apiKey = config('services.geoapify.key');

        if (empty($apiKey)) {
            throw new RuntimeException(
                'Geoapify API Key belum dikonfigurasi.'
            );
        }

        // Negara yang berupa wilayah, bukan negara sebenarnya.
        $regions = [
            'eropa',
            'europa',
            'europe',
            'asia',
            'afrika',
            'africa',
            'amerika utara',
            'north america',
            'amerika selatan',
            'south america',
            'oseania',
            'oceania',
        ];

        $isRegion = in_array(
            mb_strtolower(trim($country)),
            $regions,
            true
        );

        // Jangan kirim nama wilayah sebagai negara ke Geoapify.
        $realCountry = $isRegion ? '' : trim($country);

        $address = trim((string) $address);
        $city = trim($city);

        // Ambil nama jalan dari bagian awal alamat.
        $street = explode(',', $address)[0] ?? '';

        // Hilangkan nomor rumah agar pencarian lebih fleksibel.
        $simplifiedStreet = preg_replace(
            '/\b(?:No\.?|Nomor)\s*\d+[A-Za-z\-\/]*/iu',
            '',
            $street
        );

        $simplifiedStreet = trim($simplifiedStreet);

        // Susun beberapa alternatif pencarian.
        $searchOptions = [
            [$address, $city, $realCountry],
            [$address, $city],
            [$address],
            [$simplifiedStreet, $city, $realCountry],
            [$simplifiedStreet, $city],
            [$city, $realCountry],
        ];

        $searchTexts = [];

        foreach ($searchOptions as $parts) {
            $parts = array_filter(
                $parts,
                fn ($value) => filled($value)
            );

            $searchText = implode(', ', $parts);

            if (
                $searchText !== '' &&
                !in_array($searchText, $searchTexts, true)
            ) {
                $searchTexts[] = $searchText;
            }
        }

        try {
            foreach ($searchTexts as $searchText) {
                $response = Http::acceptJson()
                    ->timeout(10)
                    ->get(
                        'https://api.geoapify.com/v1/geocode/search',
                        [
                            'text' => $searchText,
                            'apiKey' => $apiKey,
                            'format' => 'json',
                            'limit' => 5,
                        ]
                    );

                if (!$response->successful()) {
                    continue;
                }

                $results = $response->json('results', []);

                if (empty($results)) {
                    continue;
                }

                foreach ($results as $result) {
                    if (
                        isset($result['lat']) &&
                        isset($result['lon'])
                    ) {
                        return [
                            'latitude' => (float) $result['lat'],
                            'longitude' => (float) $result['lon'],
                            'formatted' => $result['formatted'] ?? $searchText,
                        ];
                    }
                }
            }

            throw new RuntimeException(
                'Alamat tidak ditemukan oleh Geoapify. Periksa kembali alamat, kota, dan negara.'
            );

        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke Geoapify. Periksa koneksi internet.',
                0,
                $exception
            );
        }
    }
}
