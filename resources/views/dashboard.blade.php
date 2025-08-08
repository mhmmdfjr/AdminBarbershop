@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin">
        <div class="row">
            <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                <h3 class="font-weight-bold">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <h6 class="font-weight-normal mb-0">Semua sistem berjalan dengan baik!</h6>
            </div>
        </div>
    </div>
</div>

{{-- Card untuk Ringkasan Data --}}
<div class="row">
    <div class="col-md-4 mb-4 stretch-card transparent">
        <div class="card card-tale">
            <div class="card-body">
                <p class="mb-4">Total Pemasukan</p>
                <p class="fs-30 mb-2">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                <p>Pemasukan Hari Ini: Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4 stretch-card transparent">
        <div class="card card-light-danger">
            <div class="card-body">
                <p class="mb-4">Total Pengeluaran</p>
                <p class="fs-30 mb-2">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                <p>Pengeluaran Hari Ini: Rp {{ number_format($pengeluaranHariIni, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4 stretch-card transparent">
        <div class="card card-dark-blue">
            <div class="card-body">
                <p class="mb-4">Total Saldo Bersih</p>
                <p class="fs-30 mb-2">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
                <p>Keuntungan bersih dari operasional</p>
            </div>
        </div>
    </div>
</div>
@endsection