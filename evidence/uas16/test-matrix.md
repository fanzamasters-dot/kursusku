# UAS Project Akhir 16 - Test Matrix

Isi Actual dan Status SETELAH benar-benar diuji (jangan menulis Pass untuk yang belum dicoba).

## A. Audit Log

| No | Pengujian | Hasil yang diharapkan | Actual | Status | Bukti |
|----|-----------|-----------------------|--------|--------|-------|
| 1 | Admin membuat Course | Audit CREATE (module Course) tercatat | | | |
| 2 | Admin mengubah Participant | Audit UPDATE (module Participant) tercatat | | | |
| 3 | Admin menghapus data (Course/Participant dummy) | Audit DELETE tercatat | | | |
| 4 | Operator melakukan aktivitas (tambah/edit data) | Nama Operator dan role operator tercatat | | | |
| 5 | Admin menambah Enrollment | Audit CREATE (module Enrollment) tercatat | | | |
| 6 | Audit Log difilter (Action / Module / User / Tanggal) | Data sesuai filter | | | |
| 7 | Operator membuka /admin/activity-logs | 403 (hanya Admin) | | | |

## B. Course: deskripsi, cover, icon, video

| No | Pengujian | Hasil yang diharapkan | Actual | Status | Bukti |
|----|-----------|-----------------------|--------|--------|-------|
| 8 | Halaman Course menampilkan minimal 10 course | Minimal 10 course tampil (dengan icon) | | | |
| 9 | Admin/Operator edit course (deskripsi, cover, icon, video) | Tampilan course berubah beserta detailnya | | | |
| 10 | Upload cover berformat salah / terlalu besar | Ditolak dengan pesan error | | | |
| 11 | Course tanpa cover/icon | Cover dan icon bawaan tampil | | | |
| 12 | Video diputar di halaman detail | Video bisa diputar | | | |

## C. Dashboard analitik

| No | Pengujian | Hasil yang diharapkan | Actual | Status | Bukti |
|----|-----------|-----------------------|--------|--------|-------|
| 13 | Dashboard dibuka | KPI berasal dari database | | | |
| 14 | Grafik 1: Enrollment per Course | Angka sesuai database (cek di phpMyAdmin) | | | |
| 15 | Grafik 2: Trend Enrollment 6 bulan | Angka sesuai database | | | |
| 16 | Tambah Enrollment lalu buka dashboard lagi | KPI dan grafik ikut berubah | | | |

## Screenshot yang disarankan (evidence/uas16/)
01-audit-log.png, 02-audit-filter.png, 03-audit-operator.png, 04-course-list-10.png,
05-course-edit-upload.png, 06-course-detail-video.png, 07-dashboard-kpi-grafik.png,
08-dashboard-setelah-berubah.png, 09-tabel-activity-logs-db.png
