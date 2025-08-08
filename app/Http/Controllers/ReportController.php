<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Import PDF Facade

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan dengan filter tanggal.
     */
    public function index(Request $request)
    {
        // Set tanggal default ke bulan ini jika tidak ada input dari user
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        // Ambil data berdasarkan rentang tanggal yang dipilih
        $incomes = Income::with('categories')->whereBetween('tanggal_pemasukan', [$startDate, $endDate])->latest()->get();
        $expenses = Expense::whereBetween('tanggal_pengeluaran', [$startDate, $endDate])->latest()->get();

        // Hitung total
        $totalIncome = $incomes->sum('jumlah');
        $totalExpense = $expenses->sum('jumlah');
        $profit = $totalIncome - $totalExpense;

        return view('laporan.index', compact(
            'incomes', 'expenses', 'totalIncome', 'totalExpense', 'profit', 'startDate', 'endDate'
        ));
    }

    /**
     * Membuat dan mengunduh laporan dalam format PDF.
     */
    public function exportPDF(Request $request)
    {
        // Ambil data dengan logika yang sama seperti method index
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $incomes = Income::with('categories')->whereBetween('tanggal_pemasukan', [$startDate, $endDate])->latest()->get();
        $expenses = Expense::whereBetween('tanggal_pengeluaran', [$startDate, $endDate])->latest()->get();

        $totalIncome = $incomes->sum('jumlah');
        $totalExpense = $expenses->sum('jumlah');
        $profit = $totalIncome - $totalExpense;

        // Siapkan data untuk dikirim ke view PDF
        $data = [
            'incomes' => $incomes,
            'expenses' => $expenses,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'profit' => $profit,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        // Buat nama file PDF
        $fileName = 'Laporan_Keuangan_' . $startDate . '_sampai_' . $endDate . '.pdf';

        // Load view dan data, lalu generate PDF
        $pdf = PDF::loadView('laporan.pdf', $data);

        // Unduh file PDF
        return $pdf->download($fileName);
    }
}
