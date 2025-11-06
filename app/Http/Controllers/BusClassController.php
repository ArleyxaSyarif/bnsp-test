<?php

namespace App\Http\Controllers;

use App\Models\BusClass;
use Illuminate\Http\Request;

class BusClassController extends Controller
{
    public function index() {
        $busClasses = BusClass::all();
        return view('bus.index', compact('busClasses'));
    }

    public function create() {
        return view('bus.create');
    }

    public function store(Request $request) {
        
        $request->validate([
            'bus_class' => 'required|string|max:255',
            'harga' => 'required|integer',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg',
            'video' => 'nullable|mimes:mp4,mov,avi',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('bus_fotos', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('bus_videos', 'public');
        }

        BusClass::create($data);


        return redirect()->route('bus.index')->with('success', 'Kelas Bus berhasil ditambahkan.');


    }

    public function edit(BusClass $busClass) {
        
        return view('bus.edit', compact('busClass'));
    }

    public function update(Request $request, BusClass $busClass) {
        $request->validate([
            'bus_class' => 'required|string|max:255',
            'harga' => 'required|integer',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg',
            'video' => 'nullable|mimes:mp4,mov,avi',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('bus_fotos', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('bus_videos', 'public');
        }

        $busClass->update($data);

        return redirect()->route('bus.index')->with('success', 'Kelas Bus berhasil diperbarui.');
    }

    public function destroy(BusClass $busClass) {
        $busClass->delete();
        return redirect()->route('bus.index')->with('success', 'Kelas Bus berhasil dihapus.');
    }
}
