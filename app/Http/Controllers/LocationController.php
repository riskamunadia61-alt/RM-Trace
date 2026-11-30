<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\GeoapifyService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class LocationController extends Controller
{
    /**
     * Jenis lokasi yang didukung RM Trace.
     * Sea Port tetap disertakan untuk kompatibilitas data lama.
     */
    private const LOCATION_TYPES = [
        'airport',
        'seaport',
        'warehouse',
        'distribution_center',
        'terminal',
        'other',
        'Sea Port',
    ];

    /**
     * Menampilkan daftar lokasi.
     */
    public function index()
    {
        $locations = Location::latest()->paginate(10);

        return view('locations.index', compact('locations'));
    }

    /**
     * Menampilkan formulir tambah lokasi.
     */
    public function create()
    {
        return view('locations.create');
    }

    /**
     * Geocoding menggunakan GeoapifyService.
     */
    public function geocode(
        Request $request,
        GeoapifyService $geoapify
    ) {
        $validated = $request->validate([
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
        ]);

        try {
            $result = $geoapify->geocode(
                $validated['address'] ?? null,
                $validated['city'],
                $validated['country']
            );

            return response()->json([
                'success' => true,
                'message' => 'Koordinat berhasil ditemukan.',
                'data' => $result,
            ]);

        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 502);
        }
    }

    /**
     * Menyimpan lokasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_type' => [
                'nullable',
                'string',
                'max:100',
                Rule::in(self::LOCATION_TYPES),
            ],
            'address' => ['nullable', 'string'],
        ]);

        Location::create($validated);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail lokasi.
     */
    public function show(Location $location)
    {
        $location->loadCount([
            'originShipments',
            'destinationShipments',
            'originShipmentRoutes',
            'destinationShipmentRoutes',
        ]);

        return view('locations.show', compact('location'));
    }

    /**
     * Menampilkan formulir edit lokasi.
     */
    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    /**
     * Memperbarui data lokasi.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_type' => [
                'nullable',
                'string',
                'max:100',
                Rule::in(self::LOCATION_TYPES),
            ],
            'address' => ['nullable', 'string'],
        ]);

        $location->update($validated);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Menghapus lokasi.
     */
    public function destroy(Location $location)
    {
        $isUsedByShipment =
            $location->originShipments()->exists() ||
            $location->destinationShipments()->exists();

        $isUsedByRoute =
            $location->originShipmentRoutes()->exists() ||
            $location->destinationShipmentRoutes()->exists();

        if ($isUsedByShipment || $isUsedByRoute) {
            return redirect()
                ->route('locations.index')
                ->with(
                    'error',
                    'Lokasi tidak dapat dihapus karena masih digunakan oleh shipment atau segmen perjalanan.'
                );
        }

        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
