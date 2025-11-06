<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pemesanan | QuickBus</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-neutral-900 text-neutral-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-3xl bg-neutral-800 rounded-2xl shadow-xl p-8 border border-neutral-700 animate-fadeIn">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-neutral-100">
                Detail Pemesanan
            </h1>
            <a href="{{ route('pemesanan.index') }}"
                class="px-4 py-2 bg-neutral-700 hover:bg-neutral-600 rounded-lg font-medium shadow transition duration-300">
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Nama Pemesan</h2>
                <p class="text-lg font-medium text-neutral-100">{{ $pemesanan->nama_pemesan }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Nomor Identitas</h2>
                <p class="text-lg font-medium text-neutral-100">{{ $pemesanan->nomor_identitas }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Nomor HP</h2>
                <p class="text-lg font-medium text-neutral-100">{{ $pemesanan->nomor_telepon }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Kelas Bus</h2>
                <p class="text-lg font-medium text-neutral-100">{{ $pemesanan->busClass->bus_class ?? '-' }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Tanggal Keberangkatan</h2>
                <p class="text-lg font-medium text-neutral-100">
                    {{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan)->format('d/m/Y') }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Jumlah Penumpang</h2>
                <p class="text-lg font-medium text-neutral-100">{{ $pemesanan->jumlah_penumpang }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Jumlah Lansia</h2>
                <p class="text-lg font-medium text-neutral-100">{{ $pemesanan->jumlah_lansia }}</p>
            </div>

            <div class="space-y-1">
                <h2 class="text-sm font-semibold text-neutral-400">Total Bayar</h2>
                <p class="text-lg font-semibold text-green-400">Rp
                    {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('pemesanan.index') }}"
                class="px-6 py-3 bg-neutral-700 hover:bg-neutral-600 rounded-lg font-semibold shadow transition duration-300 transform hover:scale-105">
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>

</body>

</html>
