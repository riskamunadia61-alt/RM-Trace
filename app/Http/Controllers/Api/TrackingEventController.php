<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;

class TrackingEventController extends Controller
{
    /**
     * Menampilkan seluruh riwayat tracking.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = TrackingEvent::with([
            'shipment',
            'location',
        ]);

        // Customer hanya dapat melihat tracking shipment miliknya.
        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($shipmentQuery) use ($user) {
                $shipmentQuery->where('customer_id', $user->id);
            });
        }

        $trackingEvents = $query
            ->latest('event_time')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat tracking berhasil diambil.',
            'data' => $trackingEvents,
        ]);
    }

    /**
     * Menampilkan riwayat tracking berdasarkan shipment.
     */
    public function byShipment(Request $request, $shipmentId)
    {
        $user = $request->user();

        // Pastikan shipment tersedia dan dapat diakses pengguna.
        $shipmentQuery = \App\Models\Shipment::query();

        if ($user->isCustomer()) {
            $shipmentQuery->where('customer_id', $user->id);
        }

        $shipment = $shipmentQuery->find($shipmentId);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment tidak ditemukan atau Anda tidak memiliki akses.',
            ], 404);
        }

        $trackingEvents = TrackingEvent::with('location')
            ->where('shipment_id', $shipmentId)
            ->orderBy('event_time')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat tracking shipment berhasil diambil.',
            'data' => $trackingEvents,
        ]);
    }
}
