<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas Bus | QuickBus</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-neutral-950 text-neutral-200 min-h-screen px-6 py-12 flex items-center justify-center">

    <form action="{{ route('bus.update', $busClass->id) }}" method="POST" enctype="multipart/form-data"
        class="w-full max-w-2xl bg-neutral-900 rounded-2xl shadow-2xl p-8 space-y-6 border border-neutral-800">
        @csrf
        @method('PUT')

        <h2 class="text-3xl font-extrabold text-white text-center mb-6">
            Edit Kelas Bus
        </h2>

        <!-- Bus Class -->
        <div>
            <label for="bus_class" class="block text-sm font-semibold mb-1">Nama Kelas Bus</label>
            <input type="text" id="bus_class" name="bus_class" required
                value="{{ old('bus_class', $busClass->bus_class) }}"
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Contoh: Ekonomi, VIP, Executive">
        </div>

        <!-- Harga -->
        <div>
            <label for="harga" class="block text-sm font-semibold mb-1">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" required min="0"
                value="{{ old('harga', $busClass->harga) }}"
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Masukkan harga tiket">
        </div>

        <!-- Deskripsi -->
        <div>
            <label for="deskripsi" class="block text-sm font-semibold mb-1">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required
                class="w-full p-3 bg-neutral-800 border border-neutral-700 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300"
                placeholder="Tuliskan fasilitas dan informasi lainnya">{{ old('deskripsi', $busClass->deskripsi) }}</textarea>
        </div>

        <!-- Foto -->
        <div>
            <label for="foto" class="block text-sm font-semibold mb-1">Foto (opsional)</label>
            @if ($busClass->foto)
                <img src="{{ asset('storage/' . $busClass->foto) }}" alt="Foto Lama"
                    class="w-32 h-20 object-cover rounded-lg mb-2 shadow">
            @endif
            <input type="file" id="foto" name="foto" accept="image/*"
                class="w-full text-neutral-300 p-3 border border-neutral-700 rounded-lg bg-neutral-800 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300">
        </div>

        <!-- Video -->
        <div>
            <label for="video" class="block text-sm font-semibold mb-1">Video (opsional)</label>
            <input type="file" id="video" name="video" accept="video/*"
                class="w-full text-neutral-300 p-3 border border-neutral-700 rounded-lg bg-neutral-800 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-300">
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit"
                class="w-full py-3 mt-4 bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 rounded-lg font-bold text-white shadow-lg transform hover:scale-105 transition duration-300">
                Update Kelas Bus
            </button>
        </div>
    </form>

</body>

</html>
