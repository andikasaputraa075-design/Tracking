<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Saldo;
use App\Models\UangMasuk;
use App\Models\UangKeluar;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard with system statistics.
     */
    public function index()
    {
        // Gather statistics for admin dashboard
        $totalUsers = User::count();
        $totalSaldo = Saldo::sum('total');
        $totalMasuk = UangMasuk::sum('nominal');
        $totalKeluar = UangKeluar::sum('nominal');
        $totalTransaksi = UangMasuk::count() + UangKeluar::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSaldo',
            'totalMasuk',
            'totalKeluar',
            'totalTransaksi'
        ));
    }
}
