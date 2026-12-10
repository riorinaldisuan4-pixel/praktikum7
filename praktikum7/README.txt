LATIHAN MANDIRI PERTEMUAN 7 - DATABASE MYSQL DAN PDO

File dalam folder:
1. index.php    : menampilkan daftar produk laptop dari database.
2. koneksi.php  : menghubungkan PHP dengan MySQL menggunakan PDO.
3. query.sql    : membuat database, tabel produk, dan mengisi contoh data laptop.

CARA MENJALANKAN:
1. Ekstrak folder Latihan_Mandiri_Laptop.
2. Pindahkan folder tersebut ke C:\xampp\htdocs\
3. Buka XAMPP, aktifkan Apache dan MySQL.
4. Buka http://localhost/phpmyadmin
5. Pilih menu Import, pilih file query.sql, lalu klik Import/Go.
6. Buka browser dan akses:
   http://localhost/Latihan_Mandiri_Laptop/

Catatan:
- Pengaturan koneksi menggunakan username root dan password kosong, sesuai pengaturan umum XAMPP.
- Jika MySQL Anda memakai password, ubah variabel $password di koneksi.php.
- File query.sql cukup diimpor satu kali agar data contoh tidak bertambah berulang.
