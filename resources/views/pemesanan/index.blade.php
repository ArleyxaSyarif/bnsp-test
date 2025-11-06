<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pemesanan | QuickBus</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-neutral-950 text-neutral-100 min-h-screen p-8 font-sans">

    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <a href="/" class="text-blue-400 hover:text-blue-500 transition duration-300 font-semibold">&larr;
                Kembali</a>
            <h1 class="text-4xl font-extrabold text-gradient bg-clip-text text-transparent text-white">
                Daftar Pemesanan</h1>
        </div>

        <div class="overflow-x-auto shadow-2xl rounded-xl border border-neutral-800">
            <table class="min-w-full divide-y divide-neutral-700 bg-neutral-900">
                <thead class="bg-neutral-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Nama Pemesan
                        </th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">No. Identitas
                        </th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">No. HP</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Kelas Bus</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Tanggal
                            Keberangkatan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Jumlah
                            Penumpang</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Jumlah Lansia
                        </th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Total Bayar
                        </th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-300 uppercase">Lihat</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-neutral-300 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-700">
                    @foreach ($pemesanans as $index => $pemesanan)
                        <tr class="hover:text-white transition duration-300">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium">{{ $pemesanan->nama_pemesan }}</td>
                            <td class="px-6 py-4">{{ $pemesanan->nomor_identitas }}</td>
                            <td class="px-6 py-4">{{ $pemesanan->nomor_telepon }}</td>
                            <td class="px-6 py-4">{{ $pemesanan->busClass->bus_class ?? '-' }}</td>
                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">{{ $pemesanan->jumlah_penumpang }}</td>
                            <td class="px-6 py-4">{{ $pemesanan->jumlah_lansia }}</td>
                            <td class="px-6 py-4 font-semibold text-green-400">Rp
                                {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</td>


                            <td class="px-6 py-4 font-semibold text-green-400">
                                <button onclick="window.location='{{ route('pemesanan.show', $pemesanan->id) }}'"
                                    class="text-green-400 hover:underline">
                                    Lihat
                                </button>
                            </td>


                            <td class="px-6 py-4 text-center space-x-2">
                                <!-- Hapus Button -->
                                <form action="{{ route('pemesanan.destroy', $pemesanan->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-500 text-white rounded-lg shadow-lg font-medium transition duration-300 transform hover:scale-105">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
