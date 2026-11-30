<?php

namespace App\Http\Controllers;

use App\Models\TrackingEvent;
use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Menampilkan Tracking Activity dan Route & Journey.
     */
    public function index(Request $request)
    {
        // ==========================================
        // 1. TRACKING ACTIVITY
        // ==========================================

        $query = TrackingEvent::with([
            'shipment.customer',
            'shipment.carrier',
            'location',
        ]);

        // Pencarian nomor tracking atau nama shipment.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('shipment', function ($shipmentQuery) use ($search) {
                $shipmentQuery
                    ->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('shipment_name', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status aktivitas.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Urutkan aktivitas terbaru.
        $trackingEvents = $query
            ->latest('event_time')
            ->paginate(15)
            ->withQueryString();


        // ==========================================
        // 2. TRACKING STATISTICS
        // ==========================================

        $totalEvents = TrackingEvent::count();

        $createdEvents = TrackingEvent::where('status', 'CREATED')->count();

        $bookedEvents = TrackingEvent::where('status', 'BOOKED')->count();

        $pickedUpEvents = TrackingEvent::where('status', 'PICKED_UP')->count();

        $inTransitEvents = TrackingEvent::where('status', 'IN_TRANSIT')->count();

        $deliveredEvents = TrackingEvent::where('status', 'DELIVERED')->count();


        // ==========================================
        // 3. ROUTE & JOURNEY
        // ==========================================

        $routeQuery = Shipment::with([
            'customer',
            'carrier',
            'shipmentRoutes.originLocation',
            'shipmentRoutes.destinationLocation',
        ])
            ->whereHas('shipmentRoutes');

        // Pencarian rute menggunakan nomor tracking
        // atau nama shipment yang sama.
        if ($request->filled('search')) {
            $search = $request->search;

            $routeQuery->where(function ($shipmentQuery) use ($search) {
                $shipmentQuery
                    ->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('shipment_name', 'like', "%{$search}%");
            });
        }

        // Menampilkan shipment yang mempunyai segmen perjalanan.
        $routeShipments = $routeQuery
            ->latest()
            ->paginate(10, ['*'], 'routes_page')
            ->withQueryString();


        // ==========================================
        // 4. ROUTE STATISTICS
        // ==========================================

        $totalRouteShipments = Shipment::whereHas('shipmentRoutes')
            ->count();

        $totalRouteSegments = \App\Models\ShipmentRoute::count();

        $pendingRouteSegments = \App\Models\ShipmentRoute::where(
            'status',
            'PENDING'
        )->count();

        $inTransitRouteSegments = \App\Models\ShipmentRoute::where(
            'status',
            'IN_TRANSIT'
        )->count();

        $completedRouteSegments = \App\Models\ShipmentRoute::where(
            'status',
            'COMPLETED'
        )->count();


        // ==========================================
        // 5. KIRIM DATA KE HALAMAN TRACKING
        // ==========================================

        return view('tracking.index', compact(
            'trackingEvents',

            // Tracking statistics
            'totalEvents',
            'createdEvents',
            'bookedEvents',
            'pickedUpEvents',
            'inTransitEvents',
            'deliveredEvents',

            // Route & Journey
            'routeShipments',

            // Route statistics
            'totalRouteShipments',
            'totalRouteSegments',
            'pendingRouteSegments',
            'inTransitRouteSegments',
            'completedRouteSegments'
        ));
    }
}
