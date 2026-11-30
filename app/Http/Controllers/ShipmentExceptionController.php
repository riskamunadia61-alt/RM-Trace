<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentExceptionController extends Controller
{
    /**
     * Menampilkan seluruh exception.
     */
    public function index(Request $request)
    {
        $query = ShipmentException::with([
            'shipment.customer',
            'shipment.carrier',
        ]);

        // Pencarian shipment, customer, atau deskripsi exception.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('exception_type', 'like', "%{$search}%")
                    ->orWhereHas('shipment', function ($shipmentQuery) use ($search) {
                        $shipmentQuery
                            ->where('tracking_number', 'like', "%{$search}%")
                            ->orWhere('shipment_name', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($customerQuery) use ($search) {
                                $customerQuery->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        // Filter kategori exception.
        if ($request->filled('exception_type')) {
            $query->where('exception_type', $request->exception_type);
        }

        // Filter severity.
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $exceptions = $query
            ->orderByDesc('reported_at')
            ->paginate(15)
            ->withQueryString();

        // Statistik seluruh exception.
        $totalExceptions = ShipmentException::count();

        $openExceptions = ShipmentException::where(
            'status',
            'OPEN'
        )->count();

        $investigatingExceptions = ShipmentException::where(
            'status',
            'INVESTIGATING'
        )->count();

        $resolvedExceptions = ShipmentException::where(
            'status',
            'RESOLVED'
        )->count();

        // Statistik berdasarkan severity.
        $criticalExceptions = ShipmentException::where(
            'severity',
            'CRITICAL'
        )->count();

        $highExceptions = ShipmentException::where(
            'severity',
            'HIGH'
        )->count();

        // Data shipment untuk pilihan formulir Add Exception.
        $availableShipments = Shipment::orderByDesc('created_at')
            ->get([
                'id',
                'tracking_number',
                'shipment_name',
            ]);

        return view('shipment-exceptions.index', compact(
            'exceptions',
            'totalExceptions',
            'openExceptions',
            'investigatingExceptions',
            'resolvedExceptions',
            'criticalExceptions',
            'highExceptions',
            'availableShipments'
        ));
    }

    /**
     * Menambahkan exception langsung dari halaman Shipment Exceptions.
     */
    public function storeFromIndex(Request $request)
    {
        $validated = $request->validate([
            'shipment_id' => [
                'required',
                'integer',
                'exists:shipments,id',
            ],

            'exception_type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],

            'severity' => [
                'required',
                Rule::in(['LOW', 'MEDIUM', 'HIGH']),
            ],

            'description' => 'required|string|max:1000',
        ]);

        $shipment = Shipment::findOrFail($validated['shipment_id']);

        $shipment->shipmentExceptions()->create([
            'exception_type' => $validated['exception_type'],
            'severity' => $validated['severity'],
            'description' => $validated['description'],
            'status' => 'OPEN',
            'reported_at' => now(),
            'resolved_at' => null,
        ]);

        return redirect()
            ->route('shipment-exceptions.index')
            ->with('success', 'Shipment exception berhasil ditambahkan.');
    }

    /**
     * Menambahkan exception dari halaman detail shipment.
     * Fungsi lama tetap dipertahankan.
     */
    public function store(Request $request, string $shipmentId)
    {
        $validated = $request->validate([
            'exception_type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],

            'severity' => [
                'required',
                Rule::in(['LOW', 'MEDIUM', 'HIGH']),
            ],

            'description' => 'required|string|max:1000',
        ]);

        $shipment = Shipment::findOrFail($shipmentId);

        $shipment->shipmentExceptions()->create([
            ...$validated,
            'status' => 'OPEN',
            'reported_at' => now(),
            'resolved_at' => null,
        ]);

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Shipment exception berhasil ditambahkan.');
    }

    /**
     * Memperbarui exception yang sudah ada.
     */
    public function update(
        Request $request,
        string $shipmentId,
        string $exceptionId
    ) {
        $validated = $request->validate([
            'exception_type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],

            'severity' => [
                'required',
                Rule::in(['LOW', 'MEDIUM', 'HIGH']),
            ],

            'description' => 'required|string|max:1000',

            'status' => [
                'required',
                Rule::in(['OPEN', 'INVESTIGATING', 'RESOLVED']),
            ],
        ]);

        $shipment = Shipment::findOrFail($shipmentId);

        $exception = $shipment->shipmentExceptions()
            ->findOrFail($exceptionId);

        $exception->update([
            ...$validated,
            'resolved_at' => $validated['status'] === 'RESOLVED'
                ? ($exception->resolved_at ?? now())
                : null,
        ]);

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Shipment exception berhasil diperbarui.');
    }

    /**
     * Menghapus exception.
     */
    public function destroy(
        string $shipmentId,
        string $exceptionId
    ) {
        $shipment = Shipment::findOrFail($shipmentId);

        $exception = $shipment->shipmentExceptions()
            ->findOrFail($exceptionId);

        $exception->delete();

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Shipment exception berhasil dihapus.');
    }
}
