
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Tambah Shipment</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Masukkan informasi pengiriman berdasarkan permintaan customer.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 text-sm text-green-700 bg-green-50 px-4 py-2 rounded-lg">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                Form Pengiriman Baru
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="w-full max-w-none px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 p-5 rounded-2xl bg-red-50 border border-red-200">
                    <h3 class="font-bold text-red-700 mb-2">
                        Periksa kembali data yang dimasukkan.
                    </h3>

                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('shipments.store') }}" method="POST">
                @csrf

                {{-- INFORMASI DASAR --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Informasi Dasar Pengiriman
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Identitas pengiriman, customer, dan perusahaan ekspedisi.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Tracking Number <span class="text-red-500">*</span>
                                </label>

                                <input type="text" name="tracking_number"
                                    value="{{ old('tracking_number') }}"
                                    placeholder="Contoh: RMTR-2026-0001" required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('tracking_number')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Shipment <span class="text-red-500">*</span>
                                </label>

                                <input type="text" name="shipment_name"
                                    value="{{ old('shipment_name') }}"
                                    placeholder="Nama pengiriman" required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('shipment_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Customer <span class="text-red-500">*</span>
                                </label>

                                <select name="customer_id" required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    <option value="">Pilih Customer</option>

                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            @selected(old('customer_id') == $customer->id)>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('customer_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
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
                                            @selected(old('carrier_id') == $carrier->id)>
                                            {{ $carrier->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('carrier_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Scenario Pengiriman <span class="text-red-500">*</span>
                                </label>

                                <select name="scenario_id" required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    <option value="">Pilih Scenario</option>

                                    @foreach ($scenarios as $scenario)
                                        <option value="{{ $scenario->id }}"
                                            @selected(old('scenario_id') == $scenario->id)>
                                            Scenario {{ $scenario->code }} - {{ $scenario->route }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('scenario_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Jenis Cargo
                                </label>

                                <input type="text" name="cargo_type"
                                    value="{{ old('cargo_type') }}"
                                    placeholder="Contoh: Electronics"
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('cargo_type')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- INFORMASI PENGIRIM DAN PENERIMA --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Informasi Pengirim dan Penerima
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Masukkan alamat sesuai informasi yang diberikan oleh customer.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">

                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

                            {{-- DATA PENGIRIM --}}
                            <div class="space-y-5">

                                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                    <h4 class="font-bold text-slate-800">
                                        Alamat Pengirim (Asal)
                                    </h4>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Nama Pengirim <span class="text-red-500">*</span>
                                    </label>

                                    <input type="text" name="sender_name"
                                        value="{{ old('sender_name') }}"
                                        placeholder="Nama lengkap pengirim" required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    @error('sender_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Nomor Telepon Pengirim <span class="text-red-500">*</span>
                                    </label>

                                    <input type="tel" name="sender_phone"
                                        value="{{ old('sender_phone') }}"
                                        placeholder="Contoh: +628123456789" required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    @error('sender_phone')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Alamat Lengkap Pengirim <span class="text-red-500">*</span>
                                    </label>

                                    <textarea name="sender_address" rows="3" required
                                        placeholder="Nama jalan, nomor rumah, kecamatan, kode pos, dan detail alamat lainnya"
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('sender_address') }}</textarea>

                                    @error('sender_address')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            Kota Pengirim <span class="text-red-500">*</span>
                                        </label>

                                        <input type="text" name="sender_city"
                                            value="{{ old('sender_city') }}"
                                            placeholder="Contoh: Jakarta" required
                                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                        @error('sender_city')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            Negara Pengirim <span class="text-red-500">*</span>
                                        </label>

                                        <input type="text" name="sender_country"
                                            value="{{ old('sender_country') }}"
                                            placeholder="Contoh: Indonesia" required
                                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                        @error('sender_country')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                            {{-- DATA PENERIMA --}}
                            <div class="space-y-5">

                                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                                    <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                                    <h4 class="font-bold text-slate-800">
                                        Alamat Penerima (Tujuan)
                                    </h4>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Nama Penerima <span class="text-red-500">*</span>
                                    </label>

                                    <input type="text" name="recipient_name"
                                        value="{{ old('recipient_name') }}"
                                        placeholder="Nama lengkap penerima" required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    @error('recipient_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Nomor Telepon Penerima <span class="text-red-500">*</span>
                                    </label>

                                    <input type="tel" name="recipient_phone"
                                        value="{{ old('recipient_phone') }}"
                                        placeholder="Contoh: +4915123456789" required
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    @error('recipient_phone')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                                        Alamat Lengkap Penerima <span class="text-red-500">*</span>
                                    </label>

                                    <textarea name="recipient_address" rows="3" required
                                        placeholder="Nama jalan, nomor rumah, distrik, kode pos, dan detail alamat lainnya"
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('recipient_address') }}</textarea>

                                    @error('recipient_address')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            Kota Penerima <span class="text-red-500">*</span>
                                        </label>

                                        <input type="text" name="recipient_city"
                                            value="{{ old('recipient_city') }}"
                                            placeholder="Contoh: Antwerp" required
                                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                        @error('recipient_city')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            Negara Penerima <span class="text-red-500">*</span>
                                        </label>

                                        <input type="text" name="recipient_country"
                                            value="{{ old('recipient_country') }}"
                                            placeholder="Contoh: Belgium" required
                                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                        @error('recipient_country')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="mt-6 p-4 rounded-xl bg-sky-50 border border-sky-100 flex items-start gap-3">
                            <svg class="w-5 h-5 text-sky-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                            </svg>

                            <p class="text-sm text-sky-800">
                                Informasi pengirim dan penerima diisi berdasarkan data yang diberikan customer.
                                Alamat ini merupakan alamat penjemputan dan pengantaran barang,
                                bukan lokasi pelabuhan atau bandara.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- DETAIL CARGO --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Detail Cargo</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Masukkan berat dan volume barang yang dikirim.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Berat (kg)
                                </label>

                                <input type="number" step="0.01" min="0"
                                    name="weight" value="{{ old('weight') }}"
                                    placeholder="Contoh: 250.50"
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('weight')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Volume (m³)
                                </label>

                                <input type="number" step="0.01" min="0"
                                    name="volume" value="{{ old('volume') }}"
                                    placeholder="Contoh: 12.50"
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('volume')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- JADWAL PENGIRIMAN --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-violet-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Jadwal Pengiriman</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Tentukan perkiraan waktu keberangkatan dan kedatangan keseluruhan shipment.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Expected Departure
                                </label>

                                <input type="datetime-local" name="expected_departure"
                                    value="{{ old('expected_departure') }}"
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('expected_departure')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Estimated Delivery <span class="text-red-500">*</span>
                                </label>

                                <input type="datetime-local" name="estimated_delivery"
                                    value="{{ old('estimated_delivery') }}" required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('estimated_delivery')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- PREFERENSI TRANSPORTASI DAN RUTE OTOMATIS --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l5.553 2.776A1 1 0 0022 18.882V8.118a1 1 0 00-.447-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Preferensi Transportasi dan Rute
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Tentukan prioritas transportasi. Sistem akan menyusun rute secara otomatis.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">

                        <div class="max-w-2xl">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Prioritas Moda Transportasi <span class="text-red-500">*</span>
                            </label>

                            <select name="transport_preference" required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                <option value="AUTO"
                                    @selected(old('transport_preference', 'AUTO') === 'AUTO')>
                                    AUTO - Sistem menentukan moda terbaik
                                </option>

                                <option value="ROAD"
                                    @selected(old('transport_preference') === 'ROAD')>
                                    ROAD - Prioritas transportasi darat
                                </option>

                                <option value="SEA"
                                    @selected(old('transport_preference') === 'SEA')>
                                    SEA - Prioritas transportasi laut
                                </option>

                                <option value="AIR"
                                    @selected(old('transport_preference') === 'AIR')>
                                    AIR - Prioritas transportasi udara
                                </option>

                            </select>

                            @error('transport_preference')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div class="p-4 rounded-xl bg-green-50 border border-green-100">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                    <h4 class="font-bold text-green-800">
                                        Rute Otomatis
                                    </h4>
                                </div>

                                <p class="text-sm text-green-700">
                                    RM Trace menentukan lokasi hub berdasarkan koordinat
                                    alamat pengirim, penerima, dan ketersediaan lokasi operasional.
                                </p>
                            </div>

                            <div class="p-4 rounded-xl bg-sky-50 border border-sky-100">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                                    <h4 class="font-bold text-sky-800">
                                        Alternatif Transportasi
                                    </h4>
                                </div>

                                <p class="text-sm text-sky-700">
                                    Jika moda prioritas tidak tersedia, sistem akan mencoba
                                    moda alternatif yang memiliki hub asal dan tujuan yang sesuai.
                                </p>
                            </div>

                        </div>

                        <div class="mt-5 p-4 rounded-xl bg-amber-50 border border-amber-100 flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v3m0 4h.01M10.29 3.86l-7.1 12.3A2 2 0 004.92 19h14.16a2 2 0 001.73-2.84l-7.1-12.3a2 2 0 00-3.42 0z"/>
                            </svg>

                            <p class="text-sm text-amber-800">
                                <strong>Informasi:</strong>
                                Rute akan dibuat setelah shipment disimpan.
                                Jarak dan waktu tempuh yang ditampilkan merupakan estimasi awal,
                                bukan jadwal aktual perjalanan.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Deskripsi Pengiriman
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Tambahkan catatan atau informasi tambahan jika diperlukan.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <textarea name="description" rows="4"
                            placeholder="Tambahkan keterangan pengiriman..."
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Siap Membuat Pengiriman?
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Periksa kembali informasi sebelum menyimpan shipment.
                            </p>
                        </div>

                        <div class="flex items-center justify-end gap-3">

                            <a href="{{ route('shipments.index') }}"
                                class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-sm transition">
                                Batal
                            </a>

                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold text-sm shadow-sm transition">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"/>
                                </svg>

                                Simpan Shipment
                            </button>

                        </div>
                    </div>
                </div>

            </form>

            <div class="mt-6 text-center text-xs text-slate-400">
                RM Trace — Logistics Management System
            </div>

        </div>
    </div>

</x-app-layout>
