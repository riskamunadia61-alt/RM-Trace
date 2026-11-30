<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentMapController extends Controller
{
    public function index(Request $request)
    {
        // Ambil shipment beserta seluruh relasi yang dibutuhkan.
        $query = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
            'trackingEvents.location',
            'shipmentRoutes.originLocation',
            'shipmentRoutes.destinationLocation',
        ]);

        // Filter status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter pencarian.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('shipment_name', 'like', "%{$search}%")
                    ->orWhere('origin', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        $shipments = $query->latest()->get();

        // Statistik.
        $totalShipments = $shipments->count();

        $inTransitShipments = $shipments
            ->where('status', 'IN_TRANSIT')
            ->count();

        $deliveredShipments = $shipments
            ->where('status', 'DELIVERED')
            ->count();

        // Penampung marker lokasi.
        $locations = [];

        // Rute berdasarkan tracking events lama.
        $mapRoutes = [];

        // Segmen rute dari tabel shipment_routes.
        $mapRouteSegments = [];

        // Validasi koordinat.
        $hasValidCoordinates = function ($location) {
            return $location
                && is_numeric($location->latitude)
                && is_numeric($location->longitude)
                && (float) $location->latitude >= -90
                && (float) $location->latitude <= 90
                && (float) $location->longitude >= -180
                && (float) $location->longitude <= 180;
        };

        // Menambahkan lokasi sebagai marker.
        $addLocation = function ($location, $shipment, $type, $event = null)
            use (&$locations, $hasValidCoordinates) {

            if (!$hasValidCoordinates($location)) {
                return null;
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
                ];
            }

            $locations[$locationId]['marker_types'][] = $type;

            // Ambil segmen rute yang melewati lokasi marker ini.
            $relatedRoutes = $shipment->shipmentRoutes
                ->filter(function ($route) use ($location) {
                    return (int) $route->origin_location_id === (int) $location->id
                        || (int) $route->destination_location_id === (int) $location->id;
                })
                ->map(function ($route) {
                    return [
                        'route_id' => $route->id,
                        'sequence' => $route->sequence,
                        'transport_mode' => strtoupper($route->transport_mode),
                        'status' => $route->status,

                        'origin_name' => $route->originLocation->name
                            ?? 'Belum ditentukan',

                        'origin_city' => $route->originLocation->city
                            ?? '-',

                        'origin_country' => $route->originLocation->country
                            ?? '-',

                        'destination_name' => $route->destinationLocation->name
                            ?? 'Belum ditentukan',

                        'destination_city' => $route->destinationLocation->city
                            ?? '-',

                        'destination_country' => $route->destinationLocation->country
                            ?? '-',

                        'estimated_departure' =>
                            $route->estimated_departure?->format('d M Y, H:i'),

                        'actual_departure' =>
                            $route->actual_departure?->format('d M Y, H:i'),

                        'estimated_arrival' =>
                            $route->estimated_arrival?->format('d M Y, H:i'),

                        'actual_arrival' =>
                            $route->actual_arrival?->format('d M Y, H:i'),

                        'distance_km' => $route->distance_km,

                        'estimated_duration_minutes' =>
                            $route->estimated_duration_minutes,
                    ];
                })
                ->values()
                ->all();

            // Informasi shipment dan jadwal rute untuk popup marker.
            $locations[$locationId]['shipments'][$shipment->id] = [
                'tracking_number' => $shipment->tracking_number,
                'shipment_name' => $shipment->shipment_name,
                'status' => $shipment->status,
                'carrier' => $shipment->carrier->name ?? 'Not Assigned',

                // Informasi jadwal segmen rute terkait lokasi.
                'related_routes' => $relatedRoutes,
            ];

            if ($event) {
                $locations[$locationId]['latest_event'] = $event->event_name;
                $locations[$locationId]['latest_status'] = $event->status;

                $locations[$locationId]['latest_event_time'] =
                    $event->event_time
                        ? $event->event_time->format('d M Y, H:i')
                        : '-';
            }

            return [
                'location_id' => $location->id,
                'location_name' => $location->name,
                'city' => $location->city,
                'country' => $location->country,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'point_type' => $type,
                'event_name' => $event->event_name ?? ucfirst($type),
                'status' => $event->status ?? $shipment->status,
                'event_time' => $event && $event->event_time
                    ? $event->event_time->format('d M Y, H:i')
                    : '-',
            ];
        };

        // Memproses setiap shipment.
        foreach ($shipments as $shipment) {
            $points = [];

            // Lokasi asal.
            if ($shipment->originLocation) {
                $point = $addLocation(
                    $shipment->originLocation,
                    $shipment,
                    'origin'
                );

                if ($point) {
                    $points[] = $point;
                }
            }

            // Tracking events berdasarkan waktu.
            $trackingEvents = $shipment->trackingEvents
                ->sortBy('event_time')
                ->values();

            foreach ($trackingEvents as $event) {
                if (!$event->location) {
                    continue;
                }

                $point = $addLocation(
                    $event->location,
                    $shipment,
                    'tracking',
                    $event
                );

                if ($point) {
                    $points[] = $point;
                }
            }

            // Lokasi tujuan.
            if ($shipment->destinationLocation) {
                $point = $addLocation(
                    $shipment->destinationLocation,
                    $shipment,
                    'destination'
                );

                if ($point) {
                    $points[] = $point;
                }
            }

            // Hilangkan titik koordinat berulang.
            $points = collect($points)
                ->unique(function ($point) {
                    return $point['latitude'] . ',' . $point['longitude'];
                })
                ->values();

            // Rute tracking lama.
            if ($points->count() >= 2) {
                $mapRoutes[] = [
                    'shipment_id' => $shipment->id,
                    'tracking_number' => $shipment->tracking_number,
                    'shipment_name' => $shipment->shipment_name,
                    'status' => $shipment->status,
                    'carrier' => $shipment->carrier->name ?? 'Not Assigned',
                    'origin' => $shipment->origin,
                    'destination' => $shipment->destination,
                    'points' => $points->all(),
                ];
            }

            // ==========================================
            // SEGMENTASI RUTE ROAD, SEA, DAN AIR
            // ==========================================

            foreach ($shipment->shipmentRoutes as $route) {
                $originLocation = $route->originLocation;
                $destinationLocation = $route->destinationLocation;

                // Kedua lokasi harus memiliki koordinat valid.
                if (
                    !$hasValidCoordinates($originLocation)
                    || !$hasValidCoordinates($destinationLocation)
                ) {
                    continue;
                }

                // Pastikan kedua lokasi juga masuk daftar marker.
                $addLocation(
                    $originLocation,
                    $shipment,
                    'route'
                );

                $addLocation(
                    $destinationLocation,
                    $shipment,
                    'route'
                );

                $fallbackCoordinates = [
                    [
                        'latitude' => (float) $originLocation->latitude,
                        'longitude' => (float) $originLocation->longitude,
                    ],
                    [
                        'latitude' => (float) $destinationLocation->latitude,
                        'longitude' => (float) $destinationLocation->longitude,
                    ],
                ];

                // Ambil geometry jika tersedia.
                $geometry = $route->route_geometry;
                $geometryCoordinates = [];

                if (is_string($geometry)) {
                    $decoded = json_decode($geometry, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        $geometry = $decoded;
                    }
                }

                if (is_array($geometry)) {
                    $rawCoordinates = $geometry['coordinates']
                        ?? $geometry;

                    if (is_array($rawCoordinates)) {
                        foreach ($rawCoordinates as $coordinate) {
                            if (
                                !is_array($coordinate)
                                || !isset($coordinate[0], $coordinate[1])
                                || !is_numeric($coordinate[0])
                                || !is_numeric($coordinate[1])
                            ) {
                                continue;
                            }

                            // GeoJSON menggunakan urutan longitude, latitude.
                            $longitude = (float) $coordinate[0];
                            $latitude = (float) $coordinate[1];

                            if (
                                $latitude >= -90
                                && $latitude <= 90
                                && $longitude >= -180
                                && $longitude <= 180
                            ) {
                                $geometryCoordinates[] = [
                                    'latitude' => $latitude,
                                    'longitude' => $longitude,
                                ];
                            }
                        }
                    }
                }

                $hasGeometry = count($geometryCoordinates) >= 2;

                $mapRouteSegments[] = [
                    'route_id' => $route->id,
                    'shipment_id' => $shipment->id,
                    'tracking_number' => $shipment->tracking_number,
                    'shipment_name' => $shipment->shipment_name,
                    'shipment_status' => $shipment->status,
                    'carrier' => $shipment->carrier->name ?? 'Not Assigned',

                    'sequence' => $route->sequence,
                    'transport_mode' => strtoupper($route->transport_mode),
                    'status' => $route->status,

                    'origin' => [
                        'name' => $originLocation->name,
                        'city' => $originLocation->city,
                        'country' => $originLocation->country,
                        'latitude' => (float) $originLocation->latitude,
                        'longitude' => (float) $originLocation->longitude,
                    ],

                    'destination' => [
                        'name' => $destinationLocation->name,
                        'city' => $destinationLocation->city,
                        'country' => $destinationLocation->country,
                        'latitude' => (float) $destinationLocation->latitude,
                        'longitude' => (float) $destinationLocation->longitude,
                    ],

                    'geometry' => $hasGeometry
                        ? $geometryCoordinates
                        : null,

                    'fallback_coordinates' => $fallbackCoordinates,

                    'route_source' => $hasGeometry
                        ? 'STORED_GEOMETRY'
                        : 'STRAIGHT_LINE_FALLBACK',

                    'distance_km' => $route->distance_km,

                    'estimated_duration_minutes' =>
                        $route->estimated_duration_minutes,

                    'estimated_departure' =>
                        $route->estimated_departure?->format('d M Y, H:i'),

                    'actual_departure' =>
                        $route->actual_departure?->format('d M Y, H:i'),

                    'estimated_arrival' =>
                        $route->estimated_arrival?->format('d M Y, H:i'),

                    'actual_arrival' =>
                        $route->actual_arrival?->format('d M Y, H:i'),
                ];
            }
        }

        // Rapikan marker.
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
        }

        unset($location);

        $mapLocations = array_values($locations);

        $totalMappedLocations = count($mapLocations);

        return view('shipment-map.index', compact(
            'shipments',
            'mapLocations',
            'mapRoutes',
            'mapRouteSegments',
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'totalMappedLocations'
        ));
    }
}
