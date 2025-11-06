<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pemesanan | QuickBus</title>
    @vite('resources/css/app.css') <!-- pastikan Tailwind sudah di-setup -->
</head>

<body class="bg-neutral-900 text-neutral-100 min-h-screen p-8">
    <a href="/">Kembali</a>
    <h1 class="text-3xl font-bold mb-6 text-center text-white">Daftar Pemesanan</h1>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-neutral-700 shadow-lg rounded-lg overflow-hidden">
            <thead class="bg-neutral-800">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Nama Pemesan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">No. Identitas</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">No. HP</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Kelas Bus</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Tanggal
                        Keberangkatan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Jumlah Penumpang
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Jumlah Lansia</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Total Bayar</th>
                </tr>
            </thead>
            <tbody class="bg-neutral-900 divide-y divide-neutral-700">
                @foreach ($pemesanans as $index => $pemesanan)
                    <tr class="hover:bg-neutral-800 transition duration-200">
                        <td class="px-6 py-4">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">{{ $pemesanan->nama_pemesan }}</td>
                        <td class="px-6 py-4">{{ $pemesanan->nomor_identitas }}</td>
                        <td class="px-6 py-4">{{ $pemesanan->nomor_telepon }}</td>
                        <td class="px-6 py-4">{{ $pemesanan->busClass->bus_class ?? '-' }}</td>
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan)->format('d/m/Y') }}</td>

                        <td class="px-6 py-4">{{ $pemesanan->jumlah_penumpang }}</td>
                        <td class="px-6 py-4">{{ $pemesanan->jumlah_lansia }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>
