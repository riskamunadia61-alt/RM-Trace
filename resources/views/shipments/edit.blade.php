
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Shipment
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Perbarui informasi shipment dan prioritas transportasi.
                </p>
            </div>

            <a href="{{ route('shipments.show', $shipment->id) }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl
                border border-slate-200 bg-white text-slate-600 font-semibold
                hover:bg-slate-50 transition">
                <span>&larr;</span>
                Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6">

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="text-red-600 text-xl">!</div>
                    <div>
                        <h3 class="font-bold text-red-800">
                            Data belum dapat disimpan
                        </h3>
                        <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('shipments.update', $shipment->id) }}"
            method="POST"
            id="shipmentEditForm">

            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- INFORMASI UTAMA --}}
                <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-green-50 to-sky-50">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-xl">
                                📦
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">
                                    Informasi Shipment
                                </h3>
                                <p class="text-sm text-slate-500">
                                    Informasi utama pengiriman barang.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor Tracking
                            </label>
                            <input type="text"
                                name="tracking_number"
                                value="{{ old('tracking_number', $shipment->tracking_number) }}"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Shipment
                            </label>
                            <input type="text"
                                name="shipment_name"
                                value="{{ old('shipment_name', $shipment->shipment_name) }}"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Customer
                            </label>
                            <select name="customer_id"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                <option value="">Pilih Customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        @selected((string) old('customer_id', $shipment->customer_id) === (string) $customer->id)>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Carrier
                            </label>
                            <select name="carrier_id"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                <option value="">Pilih Carrier</option>
                                @foreach ($carriers as $carrier)
                                    <option value="{{ $carrier->id }}"
                                        @selected((string) old('carrier_id', $shipment->carrier_id) === (string) $carrier->id)>
                                        {{ $carrier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Skenario Shipment
                            </label>
                            <select name="scenario_id"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                <option value="">Pilih Skenario</option>
                                @foreach ($scenarios as $scenario)
                                    <option value="{{ $scenario->id }}"
                                        @selected((string) old('scenario_id', $shipment->scenario_id) === (string) $scenario->id)>
                                        {{ $scenario->name ?? $scenario->code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Jenis Barang
                            </label>
                            <input type="text"
                                name="cargo_type"
                                value="{{ old('cargo_type', $shipment->cargo_type) }}"
                                placeholder="Contoh: Electronic Goods"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                    </div>
                </section>

                {{-- INFORMASI PENGIRIM DAN PENERIMA --}}
                <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-green-50 to-sky-50">
                        <h3 class="text-lg font-bold text-slate-800">
                            Informasi Pengirim dan Penerima
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Perbarui alamat asal dan tujuan pengiriman.
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 xl:grid-cols-2 gap-8">

                        {{-- PENGIRIM --}}
                        <div class="space-y-5">
                            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                                <span class="text-xl">📤</span>
                                <h4 class="font-bold text-slate-800">
                                    Informasi Pengirim
                                </h4>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Pengirim
                                </label>
                                <input type="text"
                                    name="sender_name"
                                    value="{{ old('sender_name', $shipment->sender_name) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nomor Telepon
                                </label>
                                <input type="text"
                                    name="sender_phone"
                                    value="{{ old('sender_phone', $shipment->sender_phone) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Alamat Pengirim
                                </label>
                                <textarea name="sender_address"
                                    rows="3"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('sender_address', $shipment->sender_address) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Kota
                                    </label>
                                    <input type="text"
                                        name="sender_city"
                                        value="{{ old('sender_city', $shipment->sender_city) }}"
                                        required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Negara
                                    </label>
                                    <input type="text"
                                        name="sender_country"
                                        value="{{ old('sender_country', $shipment->sender_country) }}"
                                        required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                </div>
                            </div>
                        </div>

                        {{-- PENERIMA --}}
                        <div class="space-y-5">
                            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                                <span class="text-xl">📥</span>
                                <h4 class="font-bold text-slate-800">
                                    Informasi Penerima
                                </h4>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Penerima
                                </label>
                                <input type="text"
                                    name="recipient_name"
                                    value="{{ old('recipient_name', $shipment->recipient_name) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nomor Telepon
                                </label>
                                <input type="text"
                                    name="recipient_phone"
                                    value="{{ old('recipient_phone', $shipment->recipient_phone) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Alamat Penerima
                                </label>
                                <textarea name="recipient_address"
                                    rows="3"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('recipient_address', $shipment->recipient_address) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Kota
                                    </label>
                                    <input type="text"
                                        name="recipient_city"
                                        value="{{ old('recipient_city', $shipment->recipient_city) }}"
                                        required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Negara
                                    </label>
                                    <input type="text"
                                        name="recipient_country"
                                        value="{{ old('recipient_country', $shipment->recipient_country) }}"
                                        required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                </div>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- INFORMASI KARGO DAN JADWAL --}}
                <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-green-50 to-sky-50">
                        <h3 class="text-lg font-bold text-slate-800">
                            Informasi Kargo dan Jadwal
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Perbarui berat, volume, dan estimasi waktu pengiriman.
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Berat (kg)
                            </label>
                            <input type="number"
                                name="weight"
                                step="0.01"
                                min="0"
                                value="{{ old('weight', $shipment->weight) }}"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Volume (m³)
                            </label>
                            <input type="number"
                                name="volume"
                                step="0.01"
                                min="0"
                                value="{{ old('volume', $shipment->volume) }}"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Estimasi Keberangkatan
                            </label>
                            <input type="datetime-local"
                                name="expected_departure"
                                value="{{ old('expected_departure', $shipment->expected_departure ? \Illuminate\Support\Carbon::parse($shipment->expected_departure)->format('Y-m-d\TH:i') : '') }}"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Estimasi Pengiriman Tiba
                            </label>
                            <input type="datetime-local"
                                name="estimated_delivery"
                                value="{{ old('estimated_delivery', $shipment->estimated_delivery ? \Illuminate\Support\Carbon::parse($shipment->estimated_delivery)->format('Y-m-d\TH:i') : '') }}"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                        </div>

                    </div>
                </section>

                {{-- PRIORITAS TRANSPORTASI OTOMATIS --}}
                <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-green-50 to-sky-50">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl">
                                🌍
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">
                                    Pengaturan Rute Otomatis
                                </h3>
                                <p class="text-sm text-slate-500">
                                    Tentukan prioritas moda transportasi untuk shipment ini.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">

                        <label for="transport_preference"
                            class="block text-sm font-semibold text-slate-700 mb-2">
                            Prioritas Transportasi
                        </label>

                        <select name="transport_preference"
                            id="transport_preference"
                            required
                            class="w-full md:max-w-xl rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                            <option value="AUTO"
                                @selected(old('transport_preference', $shipment->transport_preference ?? 'AUTO') === 'AUTO')>
                                AUTO - Otomatis oleh Sistem
                            </option>

                            <option value="ROAD"
                                @selected(old('transport_preference', $shipment->transport_preference) === 'ROAD')>
                                ROAD - Prioritas Transportasi Darat
                            </option>

                            <option value="SEA"
                                @selected(old('transport_preference', $shipment->transport_preference) === 'SEA')>
                                SEA - Prioritas Transportasi Laut
                            </option>

                            <option value="AIR"
                                @selected(old('transport_preference', $shipment->transport_preference) === 'AIR')>
                                AIR - Prioritas Transportasi Udara
                            </option>

                        </select>

                        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                            <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                                <div class="text-2xl mb-2">⚙️</div>
                                <h4 class="font-bold text-green-800">AUTO</h4>
                                <p class="text-sm text-green-700 mt-1">
                                    Sistem menentukan moda berdasarkan ketersediaan hub.
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="text-2xl mb-2">🚚</div>
                                <h4 class="font-bold text-slate-800">ROAD</h4>
                                <p class="text-sm text-slate-600 mt-1">
                                    Mengutamakan transportasi melalui jalur darat.
                                </p>
                            </div>

                            <div class="rounded-xl border border-sky-200 bg-sky-50 p-4">
                                <div class="text-2xl mb-2">🚢</div>
                                <h4 class="font-bold text-sky-800">SEA</h4>
                                <p class="text-sm text-sky-700 mt-1">
                                    Mengutamakan transportasi melalui pelabuhan.
                                </p>
                            </div>

                            <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4">
                                <div class="text-2xl mb-2">✈️</div>
                                <h4 class="font-bold text-indigo-800">AIR</h4>
                                <p class="text-sm text-indigo-700 mt-1">
                                    Mengutamakan transportasi melalui bandara.
                                </p>
                            </div>

                        </div>

                        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <div class="flex items-start gap-3">
                                <span class="text-xl">💡</span>
                                <div>
                                    <p class="font-semibold text-amber-800">
                                        Informasi pembuatan rute
                                    </p>
                                    <p class="text-sm text-amber-700 mt-1">
                                        Setelah perubahan disimpan, sistem akan menghitung ulang rute
                                        berdasarkan alamat pengirim, alamat penerima, prioritas
                                        transportasi, serta hub yang tersedia. Jika moda pilihan
                                        tidak tersedia, sistem dapat menggunakan alternatif yang
                                        memungkinkan.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- DESKRIPSI --}}
                <section class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-green-50 to-sky-50">
                        <h3 class="text-lg font-bold text-slate-800">
                            Keterangan Tambahan
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Informasi tambahan mengenai shipment.
                        </p>
                    </div>

                    <div class="p-6">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Deskripsi Shipment
                        </label>

                        <textarea name="description"
                            rows="4"
                            placeholder="Masukkan keterangan tambahan mengenai pengiriman..."
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('description', $shipment->description) }}</textarea>
                    </div>

                </section>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pb-8">

                    <a href="{{ route('shipments.show', $shipment->id) }}"
                        class="inline-flex items-center justify-center px-6 py-3 rounded-xl
                        border border-slate-300 bg-white text-slate-700 font-semibold
                        hover:bg-slate-50 transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl
                        bg-gradient-to-r from-green-600 to-sky-600 text-white font-bold
                        hover:from-green-700 hover:to-sky-700 transition shadow-md">
                        <span>💾</span>
                        Simpan Perubahan
                    </button>

                </div>

            </div>
        </form>
    </div>

</x-app-layout>
