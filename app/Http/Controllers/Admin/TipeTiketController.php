<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use Illuminate\Http\Request;

class TipeTiketController extends Controller
{
    public function index()
    {
        $ticketTypes = TipeTiket::all();

        return view('admin.ticket-type.index', compact('ticketTypes'));
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama',
        ]);

        TipeTiket::create([
            'nama' => $payload['nama'],
        ]);

        return redirect()->route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama,'.$id,
        ]);

        $ticketType = TipeTiket::findOrFail($id);
        $ticketType->nama = $payload['nama'];
        $ticketType->save();

        return redirect()->route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        TipeTiket::destroy($id);

        return redirect()->route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
