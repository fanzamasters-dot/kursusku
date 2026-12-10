@extends('layouts.app')

@section('title', 'Akun Staff - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="small fw-bold text-success text-uppercase">Role based access control</div>
        <h1 class="h3 mb-1">Akun Staff</h1>
        <p class="text-muted mb-0">Hanya Admin yang dapat mengelola akun Admin dan Operator.</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-success">Tambah Akun</a>
</div>

@if ($errors->has('delete'))
    <div class="alert alert-danger">{{ $errors->first('delete') }}</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $staff)
                    <tr>
                        <td>{{ $staff->name }}
                            @if ($staff->id === auth()->id()) <span class="badge text-bg-light">Anda</span> @endif
                        </td>
                        <td>{{ $staff->username }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>
                            <span class="badge text-bg-{{ $staff->isAdmin() ? 'danger' : 'info' }}">
                                {{ ucfirst($staff->role) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('staff.edit', $staff) }}"
                                   class="btn btn-sm btn-outline-success">Edit</a>
                                @if ($staff->id !== auth()->id())
                                    <form method="POST" action="{{ route('staff.destroy', $staff) }}"
                                          onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
