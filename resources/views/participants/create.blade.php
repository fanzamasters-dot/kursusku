@extends('layouts.app')

@section('title', 'Tambah Participant')

@section('content')
<div style="max-width: 680px">
    <h1 class="h3 mb-3">Tambah Participant</h1>

    <form method="POST" action="{{ route('participants.store') }}"
          enctype="multipart/form-data" class="card card-body">
        @csrf
        @include('participants._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
