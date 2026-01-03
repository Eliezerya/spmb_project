# SPMB - PHP + MySQL (Simple)

Instruksi singkat untuk menjalankan:

1. Install XAMPP atau environment PHP+MySQL.
2. Salin folder project ke `htdocs/spmb` (atau letakkan di web root).
3. Buat database `spmb_db` dan import `database.sql`.
4. Edit `config.php` sesuaikan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
5. Buat folder `uploads` di root project dan beri permission write.
6. Buka `http://localhost/spmb`.

Fitur:
- Registrasi user
- Login
- Role: user, admin, superadmin
- Formulir pendaftaran (upload dokumen)
- Dashboard user / admin / superadmin
- Laporan (CSV)

Catatan keamanan:
- Kode ini dibuat untuk tugas kampus. Jangan deploy ke production tanpa audit keamanan.
- Pastikan folder uploads tidak dieksekusi sebagai PHP.
