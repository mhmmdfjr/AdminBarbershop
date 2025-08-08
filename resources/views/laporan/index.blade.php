@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Laporan Keuangan</h4>
        <p class="card-description">Filter laporan berdasarkan rentang tanggal.</p>

        <form method="GET" action="{{ route('laporan.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center mt-2">
                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                    <a href="{{ route('laporan.exportPDF', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success" target="_blank">
                        <i class="ti-printer"></i> Ekspor PDF
                    </a>
                </div>
            </div>
        </form>

        <div class="row">
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="mb-4 text-white">Total Pemasukan</h5>
                        <h3 class="mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="mb-4 text-white">Total Pengeluaran</h5>
                        <h3 class="mb-0">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="mb-4 text-white">Keuntungan Bersih</h5>
                        <h3 class="mb-0">Rp {{ number_format($profit, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="mt-4">Detail Pemasukan</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori Layanan</th>
                        <th>Metode Bayar</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($incomes as $key => $income)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($income->tanggal_pemasukan)->format('d F Y') }}</td>
                            <td>
                                @foreach ($income->categories as $category)
                                    <label class="badge badge-info">{{ $category->nama }}</label>
                                @endforeach
                            </td>
                            <td>{{ $income->metode_pembayaran }}</td>
                            <td class="text-right">Rp {{ number_format($income->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data pemasukan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h5 class="mt-5">Detail Pengeluaran</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Pengeluaran</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                     @forelse ($expenses as $key => $expense)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($expense->tanggal_pengeluaran)->format('d F Y') }}</td>
                            <td>{{ $expense->nama_pengeluaran }}</td>
                            <td class="text-right">Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data pengeluaran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
