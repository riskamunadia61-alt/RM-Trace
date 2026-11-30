<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentRouteController extends Controller
{
    /**
     * Memperbarui jadwal dan status segmen perjalanan.
     */
    public function updateSchedule(
        Request $request,
        int $shipmentId,
        int $routeId
    ) {
        // Pastikan shipment tersedia.
        $shipment = Shipment::findOrFail($shipmentId);

        // Pastikan segmen rute memang milik shipment tersebut.
        $shipmentRoute = ShipmentRoute::where('shipment_id', $shipment->id)
            ->findOrFail($routeId);

        // Validasi jadwal yang dikirim melalui form.
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(ShipmentRoute::STATUSES),
            ],

            'estimated_departure' => [
                'nullable',
                'date',
            ],

            'actual_departure' => [
                'nullable',
                'date',
            ],

            'estimated_arrival' => [
                'nullable',
                'date',
                'after_or_equal:estimated_departure',
            ],

            'actual_arrival' => [
                'nullable',
                'date',
                'after_or_equal:actual_departure',
            ],
        ], [
            'status.required' => 'Status perjalanan wajib dipilih.',
            'status.in' => 'Status perjalanan tidak valid.',
            'estimated_departure.date' => 'Format estimasi keberangkatan tidak valid.',
            'actual_departure.date' => 'Format waktu keberangkatan aktual tidak valid.',
            'estimated_arrival.date' => 'Format estimasi kedatangan tidak valid.',
            'actual_arrival.date' => 'Format waktu kedatangan aktual tidak valid.',
            'estimated_arrival.after_or_equal' => 'Estimasi kedatangan tidak boleh lebih awal dari estimasi keberangkatan.',
            'actual_arrival.after_or_equal' => 'Waktu kedatangan aktual tidak boleh lebih awal dari waktu keberangkatan aktual.',
        ]);

        // Perbarui hanya informasi jadwal dan status.
        $shipmentRoute->update($validated);

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Jadwal perjalanan berhasil diperbarui.');
    }
}
