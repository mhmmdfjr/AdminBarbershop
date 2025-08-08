<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::with('categories')->latest()->get();
        return view('incomes.index', compact('incomes'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('incomes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'tanggal_pemasukan' => 'required|date',
            'metode_pembayaran' => 'required|string|in:Tunai,Transfer',
            'keterangan' => 'nullable|string',
        ]);

        // Hitung total biaya dari kategori yang dipilih
        $totalBiaya = Category::whereIn('id', $request->category_ids)->sum('biaya');

        // Gunakan transaction untuk memastikan semua query berhasil
        DB::transaction(function () use ($request, $totalBiaya) {
            $income = Income::create([
                'jumlah' => $totalBiaya,
                'metode_pembayaran' => $request->metode_pembayaran,
                'tanggal_pemasukan' => $request->tanggal_pemasukan,
                'keterangan' => $request->keterangan,
            ]);

            // Lampirkan kategori ke pemasukan yang baru dibuat
            $income->categories()->attach($request->category_ids);
        });

        return redirect()->route('incomes.index')->with('success', 'Data pemasukan berhasil ditambahkan.');
    }

    public function edit(Income $income)
    {
        $categories = Category::all();
        // Ambil ID kategori yang sudah terhubung dengan pemasukan ini
        $selectedCategoryIds = $income->categories->pluck('id')->toArray();
        return view('incomes.edit', compact('income', 'categories', 'selectedCategoryIds'));
    }

    public function update(Request $request, Income $income)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'tanggal_pemasukan' => 'required|date',
            'metode_pembayaran' => 'required|string|in:Tunai,Transfer',
            'keterangan' => 'nullable|string',
        ]);

        $totalBiaya = Category::whereIn('id', $request->category_ids)->sum('biaya');

        DB::transaction(function () use ($request, $income, $totalBiaya) {
            $income->update([
                'jumlah' => $totalBiaya,
                'metode_pembayaran' => $request->metode_pembayaran,
                'tanggal_pemasukan' => $request->tanggal_pemasukan,
                'keterangan' => $request->keterangan,
            ]);

            // Sinkronkan kategori, ini akan otomatis menambah/menghapus relasi
            $income->categories()->sync($request->category_ids);
        });

        return redirect()->route('incomes.index')->with('success', 'Data pemasukan berhasil diperbarui.');
    }

    public function destroy(Income $income)
    {
        $income->delete();
        return redirect()->route('incomes.index')->with('success', 'Data pemasukan berhasil dihapus.');
    }
}
