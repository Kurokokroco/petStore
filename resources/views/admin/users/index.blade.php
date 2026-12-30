@extends('layouts.admin')
@section('title', 'Manajemen Pengguna — Admin')
@section('nav-users', 'is-active')
@section('content')
    <div class="admin-page-heading">
        <div><span class="section-kicker">Akun</span><h1>Pengguna</h1></div>
        <a class="btn btn-pet-primary" href="{{ route('admin.users.create') }}">Tambah pengguna</a>
    </div>
    <div class="admin-panel admin-table-panel">
        <div class="table-responsive">
            <table class="table align-middle admin-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td><td>{{ $user->email }}</td>
                            <td><span class="admin-status {{ $user->is_admin ? 'status-completed' : '' }}">{{ $user->is_admin ? 'Admin' : 'Pelanggan' }}</span></td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <a class="admin-action-link" href="{{ route('admin.users.edit', ['user' => $user]) }}">Edit</a>
                                @if ((int) $user->id !== (int) auth()->id())
                                    <form class="d-inline" method="POST" action="{{ route('admin.users.destroy', ['user' => $user]) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button class="admin-action-danger" type="submit">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages()) <div class="catalog-pagination">{{ $users->links('pagination::bootstrap-5') }}</div> @endif
    </div>
@endsection
