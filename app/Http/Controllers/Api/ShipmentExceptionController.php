<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShipmentException;
use Illuminate\Http\Request;

class ShipmentExceptionController extends Controller
{
    /**
     * Menampilkan daftar shipment exception.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = ShipmentException::with('shipment');

        // Customer hanya dapat melihat exception shipment miliknya.
        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($shipmentQuery) use ($user) {
                $shipmentQuery->where('customer_id', $user->id);
            });
        }

        $exceptions = $query
            ->latest('reported_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar shipment exception berhasil diambil.',
            'data' => $exceptions,
        ]);
    }

    /**
     * Menampilkan detail shipment exception.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $query = ShipmentException::with('shipment');

        // Customer hanya dapat melihat exception miliknya.
        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($shipmentQuery) use ($user) {
                $shipmentQuery->where('customer_id', $user->id);
            });
        }

        $exception = $query->find($id);

        if (!$exception) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment exception tidak ditemukan atau Anda tidak memiliki akses.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail shipment exception berhasil diambil.',
            'data' => $exception,
        ]);
    }
}
