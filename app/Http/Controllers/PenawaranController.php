<?php

namespace App\Http\Controllers;

use App\Models\Penawaran;
use App\Models\TawaranMitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenawaranController
{
    public function form(Request $request)
    {
        return view('pages.penawaran', ['awal' => $request->only('luas', 'lantai', 'konsep', 'total')]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'layanan' => ['required', Rule::in(config('rumahgue.layanan'))],
            'provinsi' => ['required', Rule::in(array_keys(config('rumahgue.provinsi')))],
            'luas_tanah' => 'nullable|integer|min:1|max:100000',
            'lantai' => 'nullable|integer|min:1|max:10',
            'konsep' => 'nullable|string|max:50',
            'estimasi' => 'nullable|integer|min:0|max:1000000000000',
            'catatan' => 'nullable|string|max:2000',
        ], [
            'layanan.*' => 'Pilih layanan yang dibutuhkan.',
            'provinsi.*' => 'Pilih provinsi lokasi rumah.',
            '*.integer' => 'Isi dengan angka saja.',
            'catatan.max' => 'Catatan maksimal 2.000 huruf.',
        ]);

        Penawaran::create($data + ['id_member' => $request->user()->id]);

        return redirect()->route('profil')->with('sukses', 'Permintaan terkirim. Tawaran dari mitra akan muncul di halaman ini.');
    }

    public function pilih(Request $request, TawaranMitra $tawaran)
    {
        abort_unless($tawaran->penawaran->id_member === $request->user()->id, 403);

        DB::transaction(function () use ($tawaran) {
            TawaranMitra::where('id_penawaran', $tawaran->id_penawaran)->update(['dipilih' => false]);
            $tawaran->update(['dipilih' => true]);
        });

        return back()->with('sukses', 'Mitra dipilih. Mereka sekarang bisa melihat nomor teleponmu.');
    }

    // ===== Dashboard mitra =====
    public function dashboard(Request $request)
    {
        $mitra = $request->user()->mitra;

        if (!$mitra) {
            return redirect()->route('profil')->withErrors(['mitra' => 'Halaman itu khusus akun mitra.']);
        }

        return view('pages.mitra', [
            'mitra' => $mitra,
            'permintaan' => $this->untukMitra($mitra)->with('member')->latest()->paginate(10),
            'tawaranSaya' => TawaranMitra::where('id_mitra', $mitra->id)->get()->keyBy('id_penawaran'),
        ]);
    }

    public function tawar(Request $request, Penawaran $penawaran)
    {
        $mitra = $request->user()->mitra;
        abort_unless($mitra && $this->untukMitra($mitra)->whereKey($penawaran->id)->exists(), 403);

        $data = $request->validate([
            'harga' => 'required|integer|min:1|max:1000000000000',
            'pesan' => 'required|string|max:2000',
        ], [
            'harga.*' => 'Isi harga dengan angka saja.',
            'pesan.*' => 'Isi pesan untuk calon pelanggan (maksimal 2.000 huruf).',
        ]);

        $lama = TawaranMitra::where('id_penawaran', $penawaran->id)->where('id_mitra', $mitra->id)->first();
        if ($lama?->dipilih) {
            return back()->withErrors(['harga' => 'Tawaran yang sudah dipilih tidak bisa diubah.']);
        }

        TawaranMitra::updateOrCreate(['id_penawaran' => $penawaran->id, 'id_mitra' => $mitra->id], $data);

        return back()->with('sukses', 'Tawaran terkirim.');
    }

    private function untukMitra($mitra)
    {
        return Penawaran::where('layanan', $mitra->desk_layanan)
            ->where('provinsi', $mitra->jangkauan_provinsi)
            ->where('id_member', '!=', $mitra->id_member);
    }
}
