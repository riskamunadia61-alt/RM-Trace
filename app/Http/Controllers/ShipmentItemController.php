<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use Illuminate\Http\Request;

class ShipmentItemController extends Controller
{
    // Menambahkan barang ke shipment
    public function store(Request $request, string $shipmentId)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'quantity' => 'required|integer|min:1',
            'weight' => 'nullable|numeric|min:0',
        ]);

        $shipment = Shipment::findOrFail($shipmentId);

        $shipment->shipmentItems()->create($validated);

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Memperbarui barang
    public function update(Request $request, string $shipmentId, string $itemId)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'quantity' => 'required|integer|min:1',
            'weight' => 'nullable|numeric|min:0',
        ]);

        $shipment = Shipment::findOrFail($shipmentId);

        $item = $shipment->shipmentItems()
            ->findOrFail($itemId);

        $item->update($validated);

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Menghapus barang
    public function destroy(string $shipmentId, string $itemId)
    {
        $shipment = Shipment::findOrFail($shipmentId);

        $item = $shipment->shipmentItems()
            ->findOrFail($itemId);

        $item->delete();

        return redirect()
            ->route('shipments.show', $shipment->id)
            ->with('success', 'Barang berhasil dihapus.');
    }
}
