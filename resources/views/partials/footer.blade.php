<footer class="kk-footer">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-md-6">
                <a class="kk-brand mb-2" href="{{ route('home') }}">
                    <span class="kk-brand-mark">K</span>KursusKu
                </a>
                <p class="text-muted mb-0" style="max-width: 44ch">
                    Kelas pemrograman web untuk mahasiswa. Pilih kelas, isi formulir, lalu mulai belajar.
                </p>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold mb-2">Pengunjung</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('registration.create') }}">Daftar kursus</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold mb-2">Staff</div>
                <ul class="list-unstyled mb-0">
                    @auth
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('courses.index') }}">Kelola course</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Login staff</a></li>
                    @endauth
                </ul>
            </div>
        </div>
        <hr>
        <div class="small text-muted">&copy; {{ date('Y') }} KursusKu</div>
    </div>
</footer>
