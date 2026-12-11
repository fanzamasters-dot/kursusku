@php $u = auth()->user(); @endphp
<nav class="navbar navbar-expand-lg kk-nav">
    <div class="container">
        <a class="kk-brand" href="{{ route('home') }}">
            <span class="kk-brand-mark">K</span>KursusKu
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Beranda</a>
                </li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('registration.*') ? 'active' : '' }}"
                           href="{{ route('registration.create') }}">Daftar Kursus</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-success btn-sm" href="{{ route('login') }}">Login Staff</a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                           href="{{ route('courses.index') }}">Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('participants.*') ? 'active' : '' }}"
                           href="{{ route('participants.index') }}">Participant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}"
                           href="{{ route('enrollments.index') }}">Enrollment</a>
                    </li>

                    @if ($u->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}"
                               href="{{ route('staff.index') }}">Akun Staff</a>
                        </li>
                    @endif

                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle kk-userpill" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            {{ $u->name }}
                            <span class="badge text-bg-{{ $u->isAdmin() ? 'danger' : 'info' }}">{{ ucfirst($u->role) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-1 small text-muted">{{ $u->email }}</li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            @if ($u->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('staff.index') }}">Kelola Akun Staff</a></li>
                                <li><a class="dropdown-item" href="{{ route('activity-logs.index') }}">Audit Log</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
