    @extends('layouts.admin')

    @section('content')
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Manajemen Pemasukan</h4>
                    <a href="{{ route('incomes.create') }}" class="btn btn-primary btn-sm mb-3">
                        <i class="ti-plus"></i> Tambah Pemasukan
                    </a>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kategori Layanan</th>
                                    <th>Jumlah</th>
                                    <th>Metode Bayar</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incomes as $key => $income)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @foreach ($income->categories as $category)
                                                <label class="badge badge-info">{{ $category->nama }}</label>
                                            @endforeach
                                        </td>
                                        <td>Rp {{ number_format($income->jumlah, 0, ',', '.') }}</td>
                                        <td>
                                            @if($income->metode_pembayaran == 'Tunai')
                                                <span class="badge badge-success">{{ $income->metode_pembayaran }}</span>
                                            @else
                                                <span class="badge badge-primary">{{ $income->metode_pembayaran }}</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($income->tanggal_pemasukan)->format('d F Y') }}</td>
                                        <td>
                                            <form action="{{ route('incomes.destroy', $income->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                                <a href="{{ route('incomes.edit', $income->id) }}" class="btn btn-warning btn-sm"><i class="ti-pencil-alt"></i></a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="ti-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data pemasukan.</td>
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
    