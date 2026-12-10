# UAS Project Akhir - Checklist terhadap Instruksi Dosen

Batas pengerjaan: 27 November 2026 23.59. WAJIB diupload ke repo GitHub masing-masing.

| No | Instruksi dosen | Diimplementasikan di | Sudah saya uji? |
|----|-----------------|----------------------|-----------------|
| 1 | Halaman login | /login (auth/login.blade.php) | [ ] |
| 2 | User dan password hash | Hash::make + cast 'hashed'; cek kolom password di tabel users (awalan $2y$) | [ ] |
| 3 | Fitur hiding password | Tombol Lihat/Sembunyikan (auth/_password-field.blade.php) | [ ] |
| 4 | Remember password | Checkbox "Ingat saya" -> Auth::attempt(..., $remember) | [ ] |
| 5 | Forgot password | /forgot-password -> link di storage/logs/laravel.log -> /reset-password/{token} | [ ] |
| 6 | Halaman profil / dashboard setelah login | /dashboard dan /profil | [ ] |
| 7 | Tombol logout / login | Navbar: Login + Daftar (tamu), Logout (setelah login) | [ ] |
| 8 | Tabel user/admin di phpMyAdmin | Tabel users (kolom username, role); akun admin dari AdminSeeder | [ ] |
| 9 | Semua navigasi tetap bisa diakses | Beranda, Kursus, Laporan, Pendaftaran tetap publik | [ ] |
| 10 | Upload ke GitHub | git add . ; git commit ; git push | [ ] |

## Test case
Isi Actual dan Status SETELAH benar-benar dicoba.

| No | Skenario | Expected | Actual | Status |
|----|----------|----------|--------|--------|
| 1 | Daftar akun baru | Akun dibuat, masuk ke dashboard | | |
| 2 | Cek tabel users di phpMyAdmin | Password berupa hash ($2y$...), bukan teks asli | | |
| 3 | Login dengan username | Berhasil, masuk dashboard | | |
| 4 | Login dengan email | Berhasil, masuk dashboard | | |
| 5 | Login password salah | Pesan "Username/email atau password salah." | | |
| 6 | Klik tombol Lihat | Password terlihat; klik lagi tersembunyi | | |
| 7 | Centang Ingat saya lalu login | Cookie remember_web_... terbentuk (DevTools > Application > Cookies) | | |
| 8 | Lupa password dengan email terdaftar | Pesan sukses; link muncul di storage/logs/laravel.log | | |
| 9 | Buka link reset, isi password baru | Password berubah, bisa login dengan password baru | | |
| 10 | Buka /dashboard tanpa login | Diarahkan ke /login | | |
| 11 | Edit profil | Data berubah dan pesan sukses tampil | | |
| 12 | Ubah password di profil | Password berubah (password lama harus benar) | | |
| 13 | Klik Logout | Kembali ke beranda, navbar menampilkan Login/Daftar | | |
| 14 | Menu Beranda, Kursus, Laporan, Pendaftaran | Semua bisa dibuka | | |

## Screenshot yang disarankan (simpan di evidence/uas/)
01-login.png, 02-register.png, 03-lihat-password.png, 04-login-gagal.png, 05-forgot-password.png,
06-log-reset-link.png, 07-reset-password.png, 08-dashboard.png, 09-profil.png, 10-tabel-users.png,
11-logout.png, 12-navigasi.png
