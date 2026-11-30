<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. RINGKASAN SHIPMENT
        // ==========================================

        $totalShipments = Shipment::count();

        $inTransitShipments = Shipment::where('status', 'IN_TRANSIT')
            ->count();

        $deliveredShipments = Shipment::where('status', 'DELIVERED')
            ->count();

        $delayedShipments = Shipment::whereNotNull('estimated_delivery')
            ->where('estimated_delivery', '<', now())
            ->whereNotIn('status', ['DELIVERED', 'CANCELLED'])
            ->count();

        $openExceptions = ShipmentException::where('status', 'OPEN')
            ->count();

        $activeExceptions = $openExceptions;

        $onTimeDeliveryRate = $deliveredShipments > 0
            ? round(
                Shipment::where('status', 'DELIVERED')
                    ->whereNotNull('actual_delivery')
                    ->whereNotNull('estimated_delivery')
                    ->whereColumn(
                        'actual_delivery',
                        '<=',
                        'estimated_delivery'
                    )
                    ->count() / $deliveredShipments * 100,
                2
            )
            : 0;


        // ==========================================
        // 2. SHIPMENT BERDASARKAN STATUS
        // ==========================================

        $shipmentsByStatus = Shipment::select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->orderBy('status')
            ->pluck('total', 'status');

        $statusLabels = $shipmentsByStatus->keys()
            ->map(function ($status) {
                return ucwords(
                    strtolower(str_replace('_', ' ', $status))
                );
            })
            ->values()
            ->all();

        $statusCounts = $shipmentsByStatus->values()
            ->map(fn ($total) => (int) $total)
            ->all();


        // ==========================================
        // 3. SHIPMENT BERDASARKAN CARRIER
        // ==========================================

        $shipmentsByCarrier = Shipment::join(
                'carriers',
                'shipments.carrier_id',
                '=',
                'carriers.id'
            )
            ->select(
                'carriers.name',
                DB::raw('COUNT(shipments.id) as total')
            )
            ->groupBy('carriers.id', 'carriers.name')
            ->orderBy('carriers.name')
            ->pluck('total', 'name');

        $carrierLabels = $shipmentsByCarrier->keys()
            ->values()
            ->all();

        $carrierCounts = $shipmentsByCarrier->values()
            ->map(fn ($total) => (int) $total)
            ->all();


        // ==========================================
        // 3A. SHIPMENT PER CARRIER BERDASARKAN STATUS
        // UNTUK STACKED BAR CHART
        // ==========================================

        $carrierShipmentRows = Shipment::join(
                'carriers',
                'shipments.carrier_id',
                '=',
                'carriers.id'
            )
            ->select(
                'carriers.name as carrier_name',
                'shipments.status',
                'shipments.estimated_delivery'
            )
            ->get();

        // Kategori status dan warna grafik.
        $chartStatusConfig = [
            'Booked' => [
                'color' => '#3B82F6',
            ],
            'In Transit' => [
                'color' => '#0D9488',
            ],
            'Delivered' => [
                'color' => '#16A34A',
            ],
            'Delayed' => [
                'color' => '#DC2626',
            ],
            'Cancelled' => [
                'color' => '#64748B',
            ],
        ];

        // Siapkan nilai awal setiap carrier.
        $carrierStatusTotals = [];

        foreach ($carrierLabels as $carrierName) {
            foreach ($chartStatusConfig as $statusName => $config) {
                $carrierStatusTotals[$carrierName][$statusName] = 0;
            }
        }

        // Gunakan waktu saat ini sebagai acuan keterlambatan.
        $currentTime = now();

        // Kelompokkan shipment berdasarkan carrier dan status.
        foreach ($carrierShipmentRows as $row) {

            $carrierName = $row->carrier_name;
            $status = strtoupper($row->status);

            // Periksa apakah shipment terlambat.
            $isDelayed = !empty($row->estimated_delivery)
                && Carbon::parse($row->estimated_delivery)->lt($currentTime)
                && !in_array($status, ['DELIVERED', 'CANCELLED']);

            if ($isDelayed) {
                $category = 'Delayed';
            } else {
                $category = match ($status) {
                    'CREATED', 'BOOKED' => 'Booked',
                    'PICKED_UP', 'IN_TRANSIT' => 'In Transit',
                    'DELIVERED' => 'Delivered',
                    'CANCELLED' => 'Cancelled',
                    default => null,
                };
            }

            if (
                $category !== null &&
                isset($carrierStatusTotals[$carrierName][$category])
            ) {
                $carrierStatusTotals[$carrierName][$category]++;
            }
        }

        // Susun dataset sesuai format Chart.js.
        $carrierStatusDatasets = [];

        foreach ($chartStatusConfig as $statusName => $config) {

            $data = [];

            foreach ($carrierLabels as $carrierName) {
                $data[] = (int) (
                    $carrierStatusTotals[$carrierName][$statusName] ?? 0
                );
            }

            $carrierStatusDatasets[] = [
                'label' => $statusName,
                'data' => $data,
                'backgroundColor' => $config['color'],
                'borderRadius' => 5,
                'borderSkipped' => false,
                'stack' => 'shipment-status',
            ];
        }


        // ==========================================
        // 4. SHIPMENT TERBARU
        // ==========================================

        $recentShipments = Shipment::with('carrier')
            ->latest()
            ->take(5)
            ->get();


        // ==========================================
        // 5. DATA SHIPMENT UNTUK PETA
        // ==========================================

        $shipmentsForMap = Shipment::with([
                'carrier',
                'originLocation',
                'destinationLocation',
                'trackingEvents.location',
                'shipmentRoutes.originLocation',
                'shipmentRoutes.destinationLocation',
            ])
            ->latest()
            ->get();


        // ==========================================
        // 6. VALIDASI KOORDINAT
        // ==========================================

        $hasValidCoordinates = function ($location) {

            if (!$location) {
                return false;
            }

            if (
                !is_numeric($location->latitude) ||
                !is_numeric($location->longitude)
            ) {
                return false;
            }

            $latitude = (float) $location->latitude;
            $longitude = (float) $location->longitude;

            return $latitude >= -90
                && $latitude <= 90
                && $longitude >= -180
                && $longitude <= 180;
        };


        // ==========================================
        // 7. PENAMPUNG MARKER LOKASI
        // ==========================================

        $locations = [];


        // ==========================================
        // 8. FUNGSI MENAMBAHKAN MARKER
        // ==========================================

        $addLocation = function (
            $location,
            $shipment,
            $type,
            $event = null
        ) use (&$locations, $hasValidCoordinates) {

            if (!$hasValidCoordinates($location)) {
                return;
            }

            $locationId = $location->id;

            if (!isset($locations[$locationId])) {

                $locations[$locationId] = [
                    'id' => $location->id,
                    'name' => $location->name,
                    'city' => $location->city,
                    'country' => $location->country,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'location_type' => $location->location_type,
                    'marker_types' => [],
                    'shipment_count' => 0,
                    'shipments' => [],
                    'latest_event' => null,
                    'latest_status' => null,
                    'latest_event_time' => '-',
                    '_latest_timestamp' => null,
                ];
            }

            $locations[$locationId]['marker_types'][] = $type;

            $locations[$locationId]['shipments'][$shipment->id] = [
                'tracking_number' => $shipment->tracking_number,
                'shipment_name' => $shipment->shipment_name,
                'status' => $shipment->status,
                'carrier' => $shipment->carrier->name ?? 'Not Assigned',
            ];

            if ($event && $event->event_time) {

                $eventTimestamp = $event->event_time->getTimestamp();

                $currentTimestamp =
                    $locations[$locationId]['_latest_timestamp'];

                if (
                    $currentTimestamp === null ||
                    $eventTimestamp > $currentTimestamp
                ) {
                    $locations[$locationId]['latest_event'] =
                        $event->event_name;

                    $locations[$locationId]['latest_status'] =
                        $event->status;

                    $locations[$locationId]['latest_event_time'] =
                        $event->event_time->format('d M Y, H:i');

                    $locations[$locationId]['_latest_timestamp'] =
                        $eventTimestamp;
                }
            }
        };


        // ==========================================
        // 9. PENAMPUNG RUTE SHIPMENT
        // ==========================================

        $mapRoutes = [];


        // ==========================================
        // 10. PROSES SETIAP SHIPMENT
        // ==========================================

        foreach ($shipmentsForMap as $shipment) {

            $points = [];
            $segments = [];


            // --------------------------------------
            // A. LOKASI ASAL SHIPMENT
            // --------------------------------------

            if ($shipment->originLocation) {

                $origin = $shipment->originLocation;

                $addLocation($origin, $shipment, 'origin');

                if ($hasValidCoordinates($origin)) {

                    $points[] = [
                        'location_id' => $origin->id,
                        'location_name' => $origin->name,
                        'city' => $origin->city,
                        'country' => $origin->country,
                        'latitude' => (float) $origin->latitude,
                        'longitude' => (float) $origin->longitude,
                        'point_type' => 'origin',
                        'event_name' => 'Shipment Origin',
                        'status' => $shipment->status,
                        'event_time' => '-',
                    ];
                }
            }


            // --------------------------------------
            // B. TRACKING EVENTS
            // --------------------------------------

            $trackingEvents = $shipment->trackingEvents
                ->sortBy(function ($event) {
                    return $event->event_time
                        ? $event->event_time->getTimestamp()
                        : PHP_INT_MAX;
                })
                ->values();

            foreach ($trackingEvents as $event) {

                $location = $event->location;

                if (!$hasValidCoordinates($location)) {
                    continue;
                }

                $addLocation(
                    $location,
                    $shipment,
                    'tracking',
                    $event
                );

                $points[] = [
                    'location_id' => $location->id,
                    'location_name' => $location->name,
                    'city' => $location->city,
                    'country' => $location->country,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'point_type' => 'tracking',
                    'event_name' => $event->event_name,
                    'status' => $event->status,
                    'event_time' => $event->event_time
                        ? $event->event_time->format('d M Y, H:i')
                        : '-',
                ];
            }


            // --------------------------------------
            // C. LOKASI TUJUAN SHIPMENT
            // --------------------------------------

            if ($shipment->destinationLocation) {

                $destination = $shipment->destinationLocation;

                $addLocation(
                    $destination,
                    $shipment,
                    'destination'
                );

                if ($hasValidCoordinates($destination)) {

                    $points[] = [
                        'location_id' => $destination->id,
                        'location_name' => $destination->name,
                        'city' => $destination->city,
                        'country' => $destination->country,
                        'latitude' => (float) $destination->latitude,
                        'longitude' => (float) $destination->longitude,
                        'point_type' => 'destination',
                        'event_name' => 'Shipment Destination',
                        'status' => $shipment->status,
                        'event_time' => '-',
                    ];
                }
            }


            // ======================================
            // 11. PROSES SEGMEN RUTE MULTIMODA
            // ======================================

            foreach ($shipment->shipmentRoutes as $route) {

                $origin = $route->originLocation;
                $destination = $route->destinationLocation;

                if (
                    !$hasValidCoordinates($origin) ||
                    !$hasValidCoordinates($destination)
                ) {
                    continue;
                }

                // Tambahkan marker lokasi segmen.
                $addLocation($origin, $shipment, 'route');

                $addLocation($destination, $shipment, 'route');


                // Koordinat fallback Leaflet:
                // [latitude, longitude].

                $fallbackCoordinates = [
                    [
                        (float) $origin->latitude,
                        (float) $origin->longitude,
                    ],
                    [
                        (float) $destination->latitude,
                        (float) $destination->longitude,
                    ],
                ];


                // Geometri tersimpan menggunakan GeoJSON:
                // [longitude, latitude].

                $geometry = $route->route_geometry;

                $validGeometry = null;

                if (
                    is_array($geometry) &&
                    ($geometry['type'] ?? null) === 'LineString' &&
                    isset($geometry['coordinates']) &&
                    is_array($geometry['coordinates'])
                ) {

                    $coordinates = [];

                    foreach ($geometry['coordinates'] as $coordinate) {

                        if (
                            !is_array($coordinate) ||
                            !isset($coordinate[0], $coordinate[1]) ||
                            !is_numeric($coordinate[0]) ||
                            !is_numeric($coordinate[1])
                        ) {
                            continue;
                        }

                        $longitude = (float) $coordinate[0];
                        $latitude = (float) $coordinate[1];

                        if (
                            $latitude < -90 ||
                            $latitude > 90 ||
                            $longitude < -180 ||
                            $longitude > 180
                        ) {
                            continue;
                        }

                        // Ubah urutan menjadi [latitude, longitude].
                        $coordinates[] = [
                            $latitude,
                            $longitude,
                        ];
                    }

                    if (count($coordinates) >= 2) {
                        $validGeometry = $coordinates;
                    }
                }


                $segments[] = [

                    'route_id' => $route->id,

                    'sequence' => $route->sequence,

                    'transport_mode' => $route->transport_mode,

                    'status' => $route->status,

                    'origin' => [
                        'id' => $origin->id,
                        'name' => $origin->name,
                        'latitude' => (float) $origin->latitude,
                        'longitude' => (float) $origin->longitude,
                    ],

                    'destination' => [
                        'id' => $destination->id,
                        'name' => $destination->name,
                        'latitude' => (float) $destination->latitude,
                        'longitude' => (float) $destination->longitude,
                    ],

                    'geometry' => $validGeometry,

                    'fallback_coordinates' => $fallbackCoordinates,

                    'route_source' => $validGeometry
                        ? 'stored_geometry'
                        : 'straight_line_fallback',

                    'distance_km' => $route->distance_km,

                    'estimated_duration_minutes' =>
                        $route->estimated_duration_minutes,
                ];
            }


            // ======================================
            // 12. HAPUS TITIK BERURUTAN YANG SAMA
            // ======================================

            $previousCoordinate = null;

            $cleanPoints = collect($points)
                ->reject(function ($point) use (&$previousCoordinate) {

                    $coordinate = $point['latitude']
                        . ','
                        . $point['longitude'];

                    if ($previousCoordinate === $coordinate) {
                        return true;
                    }

                    $previousCoordinate = $coordinate;

                    return false;
                })
                ->values();


            // ======================================
            // 13. SIMPAN DATA RUTE UNTUK PETA
            // ======================================

            if (
                count($segments) > 0 ||
                $cleanPoints->count() >= 2
            ) {

                $mapRoutes[] = [

                    'shipment_id' => $shipment->id,

                    'tracking_number' => $shipment->tracking_number,

                    'shipment_name' => $shipment->shipment_name,

                    'status' => $shipment->status,

                    'carrier' => $shipment->carrier->name
                        ?? 'Not Assigned',

                    'origin' => $shipment->origin,

                    'destination' => $shipment->destination,

                    // Rute dari shipment_routes.
                    'segments' => $segments,

                    // Fallback untuk shipment lama.
                    'points' => $cleanPoints->all(),

                    'has_route' => true,

                    'route_source' => count($segments) > 0
                        ? 'shipment_routes'
                        : 'tracking_event_fallback',
                ];
            }
        }


        // ==========================================
        // 14. RAPATKAN DATA MARKER
        // ==========================================

        foreach ($locations as &$location) {

            $location['marker_types'] = array_values(
                array_unique($location['marker_types'])
            );

            $location['shipments'] = array_values(
                $location['shipments']
            );

            $location['shipment_count'] = count(
                $location['shipments']
            );

            unset($location['_latest_timestamp']);
        }

        unset($location);

        $mapLocations = array_values($locations);

        // Nama ini digunakan oleh JavaScript Blade.
        $mapMarkers = $mapLocations;


        // ==========================================
        // 15. KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('dashboard', compact(

            // Ringkasan.
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'openExceptions',
            'activeExceptions',
            'onTimeDeliveryRate',

            // Grafik.
            'shipmentsByStatus',
            'shipmentsByCarrier',
            'statusLabels',
            'statusCounts',
            'carrierLabels',
            'carrierCounts',
            'carrierStatusDatasets',

            // Daftar shipment.
            'recentShipments',

            // Peta.
            'mapLocations',
            'mapMarkers',
            'mapRoutes'
        ));
    }
}
