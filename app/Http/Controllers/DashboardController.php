<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Pemasukan
        $totalPemasukan = Income::sum('jumlah');
        $pemasukanHariIni = Income::whereDate('tanggal_pemasukan', Carbon::today())->sum('jumlah');

        // Pengeluaran
        $totalPengeluaran = Expense::sum('jumlah');
        $pengeluaranHariIni = Expense::whereDate('tanggal_pengeluaran', Carbon::today())->sum('jumlah');

        // Saldo
        $saldo = $totalPemasukan - $totalPengeluaran;

        // Mengirim data ke view
        return view('dashboard', [
            'totalPemasukan' => $totalPemasukan,
            'pemasukanHariIni' => $pemasukanHariIni,
            'totalPengeluaran' => $totalPengeluaran,
            'pengeluaranHariIni' => $pengeluaranHariIni,
            'saldo' => $saldo
        ]);
    }
}