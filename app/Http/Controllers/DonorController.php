<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function index()
    {
        $donors = Donor::latest()->take(6)->get();
        $total  = Donor::count();
        
        return view('home', compact('donors', 'total'));
    }

    public function daftarPage()
    {
        return view('daftar');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'email'          => 'required|email',
            'no_hp'          => 'required|string|max:15',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'rhesus'         => 'required|in:+,-',
            'tanggal_donor'  => 'required|date',
            'kota'           => 'required|string|max:100',
            'pesan'          => 'nullable|string',
        ]);

        Donor::create($request->all());

        return redirect()->route('donor.list')->with('success', 'Pendaftaran donor darah berhasil disimpan!');
    }

    public function donorList()
    {
        $donors = Donor::latest()->paginate(10);
        return view('donors', compact('donors'));
    }

    public function edit($id)
    {
        $donor = Donor::findOrFail($id);
        return view('edit', compact('donor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'email'          => 'required|email',
            'no_hp'          => 'required|string|max:15',
            'golongan_darah' => 'required|in:A,B,AB,O',
            'rhesus'         => 'required|in:+,-',
            'tanggal_donor'  => 'required|date',
            'kota'           => 'required|string|max:100',
            'pesan'          => 'nullable|string',
        ]);

        $donor = Donor::findOrFail($id);
        $donor->update($request->all());

        return redirect()->route('donor.list')->with('success', 'Data pahlawan donor berhasil diperbarui!');
    }

    public function delete($id)
    {
        $donor = Donor::findOrFail($id);
        $donor->delete();

        return redirect()->route('donor.list')->with('success', 'Data pahlawan donor berhasil dihapus.');
    }
}