@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Data Pengeluaran</h4>
                <p class="card-description">
                    Ubah data pada form di bawah ini.
                </p>
                <form class="forms-sample" action="{{ route('expenses.update', $expense->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="nama_pengeluaran">Nama Pengeluaran</label>
                        <input type="text" class="form-control @error('nama_pengeluaran') is-invalid @enderror" id="nama_pengeluaran" name="nama_pengeluaran" placeholder="Contoh: Beli Shampo, Bayar Listrik" value="{{ old('nama_pengeluaran', $expense->nama_pengeluaran) }}" required>
                        @error('nama_pengeluaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah (Rp)</label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" placeholder="Contoh: 50000" value="{{ old('jumlah', $expense->jumlah) }}" required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pengeluaran">Tanggal Pengeluaran</label>
                        <input type="date" class="form-control @error('tanggal_pengeluaran') is-invalid @enderror" id="tanggal_pengeluaran" name="tanggal_pengeluaran" value="{{ old('tanggal_pengeluaran', $expense->tanggal_pengeluaran) }}" required>
                        @error('tanggal_pengeluaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan (Opsional)</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="4">{{ old('keterangan', $expense->keterangan) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Simpan Perubahan</button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
