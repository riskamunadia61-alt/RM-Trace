<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class CustomerShipmentController extends Controller
{
    /**
     * Menampilkan detail shipment khusus Customer.
     * Customer hanya boleh melihat shipment miliknya sendiri.
     */
    public function show(string $shipment)
    {
        $customerId = Auth::id();

        // Ambil shipment milik customer yang sedang login.
        $shipmentData = Shipment::where('id', $shipment)
            ->where('customer_id', $customerId)
            ->with([
                'carrier',
                'scenario',
                'originLocation',
                'destinationLocation',

                'trackingEvents' => function ($query) {
                    $query->with('location')
                        ->orderBy('event_time', 'desc');
                },

                // Nama relasi yang benar adalah shipmentExceptions.
                'shipmentExceptions' => function ($query) {
                    $query->latest('reported_at');
                },
            ])
            ->firstOrFail();

        // Menghitung informasi keterlambatan.
        $delayInfo = null;

        if (
            $shipmentData->estimated_delivery &&
            $shipmentData->status !== 'DELIVERED'
        ) {
            $estimatedDelivery = Carbon::parse(
                $shipmentData->estimated_delivery
            );

            if (now()->greaterThan($estimatedDelivery)) {
                $delayInfo = [
                    'is_delayed' => true,
                    'hours' => (int) $estimatedDelivery->diffInHours(now()),
                ];
            }
        }

        return view('customer.shipments.show', [
            'shipment' => $shipmentData,
            'delayInfo' => $delayInfo,
        ]);
    }
}
