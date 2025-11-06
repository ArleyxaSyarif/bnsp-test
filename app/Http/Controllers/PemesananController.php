<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = \App\Models\Pemesanan::all();
        return view('pemesanan.index', compact('pemesanans'));
    }

    public function create()
    {
        $busClasses = \App\Models\BusClass::all();
        return view('pemesanan.create', compact('busClasses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'nomor_identitas' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:255',
            'bus_class_id' => 'required|exists:bus_classes,id',
            'tanggal_keberangkatan' => 'required|date',
            'jumlah_penumpang' => 'required|integer',
            'jumlah_lansia' => 'required|integer',
            'total_bayar' => 'required|integer',
        ]);

        $pemesanan = \App\Models\Pemesanan::create($request->all());

        return redirect()->route('pemesanan.show', $pemesanan->id)->with('success', 'Pemesanan berhasil ditambahkan.');
    }

    public function show(\App\Models\Pemesanan $pemesanan)
    {
        $pemesanan = \App\Models\Pemesanan::findOrFail($pemesanan->id);
        return view('pemesanan.show', compact('pemesanan'));
    }

    public function destroy(\App\Models\Pemesanan $pemesanan)
    {
        $pemesanan->delete();
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}
