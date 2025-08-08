@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Manajemen Pengeluaran</h4>
                <p class="card-description">
                    Berikut adalah daftar semua pengeluaran yang tercatat.
                </p>
                <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm mb-3">
                    <i class="ti-plus"></i> Tambah Pengeluaran
                </a>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pengeluaran</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($expenses as $key => $expense)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $expense->nama_pengeluaran }}</td>
                                    <td>Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($expense->tanggal_pengeluaran)->format('d F Y') }}</td>
                                    <td>{{ $expense->keterangan ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-warning btn-sm">
                                                <i class="ti-pencil-alt"></i> Edit
                                            </a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="ti-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data pengeluaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
