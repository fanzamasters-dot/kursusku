# UAS Project Akhir 15 - Test Matrix

Isi Actual dan Status SETELAH benar-benar diuji. Jangan menulis Pass untuk tes yang belum dicoba.

## A. Registrasi Visitor ke Course (dari soal)

| No | Pengujian | Hasil yang diharapkan | Actual | Status | Bukti |
|----|-----------|-----------------------|--------|--------|-------|
| 1 | Visitor membuka form pendaftaran (/daftar) tanpa login | Berhasil | | | |
| 2 | Visitor mendaftar Course open | Berhasil | | | |
| 3 | Visitor mencoba Course closed | Ditolak | | | |
| 4 | Email baru | Participant baru dibuat | | | |
| 5 | Email lama | Participant lama digunakan | | | |
| 6 | Participant mendaftar Course yang sama dua kali | Ditolak | | | |
| 7 | Upload JPG/PNG | Berhasil | | | |
| 8 | Upload file bukan gambar (misalnya .pdf / .txt) | Ditolak | | | |
| 9 | Foto Participant diganti | Foto baru tampil | | | |
| 10 | Participant tidak mempunyai foto | Default avatar tampil | | | |
| 11 | Admin membuka data Participant | Foto tampil | | | |

Cara uji Course closed: (a) pilihan "pendaftaran ditutup" tidak bisa dipilih, (b) untuk membuktikan
validasi server, ubah atribut disabled pada option lewat DevTools lalu kirim -> harus ditolak.
Cara uji "Email lama": daftar dua kali dengan email sama ke DUA course berbeda; cek tabel participants
hanya ada satu baris untuk email itu.

## B. Role Admin dan Operator

| No | Pengujian | Hasil yang diharapkan | Actual | Status | Bukti |
|----|-----------|-----------------------|--------|--------|-------|
| 12 | Login Admin (admin / Admin12345) | Menu Akun Staff tampil; tombol Hapus pada Course dan Participant tampil | | | |
| 13 | Login Operator (operator / Operator12345) | Menu Akun Staff TIDAK tampil; tombol Hapus TIDAK tampil | | | |
| 14 | Operator tambah dan edit Course | Berhasil | | | |
| 15 | Operator tambah dan edit Participant | Berhasil | | | |
| 16 | Operator tambah Enrollment | Berhasil | | | |
| 17 | Operator membuka /staff langsung di URL | 403 Akses ditolak | | | |
| 18 | Operator mengirim DELETE course (lewat tombol yang disembunyikan / DevTools) | 403 Akses ditolak | | | |
| 19 | Admin hapus Course/Participant dummy | Berhasil | | | |
| 20 | Admin tambah akun staff baru | Berhasil | | | |
| 21 | Admin mencoba hapus akunnya sendiri | Ditolak | | | |
| 22 | Edit profil dan password sendiri (Admin dan Operator) | Berhasil | | | |
| 23 | Buka /courses tanpa login | Diarahkan ke /login | | | |

## Screenshot yang disarankan (evidence/uas15/)
01-form-publik.png, 02-daftar-berhasil.png, 03-error-course-closed.png, 04-error-email-duplikat-course.png,
05-upload-bukan-gambar.png, 06-participant-foto-admin.png, 07-default-avatar.png, 08-tabel-participants-db.png,
09-admin-course.png (ada tombol Hapus), 10-operator-course.png (tanpa tombol Hapus),
11-403-operator.png, 12-akun-staff-admin.png, 13-dashboard-rbac.png
