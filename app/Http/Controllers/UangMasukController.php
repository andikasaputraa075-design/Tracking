<?php

namespace App\Http\Controllers;

use App\Models\Saldo;
use App\Models\UangMasuk;
use Illuminate\Http\Request;
use App\Exports\UangMasukExport;
use Maatwebsite\Excel\Facades\Excel;

class UangMasukController extends Controller
{
    public function export_excel() 
    {
        return Excel::download(new UangMasukExport, 'uang-masuk.xlsx');
    }

    public function index(Request $request)
    {
        $query = UangMasuk::with('saldo');
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('keterangan', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('saldo', function($q) use ($search) {
                      $q->where('nama_e_wallet', 'LIKE', '%' . $search . '%');
                  });
        }
        
        $uangmasuk = $query->latest()->get();
        return view('uangmasuk.index', compact('uangmasuk'));
    }

    public function create()
    {
        $saldo = Saldo::all();
        return view('uangmasuk.create', compact('saldo'));
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'id_saldo' => 'required|exists:saldos,id',
            'nominal' => 'required|numeric',
            'tanggal_uang_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $saldo = Saldo::findOrFail($request->id_saldo);
        $saldo->total += $request->nominal; // update total saldo
        $saldo->save();

        // Simpan data transaksi; isi juga kolom lama "saldo_id" agar tidak error
        UangMasuk::create([
            'id_saldo' => $request->id_saldo,
            'saldo_id' => $request->id_saldo,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'tanggal_uang_masuk' => $request->tanggal_uang_masuk,
        ]);

        return redirect()->route('uangmasuk.index')->with('success', 'Data masuk, mantap!');
    }

    public function edit($id)
    {
        $uangmasuk = UangMasuk::findOrFail($id);
        $saldo = Saldo::all();
        return view('uangmasuk.edit', compact('uangmasuk', 'saldo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_saldo' => 'required|exists:saldos,id',
            'nominal' => 'required|numeric',
            'tanggal_uang_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $uangmasuk = UangMasuk::findOrFail($id);
        $nominalBaru = $request->nominal;

        // Kurangi saldo lama
        $saldoLama = Saldo::findOrFail($uangmasuk->id_saldo);
        $saldoLama->total -= $uangmasuk->nominal;
        $saldoLama->save();

        // Update transaksi (jangan lupa juga kolom legacy)
        $uangmasuk->update([
            'id_saldo' => $request->id_saldo,
            'saldo_id' => $request->id_saldo,
            'nominal' => $nominalBaru,
            'keterangan' => $request->keterangan,
            'tanggal_uang_masuk' => $request->tanggal_uang_masuk,
        ]);

        // Tambah ke saldo baru
        $saldoBaru = Saldo::findOrFail($request->id_saldo);
        $saldoBaru->total += $nominalBaru;
        $saldoBaru->save();

        return redirect()->route('uangmasuk.index')->with('success', 'Berhasil! Data diperbarui dan saldo disesuaikan.');
    }

    public function destroy($id)
    {
        $uangmasuk = UangMasuk::findOrFail($id);
        $saldo = Saldo::findOrFail($uangmasuk->id_saldo);
        $saldo->total -= $uangmasuk->nominal;
        $saldo->save();

        $uangmasuk->delete();
        return redirect()->route('uangmasuk.index')->with('success', 'Data berhasil dihapus!');
    }

    public function show($id)
    {
        $uangmasuk = UangMasuk::with('saldo')->findOrFail($id);
        return view('uangmasuk.show', compact('uangmasuk'));
    }
}