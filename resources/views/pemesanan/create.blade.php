<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan | QuickBus</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-neutral-950 text-neutral-200 min-h-screen px-6 py-12 flex items-center justify-center">

    <form action="{{ route('pemesanan.store') }}" method="POST"
        class="w-full max-w-2xl bg-neutral-900 rounded-2xl shadow-2xl p-8 space-y-6 border border-neutral-800">
        @csrf

        <h2 class="text-3xl font-extrabold text-white text-center mb-6">
            Form Pemesanan Tiket
        </h2>

        <!-- Nama Pemesan -->
        <div>
            <label for="nama_pemesan" class="block text-sm font-semibold mb-1">Nama Lengkap</label>
            <input type="text" id="nama_pemesan" name="nama_pemesan" required
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Isi dengan nama pemesan">
        </div>

        <!-- Nomor Identitas -->
        <div>
            <label for="nomor_identitas" class="block text-sm font-semibold mb-1">Nomor Identitas (KTP)</label>
            <input type="number" id="nomor_identitas" name="nomor_identitas" required
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Masukkan nomor KTP 16 digit">
        </div>

        <!-- Nomor Telepon -->
        <div>
            <label for="nomor_telepon" class="block text-sm font-semibold mb-1">Nomor HP</label>
            <input type="number" id="nomor_telepon" name="nomor_telepon" required
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Masukkan nomor HP">
        </div>

        <!-- Kelas Bus -->
        <div>
            <label for="bus_class_id" class="block text-sm font-semibold mb-1">Kelas Bus</label>
            <select id="bus_class_id" name="bus_class_id" required
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300">
                <option value="" disabled selected>Pilih Kelas Bus</option>
                @foreach ($busClasses as $busClass)
                    <option value="{{ $busClass->id }}">{{ $busClass->bus_class }} - Rp
                        {{ number_format($busClass->harga, 0, ',', '.') }}</option>
                @endforeach
            </select>
        </div>

        <!-- Tanggal Keberangkatan -->
        <div>
            <label for="tanggal_keberangkatan" class="block text-sm font-semibold mb-1">Tanggal Keberangkatan</label>
            <input type="date" id="tanggal_keberangkatan" name="tanggal_keberangkatan" required
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300">
        </div>

        <!-- Jumlah Penumpang -->
        <div>
            <label for="jumlah_penumpang" class="block text-sm font-semibold mb-1">Jumlah Penumpang</label>
            <input type="number" id="jumlah_penumpang" name="jumlah_penumpang" required min="1" max="5"
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Maks. 5 penumpang">
        </div>

        <!-- Jumlah Penumpang Lansia -->
        <div>
            <label for="jumlah_lansia" class="block text-sm font-semibold mb-1">Jumlah Penumpang Lansia</label>
            <input type="number" id="jumlah_lansia" name="jumlah_lansia" min="0"
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Jumlah penumpang usia 60+">
        </div>

        <!-- Total Bayar (otomatis) -->
        <!-- Total Bayar (otomatis) -->
        <div>
            <label for="total_bayar" class="block text-sm font-semibold mb-1">Total Bayar</label>
            <input type="text" id="total_bayar" readonly
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:outline-none text-neutral-400"
                placeholder="Klik tombol Hitung Total Bayar">
            <input type="hidden" name="total_bayar" id="total_bayar_raw">
        </div>


        <!-- Hitung Total Bayar -->
        <div class="text-center">
            <button type="button" id="hitung_total"
                class="w-full py-3 mt-2 bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 rounded-lg font-bold text-white shadow-lg transition duration-300">
                Hitung Total Bayar
            </button>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit"
                class="w-full py-3 mt-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 rounded-lg font-bold text-white shadow-lg transform hover:scale-105 transition duration-300">
                Pesan Sekarang
            </button>
        </div>
    </form>

    <script>
        const hitungBtn = document.getElementById('hitung_total');
        const totalBayarInput = document.getElementById('total_bayar');
        const totalBayarRawInput = document.getElementById('total_bayar_raw');
        const jumlahPenumpangInput = document.getElementById('jumlah_penumpang');
        const jumlahLansiaInput = document.getElementById('jumlah_lansia');
        const busSelect = document.getElementById('bus_class_id');
        const busClasses = @json($busClasses);

        hitungBtn.addEventListener('click', () => {
            const busId = busSelect.value;
            const bus = busClasses.find(b => b.id == busId);
            const jumlahPenumpang = parseInt(jumlahPenumpangInput.value) || 0;
            const jumlahLansia = parseInt(jumlahLansiaInput.value) || 0;
            const jumlahNormal = jumlahPenumpang - jumlahLansia;

            if (!bus) {
                alert('Silakan pilih kelas bus');
                return;
            }

            const total = (jumlahNormal * bus.harga) + (jumlahLansia * bus.harga * 0.9);
            totalBayarInput.value = 'Rp ' + total.toLocaleString('id-ID', {
                minimumFractionDigits: 0
            });
            totalBayarRawInput.value = total; // angka murni untuk database
        });
    </script>


</body>

</html>
