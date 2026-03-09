<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Saldo;
use App\Models\UangMasuk;
use App\Models\UangKeluar;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // gather basic summary statistics for dashboard
        $totalSaldo = Saldo::sum('total');
        $totalMasuk = UangMasuk::sum('nominal');
        $totalKeluar = UangKeluar::sum('nominal');

        return view('home', compact('totalSaldo', 'totalMasuk', 'totalKeluar'));
    }
}
