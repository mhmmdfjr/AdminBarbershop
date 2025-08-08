    <!DOCTYPE html>
    <html>
    <head>
        <title>Laporan Keuangan</title>
        <style>
            body { font-family: sans-serif; margin: 0; padding: 0; }
            .header { text-align: center; margin-bottom: 20px; }
            .header h1 { margin: 0; }
            .header p { margin: 5px 0; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            table, th, td { border: 1px solid #ddd; }
            th, td { padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
            .summary { margin-bottom: 20px; }
            .summary p { margin: 5px 0; }
            .text-right { text-align: right; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>Laporan Keuangan Barbershop</h1>
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
        </div>

        <div class="summary">
            <p><strong>Total Pemasukan:</strong> Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p><strong>Total Pengeluaran:</strong> Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p><strong>Keuntungan Bersih:</strong> Rp {{ number_format($profit, 0, ',', '.') }}</p>
        </div>

        <h3>Detail Pemasukan</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incomes as $key => $income)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($income->tanggal_pemasukan)->format('d-m-Y') }}</td>
                    <td>
                        @foreach($income->categories as $category)
                            {{ $category->nama }}{{ !$loop->last ? ',' : '' }}
                        @endforeach
                    </td>
                    <td class="text-right">Rp {{ number_format($income->jumlah, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h3>Detail Pengeluaran</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pengeluaran</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $key => $expense)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($expense->tanggal_pengeluaran)->format('d-m-Y') }}</td>
                    <td>{{ $expense->nama_pengeluaran }}</td>
                    <td class="text-right">Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </body>
    </html>
    