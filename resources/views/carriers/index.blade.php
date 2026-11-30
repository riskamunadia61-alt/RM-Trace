
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Data Carrier
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola perusahaan penyedia layanan pengiriman RM Trace.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Informasi halaman --}}
        <div class="rounded-2xl bg-gradient-to-r from-green-600 to-sky-500 p-6 text-white shadow-lg">
            <h3 class="text-xl font-bold">
                Carrier Management
            </h3>
            <p class="mt-2 text-sm text-green-50">
                Daftar perusahaan logistik yang mendukung proses pengiriman barang.
            </p>
            <div class="mt-4 text-sm font-medium">
                Total Carrier: {{ $carriers->total() }}
            </div>
        </div>

        {{-- Tabel Carrier --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h3 class="text-lg font-bold text-slate-800">
                    Daftar Perusahaan Pengiriman
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi carrier yang terdaftar di sistem.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                No.
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Nama Carrier
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Kode
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Email
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Telepon
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Website
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">

                        @forelse ($carriers as $carrier)
                            <tr class="transition hover:bg-sky-50/50">

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    {{ $carriers->firstItem() + $loop->index }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="font-semibold text-slate-800">
                                        {{ $carrier->name }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-lg bg-sky-100 px-3 py-1 text-xs font-bold text-sky-700">
                                        {{ $carrier->code }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    {{ $carrier->contact_email ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    {{ $carrier->phone ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @if ($carrier->website)
                                        <a href="{{ $carrier->website }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="font-medium text-sky-600 hover:text-sky-800">
                                            Kunjungi Website
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($carrier->is_active)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <p class="font-semibold text-slate-600">
                                        Belum ada data carrier.
                                    </p>
                                    <p class="mt-1 text-sm text-slate-400">
                                        Data perusahaan pengiriman akan ditampilkan di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($carriers->hasPages())
                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $carriers->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
