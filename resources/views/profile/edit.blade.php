@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Informasi Profil</h4>
                <p class="card-description">
                    Perbarui informasi profil dan alamat email akun Anda.
                </p>

                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success">
                        Profil berhasil disimpan.
                    </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}" class="forms-sample">
                    @csrf
                    @method('patch')

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
                         @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Perbarui Password</h4>
                <p class="card-description">
                    Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
                </p>

                 @if (session('status') === 'password-updated')
                    <div class="alert alert-success">
                        Password berhasil disimpan.
                    </div>
                @endif

                <form method="post" action="{{ route('password.update') }}" class="forms-sample">
                    @csrf
                    @method('put')

                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
                        @error('current_password', 'updatePassword')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input id="password" name="password" type="password" class="form-control" autocomplete="new-password">
                        @error('password', 'updatePassword')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                         @error('password_confirmation', 'updatePassword')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
