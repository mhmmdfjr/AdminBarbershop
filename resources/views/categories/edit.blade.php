@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Kategori Layanan</h4>
                <p class="card-description">
                    Ubah data pada form di bawah ini.
                </p>
                <form class="forms-sample" action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="nama">Nama Layanan</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Contoh: Cukur Rambut Dewasa" value="{{ old('nama', $category->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="biaya">Biaya (Rp)</label>
                        <input type="number" class="form-control @error('biaya') is-invalid @enderror" id="biaya" name="biaya" placeholder="Contoh: 30000" value="{{ old('biaya', $category->biaya) }}" required>
                        @error('biaya')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Simpan Perubahan</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
