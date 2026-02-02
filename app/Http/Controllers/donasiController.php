<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\donasi;
use App\Models\kategori_donasi;
use Illuminate\Support\Facades\DB;

class donasiController extends Controller
{

    public function index()
    {
        $daftarDonasi = donasi::with(['donatur', 'kategori'])
            ->latest()
            ->get();

        return view("beranda");
    }

    public function create()
    {
        $categories = kategori_donasi::all();
        return view("form_donasi", compact("categories"));
    }
    public function store(Request $request)
    {
        // 1. Validasi Data
        $validated = $request->validate([

            'nama_donatur' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|numeric',
            'kategori_id' => 'required|exists:kategori_donasi,id',
            'nominal' => 'required|numeric|min:1',
            'pesan' => 'nullable|string',

        ]);


        // 2. Transaksi Database (Simpan ke 2 tabel)
        DB::transaction(function () use ($validated) {

            // Simpan / Update Donatur (biar tidak dobel)
            $donatur = Donatur::updateOrCreate(

                ['email' => $validated['email']], // kondisi cari

                [
                    'nama_donatur' => $validated['nama_donatur'],
                    'no_hp' => $validated['no_hp'],
                ]
            );


            // Simpan Data Donasi
            Donasi::create([

                'donatur_id' => $donatur->id,
                'kategori_id' => $validated['kategori_id'],
                'nominal' => $validated['nominal'],
                'pesan' => $validated['pesan'],
                'tanggal_donasi' => now(),

            ]);

        });


        // 3. Redirect + Pesan Sukses
        return redirect()
            ->route('donasi.index')
            ->with('success', 'Terima kasih! Donasi Anda berhasil dikirim.');
    }


    public function daftarDonasi()
    {
        $dataDonasi = Donasi::with(['donatur', 'kategori'])->latest()->get();
        return view('donasi.index', compact('dataDonasi'));
    }

}
