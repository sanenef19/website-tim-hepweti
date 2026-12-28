# SIMS SMK HEPWETI CIAMIS

Sistem informasi manajemen sekolah berbasis PHP Native + MySQL.

## Kebutuhan
- PHP 8.1 atau lebih baru (extension PDO MySQL aktif)
- MySQL 5.7+/MariaDB 10.4+
- Apache (XAMPP/Laragon disarankan)
- Browser modern

## Instalasi lokal dengan XAMPP
1. Ekstrak folder `smk_hepweti_ciamis` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu Import, lalu impor file `database/schema.sql`.
5. Buka `config.php`, sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `BASE_URL`.
   - Default XAMPP: host `localhost`, database `db_smk_hepweti`, user `root`, password kosong.
   - Jika folder berada di `htdocs/smk_hepweti_ciamis`, gunakan `BASE_URL='/smk_hepweti_ciamis'`.
6. Buka `http://localhost/smk_hepweti_ciamis`.
7. Login menggunakan akun awal di bawah.

## Akun awal
- Email: `admin@hepweti.sch.id`
- Password: `password`

**PENTING:** segera buat akun admin baru dengan password kuat, lalu ubah/hapus akun awal. Password awal hanya untuk instalasi lokal/demo.

## Modul yang tersedia
- Dashboard dan ringkasan data
- Data siswa, guru, kelas, program keahlian
- Absensi harian
- Input nilai per mata pelajaran/semester
- PKL/Prakerin
- Keuangan/SPP
- Katalog buku perpustakaan
- PPDB online (form publik dan daftar pendaftar admin)
- E-learning (daftar materi dan tautan)
- Manajemen akun admin/guru/siswa
- Laporan ringkasan dengan fitur cetak browser / Save as PDF
- Log aktivitas dasar, CSRF token, prepared statements, password hashing

## Catatan penting sebelum digunakan secara nyata
Ini adalah fondasi aplikasi/MVP yang bisa dijalankan dan dikembangkan, bukan sistem produksi yang sudah diaudit. Sebelum dipakai untuk data siswa sungguhan:
- Ganti kredensial admin bawaan dan kredensial database.
- Aktifkan HTTPS, backup otomatis, dan pembatasan akses server.
- Lengkapi kebijakan privasi, persetujuan wali, dan retensi data.
- Tambahkan relasi data berbasis ID (siswa, kelas, guru), bukan nama teks.
- Tambahkan pembatasan data per akun siswa/guru. Versi awal ini menampilkan daftar modul sesuai peran, tetapi beberapa tampilan siswa masih berupa daftar umum.
- Tambahkan validasi file upload, workflow verifikasi pembayaran, peminjaman/pengembalian buku, penilaian rapor terstruktur, serta ekspor PDF khusus.
- Terapkan pembatasan percobaan login, reset password, dan audit keamanan.

## Struktur folder
```text
smk_hepweti_ciamis/
├── app/
│   ├── auth.php
│   ├── dashboard.php
│   ├── students.php
│   ├── teachers.php
│   ├── classes.php
│   ├── majors.php
│   ├── attendance.php
│   ├── grades.php
│   ├── internships.php
│   ├── payments.php
│   ├── library.php
│   ├── ppdb.php
│   ├── elearning.php
│   ├── reports.php
│   ├── users.php
│   ├── module.php
│   └── helpers.php
├── assets/
│   ├── style.css
│   └── app.js
├── database/
│   └── schema.sql
├── uploads/
├── config.php
├── index.php
└── README.md
```

## PDF
Menu Cetak Laporan menggunakan dialog cetak browser. Pilih printer **Save as PDF**. Untuk PDF otomatis di server, pasang Dompdf via Composer (`composer require dompdf/dompdf`) dan buat template PDF sesuai format rapor/laporan sekolah.
