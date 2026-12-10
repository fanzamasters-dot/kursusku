@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')
<div style="max-width: 680px">
    <h1 class="h3 mb-3">Edit Participant</h1>

    <form method="POST" action="{{ route('participants.update', $participant) }}"
          enctype="multipart/form-data" class="card card-body">
        @csrf
        @method('PUT')
        @include('participants._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('participants.show', $participant) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
