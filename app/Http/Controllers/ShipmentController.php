<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\ShipmentScenario;
use App\Models\User;
use App\Models\Location;
use App\Models\TrackingEvent;
use App\Models\Notification;
use App\Models\ShipmentRoute;
use App\Models\AuditLog;
use App\Services\GeoapifyService;
use App\Services\ShipmentRoutePlanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
use RuntimeException;

class ShipmentController extends Controller
{
    /**
     * Menampilkan daftar shipment.
     */
    public function index()
    {
        $shipments = Shipment::with([
            'carrier',
            'scenario',
            'customer',
            'originLocation',
            'destinationLocation',
        ])
            ->latest()
            ->paginate(10);

        return view('shipments.index', compact('shipments'));
    }

    /**
     * Menampilkan form tambah shipment.
     */
    public function create()
    {
        $carriers = Carrier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $scenarios = ShipmentScenario::where('is_active', true)
            ->orderBy('code')
            ->get();

        $locations = Location::orderBy('country')
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return view('shipments.create', compact(
            'carriers',
            'customers',
            'scenarios',
            'locations'
        ));
    }

    /**
     * Menyimpan shipment baru dan membuat rute secara otomatis.
     */
    public function store(
        Request $request,
        GeoapifyService $geoapify,
        ShipmentRoutePlanner $routePlanner
    ) {
        $validated = $request->validate([
            'tracking_number' => [
                'required',
                'string',
                'max:255',
                'unique:shipments,tracking_number',
            ],

            'shipment_name' => [
                'required',
                'string',
                'max:255',
            ],

            'customer_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('role', 'customer'),
            ],

            'carrier_id' => [
                'nullable',
                Rule::exists('carriers', 'id')
                    ->where('is_active', true),
            ],

            'scenario_id' => [
                'required',
                Rule::exists('shipment_scenarios', 'id')
                    ->where('is_active', true),
            ],

            'transport_preference' => [
                'nullable',
                Rule::in(['AUTO', 'ROAD', 'SEA', 'AIR']),
            ],

            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:30',
            'sender_address' => 'required|string|max:2000',
            'sender_city' => 'required|string|max:255',
            'sender_country' => 'required|string|max:255',

            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:30',
            'recipient_address' => 'required|string|max:2000',
            'recipient_city' => 'required|string|max:255',
            'recipient_country' => 'required|string|max:255',

            'cargo_type' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',

            'expected_departure' => 'nullable|date',

            'estimated_delivery' => [
                'required',
                'date',
                'after_or_equal:expected_departure',
            ],

            'description' => 'nullable|string',
        ], [
            'transport_preference.in' =>
                'Prioritas transportasi tidak valid.',

            'estimated_delivery.after_or_equal' =>
                'Estimasi pengiriman harus sama atau setelah tanggal keberangkatan.',
        ]);

        $validated['transport_preference'] =
            $validated['transport_preference'] ?? 'AUTO';

        /*
         * INFORMASI ASAL DAN TUJUAN.
         */
        $validated['origin'] = $validated['sender_city']
            . ', ' . $validated['sender_country'];

        $validated['destination'] = $validated['recipient_city']
            . ', ' . $validated['recipient_country'];

        /*
         * GEOCODING ALAMAT PENGIRIM.
         */
        $senderCoordinates = $this->geocodeShipmentAddress(
            $geoapify,
            $validated,
            'sender'
        );

        /*
         * GEOCODING ALAMAT PENERIMA.
         */
        $recipientCoordinates = $this->geocodeShipmentAddress(
            $geoapify,
            $validated,
            'recipient'
        );

        $validated = array_merge(
            $validated,
            $senderCoordinates,
            $recipientCoordinates
        );

        /*
         * TRANSAKSI PEMBUATAN SHIPMENT DAN RUTE.
         */
        DB::transaction(function () use (
            $validated,
            $request,
            $routePlanner
        ) {
            $shipment = Shipment::create([
                ...$validated,
                'status' => 'CREATED',
            ]);

            /*
             * GENERATE RUTE OTOMATIS.
             */
            $segments = $routePlanner->generate(
                $shipment,
                $shipment->transport_preference
            );

            foreach ($segments as $segment) {
                $geometry = $segment['route_geometry'] ?? null;

                if (is_string($geometry)) {
                    $geometry = json_decode($geometry, true);
                }

                ShipmentRoute::create([
                    'shipment_id' => $shipment->id,
                    'sequence' => $segment['sequence'],
                    'transport_mode' => $segment['transport_mode'],
                    'origin_location_id' =>
                        $segment['origin_location_id'],
                    'destination_location_id' =>
                        $segment['destination_location_id'],
                    'route_geometry' => $geometry,
                    'distance_km' => $segment['distance_km'],
                    'estimated_duration_minutes' =>
                        $segment['estimated_duration_minutes'],
                    'status' => 'PENDING',
                    'estimated_departure' =>
                        $shipment->expected_departure,
                    'estimated_arrival' =>
                        $shipment->estimated_delivery,
                ]);
            }

            /*
             * TRACKING EVENT AWAL.
             */
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'status' => 'CREATED',
                'event_name' => 'Shipment Created',
                'description' =>
                    'Shipment berhasil dibuat dan rute perjalanan dibuat otomatis oleh sistem RM Trace.',
                'event_time' => now(),
                'source' => 'SYSTEM',
            ]);

            /*
             * AUDIT LOG.
             */
            $this->writeAuditLog(
                action: 'CREATE',
                tableName: 'shipments',
                recordId: $shipment->id,
                description: 'Membuat shipment baru dengan nomor tracking '
                    . $shipment->tracking_number,
                newValues: $this->shipmentAuditData($shipment),
                request: $request
            );

            /*
             * NOTIFIKASI CUSTOMER.
             */
            if ($shipment->customer_id) {
                Notification::create([
                    'user_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                    'type' => 'SHIPMENT_CREATED',
                    'title' => 'Shipment Berhasil Dibuat',
                    'message' => 'Shipment dengan nomor tracking '
                        . $shipment->tracking_number
                        . ' telah berhasil didaftarkan di RM Trace.',
                    'read_at' => null,
                ]);
            }

            /*
             * NOTIFIKASI ADMIN DAN OPERATOR.
             */
            $this->notifyOperationalUsers(
                $shipment,
                'SHIPMENT_CREATED',
                'Shipment Baru Ditambahkan',
                'Shipment dengan nomor tracking '
                    . $shipment->tracking_number
                    . ' telah ditambahkan ke sistem RM Trace.'
            );
        });

        return redirect()
            ->route('shipments.index')
            ->with(
                'success',
                'Shipment berhasil ditambahkan dan rute perjalanan dibuat otomatis.'
            );
    }

    /**
     * Menampilkan detail shipment.
     */
    public function show(string $id)
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'scenario',
            'originLocation',
            'destinationLocation',
            'shipmentItems',

            'trackingEvents' => function ($query) {
                $query->with('location')
                    ->orderBy('event_time', 'asc');
            },

            'shipmentExceptions' => function ($query) {
                $query->orderBy('reported_at', 'desc');
            },

            'shipmentRoutes' => function ($query) {
                $query->with([
                    'originLocation',
                    'destinationLocation',
                ])->orderBy('sequence', 'asc');
            },
        ])->findOrFail($id);

        $locations = Location::orderBy('country')
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        /*
         * DATA TRACKING UNTUK PETA.
         * Digunakan untuk menampilkan riwayat lokasi tracking.
         */
        $mapLocations = $shipment->trackingEvents
            ->filter(function ($event) {
                return $event->location
                    && is_numeric($event->location->latitude)
                    && is_numeric($event->location->longitude);
            })
            ->map(function ($event) {
                return [
                    'latitude' => (float) $event->location->latitude,
                    'longitude' => (float) $event->location->longitude,
                    'name' => $event->location->name,
                    'city' => $event->location->city,
                    'country' => $event->location->country,
                    'status' => $event->status,
                    'event_name' => $event->event_name,
                    'event_time' => $event->event_time
                        ? $event->event_time->format('d M Y, H:i')
                        : '-',
                ];
            })
            ->values();

        /*
         * DATA RUTE TERENCANA UNTUK PETA.
         * Digunakan untuk menampilkan rute dari shipment_routes.
         */
        $mapRoutes = $shipment->shipmentRoutes
            ->map(function ($route) {
                $origin = $route->originLocation;
                $destination = $route->destinationLocation;

                $originCoordinates = null;
                $destinationCoordinates = null;

                if (
                    $origin
                    && is_numeric($origin->latitude)
                    && is_numeric($origin->longitude)
                ) {
                    $originCoordinates = [
                        'latitude' => (float) $origin->latitude,
                        'longitude' => (float) $origin->longitude,
                        'name' => $origin->name,
                        'city' => $origin->city,
                        'country' => $origin->country,
                    ];
                }

                if (
                    $destination
                    && is_numeric($destination->latitude)
                    && is_numeric($destination->longitude)
                ) {
                    $destinationCoordinates = [
                        'latitude' => (float) $destination->latitude,
                        'longitude' => (float) $destination->longitude,
                        'name' => $destination->name,
                        'city' => $destination->city,
                        'country' => $destination->country,
                    ];
                }

                return [
                    'sequence' => $route->sequence,
                    'transport_mode' => $route->transport_mode,
                    'status' => $route->status,
                    'distance_km' => $route->distance_km,
                    'origin' => $originCoordinates,
                    'destination' => $destinationCoordinates,
                ];
            })
            ->values();

        /*
         * INFORMASI KETERLAMBATAN SHIPMENT.
         */
        $delayThreshold = $shipment->scenario
            ? (int) $shipment->scenario->delay_threshold_hours
            : null;

        $delayInfo = [
            'status' => 'UNKNOWN',
            'status_label' => 'Belum dapat dihitung',
            'delay_hours' => 0,
            'severity' => null,
            'severity_label' => null,
            'threshold_hours' => $delayThreshold,
            'threshold_exceeded' => false,
            'estimated_delivery' => $shipment->estimated_delivery,
            'reference_time' => null,
        ];

        if ($shipment->estimated_delivery) {
            $estimatedDelivery = Carbon::parse(
                $shipment->estimated_delivery
            );

            if (
                $shipment->status === 'DELIVERED'
                && $shipment->actual_delivery
            ) {
                $referenceTime = Carbon::parse(
                    $shipment->actual_delivery
                );
            } else {
                $referenceTime = now();
            }

            $timeDifference = $referenceTime->getTimestamp()
                - $estimatedDelivery->getTimestamp();

            if ($timeDifference < 0) {
                if (
                    $shipment->status === 'DELIVERED'
                    && $shipment->actual_delivery
                ) {
                    $delayInfo['status'] = 'EARLY';
                    $delayInfo['status_label'] = 'Dikirim lebih awal';
                } else {
                    $delayInfo['status'] = 'ON_SCHEDULE';
                    $delayInfo['status_label'] = 'Tepat jadwal';
                }
            } elseif ($timeDifference === 0) {
                $delayInfo['status'] = 'ON_TIME';
                $delayInfo['status_label'] = 'Tepat waktu';
            } else {
                $delayHours = round($timeDifference / 3600, 1);

                $delayInfo['status'] = 'DELAYED';
                $delayInfo['status_label'] = 'Terlambat';
                $delayInfo['delay_hours'] = $delayHours;

                if ($delayHours > 24) {
                    $delayInfo['severity'] = 'HIGH';
                    $delayInfo['severity_label'] = 'Tinggi';
                } elseif ($delayHours > 6) {
                    $delayInfo['severity'] = 'MEDIUM';
                    $delayInfo['severity_label'] = 'Sedang';
                } else {
                    $delayInfo['severity'] = 'LOW';
                    $delayInfo['severity_label'] = 'Rendah';
                }

                $delayInfo['threshold_exceeded'] =
                    $delayThreshold !== null
                    && $delayHours > $delayThreshold;
            }

            $delayInfo['reference_time'] = $referenceTime;
        }

        return view('shipments.show', compact(
            'shipment',
            'delayInfo',
            'locations',
            'mapLocations',
            'mapRoutes'
        ));
    }

    /**
     * Menampilkan form edit shipment.
     */
    public function edit(string $id)
    {
        $shipment = Shipment::with([
            'originLocation',
            'destinationLocation',
            'shipmentRoutes' => function ($query) {
                $query->orderBy('sequence', 'asc');
            },
            'shipmentRoutes.originLocation',
            'shipmentRoutes.destinationLocation',
        ])->findOrFail($id);

        $carriers = Carrier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $scenarios = ShipmentScenario::where('is_active', true)
            ->orderBy('code')
            ->get();

        $locations = Location::orderBy('country')
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return view('shipments.edit', compact(
            'shipment',
            'carriers',
            'customers',
            'scenarios',
            'locations'
        ));
    }

    /**
     * Memperbarui shipment.
     *
     * Rute dibuat ulang otomatis jika alamat atau prioritas moda berubah.
     */
    public function update(
        Request $request,
        string $id,
        GeoapifyService $geoapify,
        ShipmentRoutePlanner $routePlanner
    ) {
        $shipment = Shipment::with('shipmentRoutes')
            ->findOrFail($id);

        /*
         * VALIDASI DATA SHIPMENT.
         */
        $validated = $request->validate([
            'tracking_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shipments', 'tracking_number')
                    ->ignore($shipment->id),
            ],

            'shipment_name' => 'required|string|max:255',

            'customer_id' => [
                'required',
                Rule::exists('users', 'id')
                    ->where('role', 'customer'),
            ],

            'carrier_id' => [
                'nullable',
                Rule::exists('carriers', 'id')
                    ->where('is_active', true),
            ],

            'scenario_id' => [
                'required',
                Rule::exists('shipment_scenarios', 'id')
                    ->where('is_active', true),
            ],

            'transport_preference' => [
                'nullable',
                Rule::in(['AUTO', 'ROAD', 'SEA', 'AIR']),
            ],

            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:30',
            'sender_address' => 'required|string|max:2000',
            'sender_city' => 'required|string|max:255',
            'sender_country' => 'required|string|max:255',

            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:30',
            'recipient_address' => 'required|string|max:2000',
            'recipient_city' => 'required|string|max:255',
            'recipient_country' => 'required|string|max:255',

            'cargo_type' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',

            'expected_departure' => 'nullable|date',

            'estimated_delivery' => [
                'required',
                'date',
                'after_or_equal:expected_departure',
            ],

            'description' => 'nullable|string',
        ], [
            'transport_preference.in' =>
                'Prioritas transportasi tidak valid.',

            'estimated_delivery.after_or_equal' =>
                'Estimasi pengiriman harus sama atau setelah tanggal keberangkatan.',
        ]);

        $validated['transport_preference'] =
            $validated['transport_preference'] ?? 'AUTO';

        /*
         * INFORMASI ASAL DAN TUJUAN.
         */
        $validated['origin'] = $validated['sender_city']
            . ', ' . $validated['sender_country'];

        $validated['destination'] = $validated['recipient_city']
            . ', ' . $validated['recipient_country'];

        /*
         * DETEKSI PERUBAHAN ALAMAT PENGIRIM.
         */
        $senderAddressChanged = false;

        foreach ([
            'sender_address',
            'sender_city',
            'sender_country',
        ] as $field) {
            if (
                trim((string) $validated[$field])
                !== trim((string) $shipment->{$field})
            ) {
                $senderAddressChanged = true;
                break;
            }
        }

        /*
         * DETEKSI PERUBAHAN ALAMAT PENERIMA.
         */
        $recipientAddressChanged = false;

        foreach ([
            'recipient_address',
            'recipient_city',
            'recipient_country',
        ] as $field) {
            if (
                trim((string) $validated[$field])
                !== trim((string) $shipment->{$field})
            ) {
                $recipientAddressChanged = true;
                break;
            }
        }

        /*
         * DETEKSI PERUBAHAN PRIORITAS TRANSPORTASI.
         */
        $oldPreference = strtoupper(
            (string) ($shipment->transport_preference ?? 'AUTO')
        );

        $newPreference = strtoupper(
            (string) $validated['transport_preference']
        );

        $preferenceChanged = $newPreference !== $oldPreference;

        /*
         * DETEKSI PERUBAHAN JADWAL.
         */
        $normalizeDate = function ($value) {
            if (!$value) {
                return null;
            }

            return Carbon::parse($value)->format('Y-m-d H:i:s');
        };

        $scheduleChanged =
            $normalizeDate($validated['expected_departure'] ?? null)
                !== $normalizeDate($shipment->expected_departure)
            ||
            $normalizeDate($validated['estimated_delivery'] ?? null)
                !== $normalizeDate($shipment->estimated_delivery);

        /*
         * TENTUKAN APAKAH RUTE PERLU DIBUAT ULANG.
         */
        $routeNeedsRegeneration =
            $senderAddressChanged
            || $recipientAddressChanged
            || $preferenceChanged
            || $shipment->shipmentRoutes->isEmpty();

        /*
         * CEK STATUS RUTE SEBELUM MENGHAPUS ATAU MEMBUAT ULANG RUTE.
         */
        if ($routeNeedsRegeneration) {
            foreach ($shipment->shipmentRoutes as $route) {
                if (
                    $route->status !== 'PENDING'
                    || $route->actual_departure
                    || $route->actual_arrival
                ) {
                    throw ValidationException::withMessages([
                        'transport_preference' =>
                            'Rute tidak dapat dibuat ulang karena sudah memiliki aktivitas perjalanan. Rute yang sedang berjalan harus dipertahankan.',
                    ]);
                }
            }
        }

        /*
         * GEOCODING ULANG ALAMAT PENGIRIM JIKA BERUBAH.
         */
        if (
            $senderAddressChanged
            || is_null($shipment->sender_latitude)
            || is_null($shipment->sender_longitude)
        ) {
            $validated = array_merge(
                $validated,
                $this->geocodeShipmentAddress(
                    $geoapify,
                    $validated,
                    'sender'
                )
            );
        } else {
            $validated['sender_latitude'] =
                $shipment->sender_latitude;

            $validated['sender_longitude'] =
                $shipment->sender_longitude;
        }

        /*
         * GEOCODING ULANG ALAMAT PENERIMA JIKA BERUBAH.
         */
        if (
            $recipientAddressChanged
            || is_null($shipment->recipient_latitude)
            || is_null($shipment->recipient_longitude)
        ) {
            $validated = array_merge(
                $validated,
                $this->geocodeShipmentAddress(
                    $geoapify,
                    $validated,
                    'recipient'
                )
            );
        } else {
            $validated['recipient_latitude'] =
                $shipment->recipient_latitude;

            $validated['recipient_longitude'] =
                $shipment->recipient_longitude;
        }

        /*
         * SIMPAN PERUBAHAN DALAM TRANSAKSI.
         */
        DB::transaction(function () use (
            $shipment,
            $validated,
            $request,
            $routeNeedsRegeneration,
            $scheduleChanged,
            $routePlanner
        ) {
            $shipment = Shipment::with('shipmentRoutes')
                ->whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * SIMPAN DATA LAMA UNTUK AUDIT LOG.
             */
            $oldValues = $this->shipmentAuditData($shipment);

            $oldRoutes = $this->shipmentRouteAuditData($shipment);

            /*
             * UPDATE DATA SHIPMENT.
             */
            $shipment->update($validated);

            /*
             * BUAT ULANG RUTE JIKA ALAMAT ATAU PRIORITAS BERUBAH.
             */
            if ($routeNeedsRegeneration) {
                $shipment->shipmentRoutes()->delete();

                $shipment->refresh();

                $segments = $routePlanner->generate(
                    $shipment,
                    $shipment->transport_preference
                );

                foreach ($segments as $segment) {
                    $geometry = $segment['route_geometry'] ?? null;

                    if (is_string($geometry)) {
                        $geometry = json_decode($geometry, true);
                    }

                    ShipmentRoute::create([
                        'shipment_id' => $shipment->id,

                        'sequence' => $segment['sequence'],

                        'transport_mode' => $segment['transport_mode'],

                        'origin_location_id' =>
                            $segment['origin_location_id'],

                        'destination_location_id' =>
                            $segment['destination_location_id'],

                        'route_geometry' => $geometry,

                        'distance_km' => $segment['distance_km'],

                        'estimated_duration_minutes' =>
                            $segment['estimated_duration_minutes'],

                        'status' => 'PENDING',

                        'estimated_departure' =>
                            $shipment->expected_departure,

                        'estimated_arrival' =>
                            $shipment->estimated_delivery,
                    ]);
                }
            } elseif ($scheduleChanged) {
                /*
                 * JIKA HANYA JADWAL BERUBAH,
                 * PERBARUI ESTIMASI RUTE YANG MASIH PENDING.
                 */
                $shipment->shipmentRoutes()
                    ->where('status', 'PENDING')
                    ->whereNull('actual_departure')
                    ->whereNull('actual_arrival')
                    ->update([
                        'estimated_departure' =>
                            $shipment->expected_departure,

                        'estimated_arrival' =>
                            $shipment->estimated_delivery,

                        'updated_at' => now(),
                    ]);
            }

            /*
             * REFRESH DATA SETELAH PEMBARUAN RUTE.
             */
            $shipment->refresh();

            /*
             * AUDIT LOG SHIPMENT.
             */
            $this->writeAuditLog(
                action: 'UPDATE',
                tableName: 'shipments',
                recordId: $shipment->id,
                description: 'Memperbarui data shipment '
                    . $shipment->tracking_number,
                oldValues: $oldValues,
                newValues: $this->shipmentAuditData($shipment),
                request: $request
            );

            /*
             * AUDIT LOG RUTE JIKA RUTE DIBUAT ULANG
             * ATAU JADWAL RUTE DIPERBARUI.
             */
            if ($routeNeedsRegeneration || $scheduleChanged) {
                $this->writeAuditLog(
                    action: 'UPDATE',
                    tableName: 'shipment_routes',
                    recordId: $shipment->id,
                    description: $routeNeedsRegeneration
                        ? 'Membuat ulang rute otomatis shipment '
                            . $shipment->tracking_number
                        : 'Memperbarui estimasi jadwal rute shipment '
                            . $shipment->tracking_number,
                    oldValues: $oldRoutes,
                    newValues: $this->shipmentRouteAuditData(
                        $shipment->load('shipmentRoutes')
                    ),
                    request: $request
                );
            }
        });

        /*
         * REDIRECT SETELAH BERHASIL.
         */
        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with(
                'success',
                'Data shipment berhasil diperbarui dan informasi rute telah disesuaikan.'
            );
    }

    /**
     * Memperbarui status shipment dan mencatat tracking.
     */
    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'BOOKED',
                    'PICKED_UP',
                    'IN_TRANSIT',
                    'DELIVERED',
                ]),
            ],

            'location_id' => [
                'nullable',
                'integer',
                'exists:locations,id',
            ],

            'description' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $validated,
            $id,
            $request
        ) {
            $shipment = Shipment::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $allowedTransitions = [
                'CREATED' => ['BOOKED'],
                'BOOKED' => ['PICKED_UP'],
                'PICKED_UP' => ['IN_TRANSIT'],
                'IN_TRANSIT' => ['DELIVERED'],
            ];

            $nextStatuses = $allowedTransitions[$shipment->status] ?? [];

            if (!in_array($validated['status'], $nextStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' =>
                        'Perubahan status tidak diperbolehkan. Ikuti urutan perjalanan shipment.',
                ]);
            }

            $oldStatus = $shipment->status;
            $newStatus = $validated['status'];

            $statusLabels = [
                'CREATED' => 'Shipment Dibuat',
                'BOOKED' => 'Shipment Terdaftar',
                'PICKED_UP' => 'Barang Telah Dijemput',
                'IN_TRANSIT' => 'Barang Sedang Dalam Perjalanan',
                'DELIVERED' => 'Barang Telah Diterima',
            ];

            $shipment->status = $newStatus;

            if ($newStatus === 'DELIVERED') {
                $shipment->actual_delivery = now();
            }

            $shipment->save();

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $validated['location_id'] ?? null,
                'status' => $newStatus,
                'event_name' => 'Shipment ' . str_replace(
                    '_',
                    ' ',
                    $newStatus
                ),
                'description' => $validated['description']
                    ?? 'Status shipment diperbarui melalui sistem RM Trace.',
                'event_time' => now(),
                'source' => 'MANUAL',
            ]);

            $this->writeAuditLog(
                action: 'STATUS_UPDATE',
                tableName: 'shipments',
                recordId: $shipment->id,
                description: 'Status shipment '
                    . $shipment->tracking_number
                    . ' berubah dari '
                    . $oldStatus
                    . ' menjadi '
                    . $newStatus,
                oldValues: [
                    'status' => $oldStatus,
                ],
                newValues: [
                    'status' => $newStatus,
                    'location_id' => $validated['location_id'] ?? null,
                    'description' => $validated['description'] ?? null,
                ],
                request: $request
            );

            /*
             * NOTIFIKASI CUSTOMER.
             */
            if ($shipment->customer_id) {
                Notification::create([
                    'user_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                    'type' => 'SHIPMENT_STATUS',
                    'title' => 'Pembaruan Status Shipment',
                    'message' => 'Shipment dengan nomor tracking '
                        . $shipment->tracking_number
                        . ' telah diperbarui. Status terbaru: '
                        . ($statusLabels[$newStatus] ?? $newStatus)
                        . '.',
                    'read_at' => null,
                ]);
            }

            /*
             * NOTIFIKASI ADMIN DAN OPERATOR.
             */
            $this->notifyOperationalUsers(
                $shipment,
                'SHIPMENT_STATUS',
                'Pembaruan Status Shipment',
                'Shipment dengan nomor tracking '
                    . $shipment->tracking_number
                    . ' mengalami perubahan status menjadi '
                    . ($statusLabels[$newStatus] ?? $newStatus)
                    . '.'
            );
        });

        return redirect()
            ->route('shipments.show', $id)
            ->with(
                'success',
                'Status shipment berhasil diperbarui dan notifikasi berhasil dikirim kepada pengguna terkait.'
            );
    }

    /**
     * Mengubah alamat menjadi koordinat menggunakan Geoapify.
     */
    private function geocodeShipmentAddress(
        GeoapifyService $geoapify,
        array $validated,
        string $type
    ): array {
        $addressField = $type . '_address';
        $cityField = $type . '_city';
        $countryField = $type . '_country';

        try {
            $result = $geoapify->geocode(
                $validated[$addressField] ?? null,
                $validated[$cityField],
                $validated[$countryField]
            );

            return [
                $type . '_latitude' => $result['latitude'],
                $type . '_longitude' => $result['longitude'],
            ];
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([
                $addressField => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Notifikasi untuk Administrator dan Logistics Operator.
     *
     * Semua pengguna aktif dalam kedua role menerima notifikasi,
     * termasuk pengguna yang melakukan tindakan.
     */
    private function notifyOperationalUsers(
        Shipment $shipment,
        string $type,
        string $title,
        string $message
    ): void {
        $users = User::whereIn('role', [
            'admin',
            'logistics_operator',
        ])
            ->where('is_active', true)
            ->get();

        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'shipment_id' => $shipment->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'read_at' => null,
            ]);
        }
    }

    /**
     * Menghapus shipment.
     */
    public function destroy(string $id)
    {
        $shipment = Shipment::findOrFail($id);

        DB::transaction(function () use ($shipment) {
            $oldValues = $this->shipmentAuditData($shipment);

            $this->writeAuditLog(
                action: 'DELETE',
                tableName: 'shipments',
                recordId: $shipment->id,
                description: 'Menghapus shipment '
                    . $shipment->tracking_number,
                oldValues: $oldValues
            );

            $shipment->delete();
        });

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Shipment berhasil dihapus.');
    }

    /**
     * Data shipment untuk Audit Log.
     */
    private function shipmentAuditData(Shipment $shipment): array
    {
        return $shipment->only([
            'id',
            'tracking_number',
            'shipment_name',
            'customer_id',
            'carrier_id',
            'scenario_id',
            'status',
            'transport_preference',
            'sender_name',
            'sender_phone',
            'sender_address',
            'sender_city',
            'sender_country',
            'sender_latitude',
            'sender_longitude',
            'recipient_name',
            'recipient_phone',
            'recipient_address',
            'recipient_city',
            'recipient_country',
            'recipient_latitude',
            'recipient_longitude',
            'origin',
            'destination',
            'cargo_type',
            'weight',
            'volume',
            'expected_departure',
            'estimated_delivery',
            'actual_delivery',
            'description',
        ]);
    }

    /**
     * Data rute untuk Audit Log.
     */
    private function shipmentRouteAuditData(Shipment $shipment): array
    {
        return $shipment->shipmentRoutes()
            ->orderBy('sequence')
            ->get()
            ->map(function ($route) {
                return [
                    'id' => $route->id,
                    'sequence' => $route->sequence,
                    'transport_mode' => $route->transport_mode,
                    'origin_location_id' => $route->origin_location_id,
                    'destination_location_id' => $route->destination_location_id,
                    'status' => $route->status,
                    'estimated_departure' => $route->estimated_departure,
                    'actual_departure' => $route->actual_departure,
                    'estimated_arrival' => $route->estimated_arrival,
                    'actual_arrival' => $route->actual_arrival,
                    'distance_km' => $route->distance_km,
                    'estimated_duration_minutes' =>
                        $route->estimated_duration_minutes,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Menyimpan aktivitas ke tabel audit_logs.
     */
    private function writeAuditLog(
        string $action,
        string $tableName,
        ?int $recordId,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?Request $request = null
    ): void {
        $request = $request ?? request();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}
