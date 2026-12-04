NILAM FOTO STUDIO
SISTEM INFORMASI PEMESANAN JASA FOTO STUDIO BERBASIS WEB

Teknologi: PHP Native, MySQL, Bootstrap 5, CSS, dan JavaScript.

CARA INSTALASI
1. Ekstrak folder pemesanan_foto_studio ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu pilih file database.sql di folder proyek.
5. Pastikan database db_nilam_foto_studio berhasil dibuat.
6. Buka http://localhost/pemesanan_foto_studio/

LOGIN ADMIN AWAL
Alamat   : http://localhost/pemesanan_foto_studio/admin/login.php
Username : admin
Password : admin123

KETERANGAN
- Pelanggan tidak perlu masuk atau membuat akun.
- Admin wajib masuk menggunakan username dan kata sandi.
- Pelanggan dapat melihat layanan, membuat pemesanan, dan memeriksa status menggunakan kode pemesanan.
- Admin dapat mengelola layanan dan memperbarui status pemesanan.
- Pengaturan koneksi basis data berada di config/koneksi.php.
- Pengaturan awal XAMPP: pengguna root tanpa kata sandi.
- Ganti kata sandi admin sebelum situs digunakan secara publik.

Catatan: Nama basis data tetap db_nilam_foto_studio pada konfigurasi dan file SQL.
