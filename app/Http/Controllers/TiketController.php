<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TiketController extends Controller
{
    // READ: tampilkan semua tiket
    public function index()
    {
        $semua = Tiket::all();
        return view('tiket.index', compact('semua'));
    }

    // tampilkan form tambah (form kosong)
    public function create()
    {
        $tiket = new Tiket();
        return view('tiket.form', compact('tiket'));
    }

    // CREATE: simpan tiket baru
    public function store(Request $request)
    {
        Tiket::create($this->ambilData($request));
        return redirect()->route('tiket.index')->with('sukses', 'Tiket berhasil ditambahkan.');
    }

    // READ: tampilkan detail satu tiket
    public function show(Tiket $tiket)
    {
        return view('tiket.show', compact('tiket'));
    }

    // tampilkan form edit (berisi data lama)
    public function edit(Tiket $tiket)
    {
        return view('tiket.form', compact('tiket'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Tiket $tiket)
    {
        $tiket->update($this->ambilData($request, $tiket));
        return redirect()->route('tiket.index')->with('sukses', 'Tiket berhasil diperbarui.');
    }

    // DELETE: hapus tiket
    public function destroy(Tiket $tiket)
    {
        $tiket->delete();
        return redirect()->route('tiket.index')->with('sukses', 'Tiket berhasil dihapus.');
    }

    // BELI: peserta membeli tiket, kuota berkurang 1
    public function beli(Tiket $tiket)
    {
        // kalau kuota sudah habis, tolak
        if ($tiket->kuota < 1) {
            return redirect()->route('tiket.index')->with('gagal', 'Maaf, kuota tiket ' . $tiket->nama . ' sudah habis.');
        }

        // kurangi kuota 1 lalu simpan ke database
        $tiket->decrement('kuota');

        return redirect()->route('tiket.index')->with('sukses', 'Tiket ' . $tiket->nama . ' berhasil dibeli!');
    }

    // validasi isian form, lalu gabungkan checkbox benefit jadi satu teks
    // $tiketLama diisi saat edit, supaya kuota tiket itu sendiri tidak ikut dihitung
    private function ambilData(Request $request, ?Tiket $tiketLama = null)
    {
        $data = $request->validate([
            'event' => 'required',
            'nama'  => 'required',
            'tipe'  => 'required',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:1',
        ]);

        $this->cekKapasitasEvent($data['event'], (int) $data['kuota'], $tiketLama);

        $data['benefit'] = implode(', ', $request->benefit ?? []);
        return $data;
    }

    // VALIDASI KUOTA: total kuota semua tiket 1 event tidak boleh melebihi kapasitas event (Modul A)
    private function cekKapasitasEvent(string $namaEvent, int $kuotaBaru, ?Tiket $tiketLama = null)
    {
        // kalau Modul A (Event) belum ada, lewati pengecekan
        if (! class_exists(\App\Models\Event::class)) {
            return;
        }

        $event = \App\Models\Event::where('nama', $namaEvent)->first();

        // event lama yang tidak ada di tabel events: lewati pengecekan
        if (! $event) {
            return;
        }

        // jumlah kuota tiket lain untuk event yang sama
        $kuotaTerpakai = Tiket::where('event', $namaEvent)
            ->when($tiketLama, fn ($q) => $q->where('id', '!=', $tiketLama->id))
            ->sum('kuota');

        $sisa = $event->kapasitas - $kuotaTerpakai;

        if ($kuotaBaru > $sisa) {
            throw ValidationException::withMessages([
                'kuota' => 'Kuota melebihi kapasitas event "' . $namaEvent . '". Kapasitas ' . $event->kapasitas
                    . ', sudah dipakai tiket lain ' . $kuotaTerpakai . ', jadi kuota maksimal ' . max($sisa, 0) . '.',
            ]);
        }
    }
}
