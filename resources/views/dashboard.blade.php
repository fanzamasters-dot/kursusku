@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
@php
    $isAdmin = $user->isAdmin();

    // --- data grafik 1 (bar) ---
    $barMax = max($perCourse->max('enrollments_count') ?? 0, 1);

    // --- data grafik 2 (line, SVG dihitung di sini) ---
    $labels = array_keys($trend);
    $vals = array_values($trend);
    $lineMax = max(max($vals), 1);
    $n = count($vals);
    $pts = [];
    foreach ($vals as $i => $v) {
        $pts[] = [
            'x' => round(30 + ($n > 1 ? $i * (300 / ($n - 1)) : 0), 1),
            'y' => round(150 - ($v / $lineMax) * 110, 1),
            'v' => $v,
            'label' => $labels[$i],
        ];
    }
    $poly = collect($pts)->map(fn ($p) => $p['x'] . ',' . $p['y'])->implode(' ');

    $rbac = [
        ['Lihat dashboard & data operasional', true, true],
        ['Tambah / edit Course & Participant', true, true],
        ['Tambah Enrollment', true, true],
        ['Delete Course & Participant', true, false],
        ['Kelola akun Admin / Operator', true, false],
        ['Edit profil & password sendiri', true, true],
    ];
@endphp

<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <div class="small fw-bold text-success text-uppercase">
            Staff dashboard
            <span class="badge text-bg-{{ $isAdmin ? 'dark' : 'info' }}">{{ ucfirst($user->role) }}</span>
        </div>
        <h1 class="h3 mb-1">Selamat datang, {{ $user->name }}</h1>
        <p class="text-muted mb-0">Dashboard operasional dan analitik KursusKu berdasarkan data database.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-dark btn-sm">Edit Profil</a>
        <a href="{{ route('courses.create') }}" class="btn btn-success btn-sm">Tambah Course</a>
        <a href="{{ route('participants.create') }}" class="btn btn-outline-success btn-sm">Tambah Participant</a>
        <a href="{{ route('enrollments.create') }}" class="btn btn-outline-secondary btn-sm">Tambah Enrollment</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach ($counters as $label => $value)
        <div class="col-6 col-md-3">
            <div class="d-flex justify-content-between border-bottom pb-1">
                <span class="text-muted">{{ $label }}</span>
                <strong>{{ $value }}</strong>
            </div>
        </div>
    @endforeach
</div>

<div class="small fw-bold text-success text-uppercase">Advanced analytics</div>
<h2 class="h4 mb-3">Ringkasan Analitik</h2>

{{-- KPI --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Enrollment Bulan Ini</div>
            <div class="fs-3 fw-bold">{{ $kpi['thisMonth'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Course Paling Diminati</div>
            <div class="fs-5 fw-bold">{{ $kpi['topCourse'] }}</div>
            <div class="small text-muted">{{ $kpi['topCount'] }} enrollment</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Rata-rata Enrollment / Course</div>
            <div class="fs-3 fw-bold">{{ number_format($kpi['average'], 1, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Pemakaian Total Kuota</div>
            <div class="fs-3 fw-bold">{{ number_format($kpi['quotaUse'], 1, ',', '.') }}%</div>
        </div></div>
    </div>
</div>

{{-- Grafik --}}
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h3 class="h6 mb-0">Enrollment per Course</h3>
            <p class="small text-muted">Membandingkan jumlah enrollment pada maksimal delapan course teratas.</p>

            @forelse ($perCourse as $c)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small">
                        <span>{{ $c->name }}</span><strong>{{ $c->enrollments_count }}</strong>
                    </div>
                    <div class="progress" style="height:10px">
                        <div class="progress-bar" role="progressbar"
                             style="width: {{ round($c->enrollments_count / $barMax * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada data.</p>
            @endforelse
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h3 class="h6 mb-0">Trend Enrollment 6 Bulan</h3>
            <p class="small text-muted">Perkembangan jumlah pendaftaran berdasarkan waktu.</p>

            <svg viewBox="0 0 360 190" class="w-100" role="img" aria-label="Trend enrollment 6 bulan terakhir">
                <line x1="30" y1="150" x2="330" y2="150" stroke="#dee2e6"/>
                <polyline points="{{ $poly }}" fill="none" stroke="#0f766e" stroke-width="2.5"/>
                @foreach ($pts as $p)
                    <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="4" fill="#0f766e"/>
                    <text x="{{ $p['x'] }}" y="{{ $p['y'] - 9 }}" text-anchor="middle" font-size="11">{{ $p['v'] }}</text>
                    <text x="{{ $p['x'] }}" y="172" text-anchor="middle" font-size="10" fill="#6c757d">{{ $p['label'] }}</text>
                @endforeach
            </svg>
        </div></div>
    </div>
</div>

{{-- Course hampir penuh --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h3 class="h6 mb-0">Course Hampir Penuh</h3>
        <p class="small text-muted">Course open dengan keterisian minimal 80%.</p>

        @forelse ($nearlyFull as $c)
            <div class="d-flex justify-content-between border-top py-2">
                <span>{{ $c->name }}</span>
                <span class="text-muted">{{ $c->enrollments_count }} / {{ $c->quota }}
                    ({{ round($c->enrollments_count / $c->quota * 100) }}%)</span>
            </div>
        @empty
            <p class="text-muted mb-0">Belum ada course yang hampir penuh.</p>
        @endforelse
    </div>
</div>

{{-- Hak akses (tugas UAS 15) --}}
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
            <div>
                <div class="small fw-bold text-success text-uppercase">Role based access control</div>
                <h3 class="h6 mb-0">Hak akses {{ $isAdmin ? 'Admin' : 'Operator' }}</h3>
            </div>
            @if ($isAdmin)
                <div class="d-flex gap-2">
                    <a href="{{ route('staff.index') }}" class="btn btn-outline-success btn-sm">Kelola Akun Staff</a>
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary btn-sm">Audit Log</a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small text-uppercase"><th>Fitur</th><th>Admin</th><th>Operator</th></tr>
                </thead>
                <tbody>
                    @foreach ($rbac as [$feature, $admin, $operator])
                        <tr>
                            <td>{{ $feature }}</td>
                            <td>{{ $admin ? 'Ya' : 'Tidak' }}</td>
                            <td>{{ $operator ? 'Ya' : 'Tidak' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
