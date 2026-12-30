@extends('layouts.admin')
@section('title', 'Edit Pengguna — Admin')
@section('nav-users', 'is-active')
@section('content')
    <div class="admin-page-heading"><div><span class="section-kicker">Pengguna</span><h1>Edit pengguna</h1></div><a class="btn btn-pet-outline" href="{{ route('admin.users.index') }}">Kembali</a></div>
    <section class="admin-panel admin-form-panel">
        <form method="POST" action="{{ route('admin.users.update', ['user' => $user]) }}">
            @csrf @method('PATCH')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="userName">Nama</label><input class="form-control" id="userName" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="userEmail">Email</label><input class="form-control" id="userEmail" name="email" type="email" value="{{ old('email', $user->email) }}" required>@error('email')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="userPassword">Password baru <span class="text-muted">(opsional)</span></label><input class="form-control" id="userPassword" name="password" type="password">@error('password')<div class="checkout-error">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="userPasswordConfirmation">Konfirmasi password</label><input class="form-control" id="userPasswordConfirmation" name="password_confirmation" type="password"></div>
                <div class="col-12"><div class="form-check"><input class="form-check-input" id="userAdmin" name="is_admin" type="checkbox" value="1" @checked(old('is_admin', $user->is_admin))><label class="form-check-label" for="userAdmin">Jadikan admin</label></div></div>
                <div class="col-12"><button class="btn btn-pet-primary" type="submit">Simpan perubahan</button></div>
            </div>
        </form>
    </section>
@endsection
