<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | 1. DELIVERY PERFORMANCE
        |--------------------------------------------------------------------------
        */

        // Shipment yang sudah selesai dan memiliki data waktu lengkap.
        $evaluableDeliveries = Shipment::where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery')
            ->whereNotNull('estimated_delivery');

        $totalEvaluableDeliveries = (clone $evaluableDeliveries)->count();

        // Pengiriman yang tiba tepat waktu atau lebih awal.
        $onTimeDeliveries = (clone $evaluableDeliveries)
            ->whereColumn('actual_delivery', '<=', 'estimated_delivery')
            ->count();

        // Pengiriman yang tiba melewati estimasi.
        $lateDeliveries = (clone $evaluableDeliveries)
            ->whereColumn('actual_delivery', '>', 'estimated_delivery')
            ->count();

        // Persentase pengiriman tepat waktu.
        $onTimeDeliveryRate = $totalEvaluableDeliveries > 0
            ? round(
                ($onTimeDeliveries / $totalEvaluableDeliveries) * 100,
                2
            )
            : 0;

        // Persentase pengiriman terlambat.
        $lateDeliveryRate = $totalEvaluableDeliveries > 0
            ? round(
                ($lateDeliveries / $totalEvaluableDeliveries) * 100,
                2
            )
            : 0;

        // Shipment aktif yang estimasi pengirimannya sudah terlewati.
        $overdueShipments = Shipment::whereNotNull('estimated_delivery')
            ->where('estimated_delivery', '<', now())
            ->whereNotIn('status', ['DELIVERED', 'CANCELLED'])
            ->count();

        // Statistik umum shipment.
        $totalShipments = Shipment::count();

        $deliveredShipments = Shipment::where('status', 'DELIVERED')
            ->count();

        $inTransitShipments = Shipment::where('status', 'IN_TRANSIT')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | 2. SHIPMENT TRENDS - 6 BULAN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $startMonth = now()->startOfMonth()->subMonths(5);

        $monthlyShipmentData = Shipment::selectRaw(
            'YEAR(created_at) as year,
             MONTH(created_at) as month,
             COUNT(*) as total'
        )
            ->where('created_at', '>=', $startMonth)
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->keyBy(function ($item) {
                return sprintf(
                    '%04d-%02d',
                    $item->year,
                    $item->month
                );
            });

        $shipmentTrends = collect();

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $key = $month->format('Y-m');

            $shipmentTrends->push([
                'month' => $month->translatedFormat('M Y'),
                'total' => (int) ($monthlyShipmentData[$key]->total ?? 0),
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. DELAY ANALYSIS
        |--------------------------------------------------------------------------
        */

        // Daftar 10 shipment terakhir yang benar-benar terlambat.
        $lateShipmentRecords = Shipment::with([
            'carrier',
            'customer'
        ])
            ->where('status', 'DELIVERED')
            ->whereNotNull('actual_delivery')
            ->whereNotNull('estimated_delivery')
            ->whereColumn('actual_delivery', '>', 'estimated_delivery')
            ->latest('actual_delivery')
            ->take(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 4. EXCEPTION ANALYSIS
        |--------------------------------------------------------------------------
        */

        $totalExceptions = ShipmentException::count();

        $openExceptions = ShipmentException::where('status', 'OPEN')
            ->count();

        $investigatingExceptions = ShipmentException::where(
            'status',
            'INVESTIGATING'
        )->count();

        $resolvedExceptions = ShipmentException::where(
            'status',
            'RESOLVED'
        )->count();

        $criticalExceptions = ShipmentException::where(
            'severity',
            'CRITICAL'
        )->count();

        $highExceptions = ShipmentException::where(
            'severity',
            'HIGH'
        )->count();

        // Analisis berdasarkan jenis exception.
        $exceptionAnalysis = ShipmentException::select(
            'exception_type',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('exception_type')
            ->orderByDesc('total')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 5. CARRIER PERFORMANCE
        |--------------------------------------------------------------------------
        */

        $carrierPerformance = Shipment::query()
            ->join(
                'carriers',
                'shipments.carrier_id',
                '=',
                'carriers.id'
            )
            ->select(
                'carriers.id',
                'carriers.name'
            )

            // Total shipment per carrier.
            ->selectRaw('COUNT(shipments.id) as total_shipments')

            // Total shipment yang sudah delivered.
            ->selectRaw("
                SUM(
                    CASE
                        WHEN shipments.status = 'DELIVERED'
                        THEN 1 ELSE 0
                    END
                ) as delivered_shipments
            ")

            // Total delivered dengan data waktu lengkap.
            ->selectRaw("
                SUM(
                    CASE
                        WHEN shipments.status = 'DELIVERED'
                        AND shipments.actual_delivery IS NOT NULL
                        AND shipments.estimated_delivery IS NOT NULL
                        THEN 1 ELSE 0
                    END
                ) as evaluable_deliveries
            ")

            // Total pengiriman yang tepat waktu.
            ->selectRaw("
                SUM(
                    CASE
                        WHEN shipments.status = 'DELIVERED'
                        AND shipments.actual_delivery IS NOT NULL
                        AND shipments.estimated_delivery IS NOT NULL
                        AND shipments.actual_delivery <= shipments.estimated_delivery
                        THEN 1 ELSE 0
                    END
                ) as on_time_shipments
            ")

            ->groupBy(
                'carriers.id',
                'carriers.name'
            )
            ->orderByDesc('total_shipments')
            ->get()

            ->map(function ($carrier) {

                // Persentase tepat waktu berdasarkan data yang lengkap.
                $carrier->on_time_rate = $carrier->evaluable_deliveries > 0
                    ? round(
                        (
                            $carrier->on_time_shipments /
                            $carrier->evaluable_deliveries
                        ) * 100,
                        2
                    )
                    : 0;

                return $carrier;
            });


        /*
        |--------------------------------------------------------------------------
        | 6. RETURN REPORT VIEW
        |--------------------------------------------------------------------------
        */

        return view('reports.index', compact(
            'totalShipments',
            'deliveredShipments',
            'inTransitShipments',

            'totalEvaluableDeliveries',
            'onTimeDeliveries',
            'lateDeliveries',
            'onTimeDeliveryRate',
            'lateDeliveryRate',
            'overdueShipments',

            'shipmentTrends',
            'lateShipmentRecords',

            'totalExceptions',
            'openExceptions',
            'investigatingExceptions',
            'resolvedExceptions',
            'criticalExceptions',
            'highExceptions',
            'exceptionAnalysis',

            'carrierPerformance'
        ));
    }
}
