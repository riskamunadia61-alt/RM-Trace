<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;

class OperatorDashboardController extends Controller
{
    public function index()
    {
        // Total seluruh pengiriman
        $totalShipments = Shipment::count();

        // Pengiriman yang sedang dalam perjalanan
        $inTransitShipments = Shipment::where('status', 'IN_TRANSIT')->count();

        // Pengiriman yang sudah sampai
        $deliveredShipments = Shipment::where('status', 'DELIVERED')->count();

        // Pengiriman yang terlambat
        $delayedShipments = Shipment::where('estimated_delivery', '<', now())
            ->whereNotIn('status', ['DELIVERED', 'CANCELLED'])
            ->count();

        // Pengiriman yang belum selesai dan sedang ditangani
        $activeShipments = Shipment::whereNotIn('status', [
            'DELIVERED',
            'CANCELLED',
        ])->count();

        // Pengecualian pengiriman yang masih terbuka
        $openExceptions = ShipmentException::where('status', 'OPEN')->count();

        // Persentase pengiriman tepat waktu
        $deliveredOnTime = Shipment::where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery')
            ->whereNotNull('estimated_delivery')
            ->whereColumn('actual_delivery', '<=', 'estimated_delivery')
            ->count();

        $deliveredWithSchedule = Shipment::where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery')
            ->whereNotNull('estimated_delivery')
            ->count();

        $onTimeDeliveryRate = $deliveredWithSchedule > 0
            ? round(($deliveredOnTime / $deliveredWithSchedule) * 100, 1)
            : 0;

        // Pengiriman terbaru
        $recentShipments = Shipment::with(['carrier'])
            ->latest()
            ->take(8)
            ->get();

        return view('operator.dashboard', compact(
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'activeShipments',
            'openExceptions',
            'onTimeDeliveryRate',
            'recentShipments'
        ));
    }
}
