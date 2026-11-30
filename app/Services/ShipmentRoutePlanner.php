<?php

namespace App\Services;

use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ShipmentRoutePlanner
{
    /**
     * Daftar negara berdasarkan kawasan.
     * Nama negara mengikuti format yang disimpan di tabel locations.
     */
    private array $regions = [
        'europe' => [
            'albania', 'andorra', 'austria', 'belarus', 'belgium',
            'bosnia and herzegovina', 'bulgaria', 'croatia', 'cyprus',
            'czech republic', 'czechia', 'denmark', 'estonia', 'finland',
            'france', 'germany', 'greece', 'hungary', 'iceland',
            'ireland', 'italy', 'kosovo', 'latvia', 'liechtenstein',
            'lithuania', 'luxembourg', 'malta', 'moldova', 'monaco',
            'montenegro', 'netherlands', 'north macedonia', 'norway',
            'poland', 'portugal', 'romania', 'san marino', 'serbia',
            'slovakia', 'slovenia', 'spain', 'sweden', 'switzerland',
            'ukraine', 'united kingdom', 'vatican city',
            'russia', 'turkey',
        ],

        'asia' => [
            'afghanistan', 'armenia', 'azerbaijan', 'bahrain',
            'bangladesh', 'bhutan', 'brunei', 'cambodia', 'china',
            'georgia', 'india', 'indonesia', 'iran', 'iraq', 'israel',
            'japan', 'jordan', 'kazakhstan', 'kuwait', 'kyrgyzstan',
            'laos', 'lebanon', 'malaysia', 'maldives', 'mongolia',
            'myanmar', 'nepal', 'north korea', 'oman', 'pakistan',
            'palestine', 'philippines', 'qatar', 'saudi arabia',
            'singapore', 'south korea', 'sri lanka', 'syria',
            'taiwan', 'tajikistan', 'thailand', 'timor-leste',
            'turkmenistan', 'united arab emirates', 'uzbekistan',
            'vietnam', 'yemen',
        ],

        'africa' => [
            'algeria', 'angola', 'benin', 'botswana', 'burkina faso',
            'burundi', 'cameroon', 'cape verde', 'central african republic',
            'chad', 'comoros', 'democratic republic of the congo',
            'djibouti', 'egypt', 'equatorial guinea', 'eritrea',
            'eswatini', 'ethiopia', 'gabon', 'gambia', 'ghana',
            'guinea', 'guinea-bissau', 'ivory coast', 'kenya',
            'lesotho', 'liberia', 'libya', 'madagascar', 'malawi',
            'mali', 'mauritania', 'mauritius', 'morocco', 'mozambique',
            'namibia', 'niger', 'nigeria', 'republic of the congo',
            'rwanda', 'senegal', 'seychelles', 'sierra leone',
            'somalia', 'south africa', 'south sudan', 'sudan',
            'tanzania', 'togo', 'tunisia', 'uganda', 'zambia',
            'zimbabwe',
        ],

        'north america' => [
            'antigua and barbuda', 'bahamas', 'barbados', 'belize',
            'canada', 'costa rica', 'cuba', 'dominica',
            'dominican republic', 'el salvador', 'grenada',
            'guatemala', 'haiti', 'honduras', 'jamaica', 'mexico',
            'nicaragua', 'panama', 'saint kitts and nevis',
            'saint lucia', 'saint vincent and the grenadines',
            'trinidad and tobago', 'united states',
        ],

        'south america' => [
            'argentina', 'bolivia', 'brazil', 'chile', 'colombia',
            'ecuador', 'guyana', 'paraguay', 'peru', 'suriname',
            'uruguay', 'venezuela',
        ],

        'oceania' => [
            'australia', 'fiji', 'kiribati', 'marshall islands',
            'micronesia', 'nauru', 'new zealand', 'palau',
            'papua new guinea', 'samoa', 'solomon islands',
            'tonga', 'tuvalu', 'vanuatu',
        ],
    ];

    public function generate(
        Shipment $shipment,
        string $priority = 'AUTO'
    ): array {
        $priority = strtoupper(trim($priority));

        if (!in_array($priority, ['AUTO', 'ROAD', 'SEA', 'AIR'], true)) {
            throw ValidationException::withMessages([
                'transport_preference' => 'Prioritas transportasi tidak valid.',
            ]);
        }

        $coordinates = [
            $shipment->sender_latitude,
            $shipment->sender_longitude,
            $shipment->recipient_latitude,
            $shipment->recipient_longitude,
        ];

        foreach ($coordinates as $coordinate) {
            if ($coordinate === null || $coordinate === '') {
                throw ValidationException::withMessages([
                    'transport_preference' =>
                        'Koordinat alamat pengirim dan penerima belum tersedia. Periksa kembali alamat pengiriman.',
                ]);
            }

            if (!is_numeric($coordinate)) {
                throw ValidationException::withMessages([
                    'transport_preference' =>
                        'Koordinat alamat pengirim atau penerima tidak valid.',
                ]);
            }
        }

        $originCountry = $this->normalizeCountry(
            $shipment->sender_country
        );

        $destinationCountry = $this->normalizeCountry(
            $shipment->recipient_country
        );

        $sameCountry = (
            $originCountry === $destinationCountry
            && !$this->isRegion($originCountry)
        );

        $locations = Location::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        if ($locations->isEmpty()) {
            throw ValidationException::withMessages([
                'transport_preference' =>
                    'Belum tersedia lokasi hub dengan koordinat.',
            ]);
        }

        $senderLat = (float) $shipment->sender_latitude;
        $senderLon = (float) $shipment->sender_longitude;
        $recipientLat = (float) $shipment->recipient_latitude;
        $recipientLon = (float) $shipment->recipient_longitude;

        $candidates = [];

        /*
         * PENGIRIMAN DALAM SATU NEGARA:
         * ROAD menjadi pilihan utama.
         */
        if ($sameCountry) {
            $origin = $this->nearestHub(
                $locations,
                $senderLat,
                $senderLon,
                $originCountry
            );

            $destination = $this->nearestHub(
                $locations,
                $recipientLat,
                $recipientLon,
                $destinationCountry
            );

            if (
                $origin &&
                $destination &&
                $origin->id !== $destination->id
            ) {
                $candidates['ROAD'] = [$origin, $destination];
            }
        } else {
            /*
             * PENGIRIMAN ANTARNEGARA ATAU ANTARKAWASAN:
             * SEA mencari pelabuhan.
             * AIR mencari bandara.
             *
             * Jika tujuan berupa "Eropa", pencarian dilakukan
             * ke seluruh negara Eropa yang memiliki hub.
             */

            $originSea = $this->nearestHub(
                $locations,
                $senderLat,
                $senderLon,
                $originCountry,
                'seaport'
            );

            $destinationSea = $this->nearestHub(
                $locations,
                $recipientLat,
                $recipientLon,
                $destinationCountry,
                'seaport'
            );

            if (
                $originSea &&
                $destinationSea &&
                $originSea->id !== $destinationSea->id
            ) {
                $candidates['SEA'] = [$originSea, $destinationSea];
            }

            $originAirport = $this->nearestHub(
                $locations,
                $senderLat,
                $senderLon,
                $originCountry,
                'airport'
            );

            $destinationAirport = $this->nearestHub(
                $locations,
                $recipientLat,
                $recipientLon,
                $destinationCountry,
                'airport'
            );

            if (
                $originAirport &&
                $destinationAirport &&
                $originAirport->id !== $destinationAirport->id
            ) {
                $candidates['AIR'] = [
                    $originAirport,
                    $destinationAirport,
                ];
            }
        }

        $selectedMode = $this->selectMode(
            $priority,
            array_keys($candidates)
        );

        if (!$selectedMode) {
            $availableLocations = $locations
                ->filter(function ($location) use (
                    $originCountry,
                    $destinationCountry
                ) {
                    return $this->countryMatchesScope(
                        $location->country,
                        $originCountry
                    ) || $this->countryMatchesScope(
                        $location->country,
                        $destinationCountry
                    );
                })
                ->map(function ($location) {
                    return $location->name
                        . ' ('
                        . $location->country
                        . ', '
                        . $location->location_type
                        . ')';
                })
                ->implode(', ');

            throw ValidationException::withMessages([
                'transport_preference' =>
                    'Belum ditemukan pasangan hub yang sesuai untuk moda '
                    . $priority
                    . '. Lokasi yang terdaftar: '
                    . ($availableLocations ?: 'Tidak ditemukan.')
                    . '. Pastikan pelabuhan atau bandara negara tujuan sudah terdaftar dan koordinat alamat penerima benar.',
            ]);
        }

        [$originHub, $destinationHub] = $candidates[$selectedMode];

        return [
            $this->makeSegment(
                1,
                $originHub,
                $destinationHub,
                $selectedMode
            ),
        ];
    }

    /**
     * Mencari hub terdekat.
     * Country dapat berupa nama negara atau nama kawasan.
     */
    private function nearestHub(
        Collection $locations,
        float $latitude,
        float $longitude,
        string $country,
        ?string $type = null
    ): ?Location {
        $candidates = $locations->filter(function ($location) use (
            $country,
            $type
        ) {
            if (!$this->countryMatchesScope($location->country, $country)) {
                return false;
            }

            if (
                $type !== null &&
                $this->normalizeType($location->location_type)
                    !== $this->normalizeType($type)
            ) {
                return false;
            }

            return true;
        });

        return $candidates
            ->sortBy(function ($location) use ($latitude, $longitude) {
                return $this->distance(
                    $latitude,
                    $longitude,
                    (float) $location->latitude,
                    (float) $location->longitude
                );
            })
            ->first();
    }

    /**
     * Memeriksa apakah negara lokasi termasuk dalam negara/kawasan tujuan.
     */
    private function countryMatchesScope(
        ?string $locationCountry,
        string $scope
    ): bool {
        $locationCountry = $this->normalizeCountry($locationCountry);

        if ($locationCountry === $scope) {
            return true;
        }

        if (!isset($this->regions[$scope])) {
            return false;
        }

        return in_array(
            $locationCountry,
            $this->regions[$scope],
            true
        );
    }

    /**
     * Memeriksa apakah input merupakan nama kawasan.
     */
    private function isRegion(string $value): bool
    {
        return isset($this->regions[$value]);
    }

    /**
     * Menentukan moda berdasarkan prioritas pengguna.
     */
    private function selectMode(
        string $priority,
        array $availableModes
    ): ?string {
        $order = match ($priority) {
            'ROAD' => ['ROAD', 'SEA', 'AIR'],
            'SEA' => ['SEA', 'AIR'],
            'AIR' => ['AIR', 'SEA'],
            default => ['SEA', 'AIR', 'ROAD'],
        };

        foreach ($order as $mode) {
            if (in_array($mode, $availableModes, true)) {
                return $mode;
            }
        }

        return null;
    }

    /**
     * Membuat satu segmen perjalanan antarhub.
     */
    private function makeSegment(
        int $sequence,
        Location $origin,
        Location $destination,
        string $mode
    ): array {
        $distance = $this->distance(
            (float) $origin->latitude,
            (float) $origin->longitude,
            (float) $destination->latitude,
            (float) $destination->longitude
        );

        $speed = match ($mode) {
            'ROAD' => 60,
            'SEA' => 30,
            'AIR' => 700,
            default => 50,
        };

        $duration = max(
            1,
            (int) ceil(($distance / $speed) * 60)
        );

        /*
         * Garis estimasi antarhub.
         * Bukan jalur navigasi kapal atau pesawat sebenarnya.
         */
        $geometry = [
            'type' => 'LineString',
            'coordinates' => [
                [
                    (float) $origin->longitude,
                    (float) $origin->latitude,
                ],
                [
                    (float) $destination->longitude,
                    (float) $destination->latitude,
                ],
            ],
        ];

        return [
            'sequence' => $sequence,
            'transport_mode' => $mode,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'route_geometry' => json_encode($geometry),
            'distance_km' => round($distance, 2),
            'estimated_duration_minutes' => $duration,
            'status' => 'PENDING',
        ];
    }

    /**
     * Normalisasi nama negara dan kawasan.
     */
    private function normalizeCountry(?string $value): string
    {
        $value = mb_strtolower(trim((string) $value));

        $aliases = [
            'belgia' => 'belgium',
            'belgique' => 'belgium',
            'singapura' => 'singapore',
            'eropa' => 'europe',
            'europa' => 'europe',
            'asia' => 'asia',
            'afrika' => 'africa',
            'amerika utara' => 'north america',
            'amerika selatan' => 'south america',
            'oseania' => 'oceania',
        ];

        return $aliases[$value] ?? $value;
    }

    /**
     * Normalisasi jenis lokasi.
     */
    private function normalizeType(?string $value): string
    {
        $value = mb_strtolower(trim((string) $value));

        return str_replace([' ', '-', '_'], '', $value);
    }

    /**
     * Menghitung jarak menggunakan rumus Haversine.
     */
    private function distance(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($dLon / 2) ** 2;

        return $earthRadius * (
            2 * atan2(sqrt($a), sqrt(1 - $a))
        );
    }
}
