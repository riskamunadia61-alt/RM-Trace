<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $customerId = Auth::id();

        // Hanya mengambil shipment milik customer yang login.
        $shipments = Shipment::where('customer_id', $customerId);

        // Statistik shipment.
        $totalShipments = (clone $shipments)->count();

        $inTransitShipments = (clone $shipments)
            ->where('status', 'IN_TRANSIT')
            ->count();

        $deliveredShipments = (clone $shipments)
            ->where('status', 'DELIVERED')
            ->count();

        $delayedShipments = (clone $shipments)
            ->whereNotNull('estimated_delivery')
            ->where('estimated_delivery', '<', now())
            ->where('status', '!=', 'DELIVERED')
            ->count();

        // Shipment terbaru.
        $recentShipments = (clone $shipments)
            ->with([
                'carrier',
                'originLocation',
                'destinationLocation',
            ])
            ->latest()
            ->take(5)
            ->get();

        // Shipment untuk peta.
        // Riwayat yang tidak memiliki lokasi atau koordinat
        // tidak dimasukkan sebagai titik perjalanan.
        $mapShipments = (clone $shipments)
            ->with([
                'originLocation',
                'destinationLocation',
                'trackingEvents' => function ($query) {
                    $query
                        ->whereHas('location', function ($locationQuery) {
                            $locationQuery
                                ->whereNotNull('latitude')
                                ->whereNotNull('longitude');
                        })
                        ->with('location')
                        ->orderBy('event_time', 'asc');
                },
            ])
            ->whereIn('status', [
                'BOOKED',
                'PICKED_UP',
                'IN_TRANSIT',
            ])
            ->latest()
            ->take(10)
            ->get();

        // Notifikasi terbaru milik customer.
        $recentNotifications = Auth::user()
            ->shipmentNotifications()
            ->with('shipment')
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'recentShipments',
            'mapShipments',
            'recentNotifications'
        ));
    }
}
