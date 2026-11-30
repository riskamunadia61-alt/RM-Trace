<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    /**
     * Menampilkan daftar shipment.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
        ]);

        // Customer hanya dapat melihat shipment miliknya.
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar shipment berhasil diambil.',
            'data' => $shipments,
        ]);
    }

    /**
     * Menampilkan detail satu shipment.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $query = Shipment::with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'shipmentItems',
            'trackingEvents.location',
            'shipmentExceptions',
            'shipmentRoutes.originLocation',
            'shipmentRoutes.destinationLocation',
        ]);

        // Customer hanya boleh melihat shipment miliknya.
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipment = $query->find($id);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment tidak ditemukan atau Anda tidak memiliki akses.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail shipment berhasil diambil.',
            'data' => $shipment,
        ]);
    }
}
