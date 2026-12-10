@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')
<div class="mb-3">
    <div class="small fw-bold text-success text-uppercase">Security &amp; traceability</div>
    <h1 class="h3 mb-1">Audit Log Aktivitas Staff</h1>
    <p class="text-muted mb-0">Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
</div>

<form method="GET" action="{{ route('activity-logs.index') }}" class="card card-body shadow-sm mb-3">
    <div class="row g-3">
        <div class="col-md-3">
            <label for="action" class="form-label">Action</label>
            <select id="action" name="action" class="form-select">
                <option value="">Semua Action</option>
                @foreach ($actions as $a)
                    <option value="{{ $a }}" @selected($action === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="module" class="form-label">Module</label>
            <select id="module" name="module" class="form-select">
                <option value="">Semua Module</option>
                @foreach ($modules as $m)
                    <option value="{{ $m }}" @selected($module === $m)>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="user" class="form-label">User</label>
            <select id="user" name="user" class="form-select">
                <option value="">Semua Staff</option>
                @foreach ($staff as $s)
                    <option value="{{ $s->id }}" @selected((string) $userFilter === (string) $s->id)>
                        {{ $s->name }} ({{ $s->role }})
                    </option>
                @endforeach
                <option value="visitor" @selected($userFilter === 'visitor')>Visitor / System</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="date" class="form-label">Tanggal</label>
            <input type="date" id="date" name="date" value="{{ $date }}" class="form-control">
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
        <button type="submit" class="btn btn-success">Filter Log</button>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Record</th>
                    <th>Deskripsi</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    @php
                        $badge = ['CREATE' => 'success', 'UPDATE' => 'primary', 'DELETE' => 'danger'][$log->action] ?? 'secondary';
                    @endphp
                    <tr>
                        <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $log->user_name }}</div>
                            <small class="text-muted text-capitalize">{{ $log->role }}</small>
                        </td>
                        <td><span class="badge text-bg-{{ $badge }}">{{ $log->action }}</span></td>
                        <td>{{ $log->module }}</td>
                        <td>{{ $log->record_id }}</td>
                        <td>{{ $log->description }}</td>
                        <td class="text-nowrap">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada aktivitas yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <small class="text-muted">Total {{ $logs->total() }} aktivitas</small>
    {{ $logs->links() }}
</div>
@endsection
