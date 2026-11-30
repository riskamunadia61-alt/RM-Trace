<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    /**
     * Menampilkan daftar carrier.
     */
    public function index(Request $request)
    {
        $carriers = Carrier::query()
            ->when(
                $request->user()->isCustomer(),
                function ($query) {
                    $query->where('is_active', true);
                }
            )
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar carrier berhasil diambil.',
            'data' => $carriers,
        ]);
    }

    /**
     * Menampilkan detail carrier.
     */
    public function show(Request $request, $id)
    {
        $query = Carrier::query();

        // Customer hanya dapat melihat carrier aktif.
        if ($request->user()->isCustomer()) {
            $query->where('is_active', true);
        }

        $carrier = $query->find($id);

        if (!$carrier) {
            return response()->json([
                'success' => false,
                'message' => 'Carrier tidak ditemukan atau tidak tersedia.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail carrier berhasil diambil.',
            'data' => $carrier,
        ]);
    }
}
