<?php

namespace App\Http\Controllers;

use App\Exports\UangMasukExport;
use App\Exports\UangKeluarExport;
use App\Exports\SaldoExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function uangMasuk()
    {
        return Excel::download(new UangMasukExport, 'uang_masuk_'.date('Ymd_His').'.xlsx');
    }

    public function uangKeluar()
    {
        return Excel::download(new UangKeluarExport, 'uang_keluar_'.date('Ymd_His').'.xlsx');
    }

    public function saldo()
    {
        return Excel::download(new SaldoExport, 'saldo_'.date('Ymd_His').'.xlsx');
    }
}
