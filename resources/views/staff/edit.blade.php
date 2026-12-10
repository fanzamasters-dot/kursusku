@extends('layouts.app')

@section('title', 'Edit Akun Staff')

@section('content')
<div style="max-width: 640px">
    <h1 class="h3 mb-3">Edit Akun Staff</h1>

    <form method="POST" action="{{ route('staff.update', $user) }}" class="card card-body">
        @csrf
        @method('PUT')
        @include('staff._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
