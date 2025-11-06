<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas Bus</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-neutral-950 text-neutral-200 min-h-screen px-6 py-12">

    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-4xl font-extrabold text-white"> Daftar Kelas Bus</h2>
            <a href="{{ route('bus.create') }}"
                class="bg-green-600 hover:bg-green-500 hover:scale-105 active:scale-95 transition-all text-white font-semibold px-6 py-2 rounded-lg shadow-lg">
                + Tambah Kelas Bus
            </a>
        </div>

        <a href="/" type="button"
            class="inline-flex items-center gap-2 mb-5 bg-neutral-800 hover:bg-neutral-700 text-neutral-200 px-4 py-2 rounded-lg shadow-md transition-transform hover:scale-105">

            Kembali
        </a>

        <!-- Tabel -->
        <div class="overflow-x-auto bg-neutral-900 text-neutral-300 rounded-lg shadow-2xl">
            <table class="min-w-full table-auto">
                <thead class="bg-neutral-800 text-neutral-400 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-4 text-left">#</th>
                        <th class="px-6 py-4 text-left">Kelas Bus</th>
                        <th class="px-6 py-4 text-left">Harga</th>
                        <th class="px-6 py-4 text-left">Deskripsi</th>
                        <th class="px-6 py-4 text-left">Foto</th>
                        <th class="px-6 py-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($busClasses as $index => $class)
                        <tr
                            class="border-b border-neutral-800 hover:bg-neutral-800 transition-all hover:shadow-xl hover:scale-[1.01]">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-white">{{ $class->bus_class }}</td>
                            <td class="px-6 py-4">
                                <span class="text-green-400">Rp {{ number_format($class->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                {{ \Illuminate\Support\Str::limit($class->deskripsi, 50) }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($class->foto)
                                    <img src="{{ asset('storage/' . $class->foto) }}" alt="Foto Bus"
                                        class="w-20 h-12 object-cover rounded-lg shadow">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 flex space-x-3">
                                <a href="{{ route('bus.edit', $class->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded-md text-white text-sm shadow-lg hover:scale-105 transition">
                                    Edit
                                </a>

                                <form action="{{ route('bus.destroy', $class->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded-md text-white text-sm shadow-lg hover:scale-105 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-neutral-500">Belum ada data kelas bus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
