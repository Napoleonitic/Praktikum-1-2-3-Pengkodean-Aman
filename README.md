# Modul Praktikum Resilience & Cloud-Native Security

Repositori ini berisi contoh kode untuk Praktikum 1 sampai 3 tentang keamanan cloud-native dan Laravel.

## Struktur File

- `Praktikum1.php`
  - Implementasi contoh `AuthDecisionService` yang sudah diperbaiki menjadi fail-closed.
  - Menunjukkan bahwa jika verifikasi token gagal, akses ditolak.

- `Praktikum2.php`
  - Contoh endpoint Laravel yang aman untuk production.
  - Menampilkan error generic `Internal server error` dan reference `ERR-001`.
  - Simulasi logging tetap dipertahankan.

- `Praktikum3.php`
  - Contoh job Laravel `ChargePaymentJob` dengan retry policy yang lebih aman.
  - Menggunakan `tries = 3` dan `backoff()` dengan interval `[10, 30, 60]`.

## Penjelasan Singkat

### Praktikum 1
- Tema: Fail Open vs Fail Closed.
- Kode awal: bila terjadi exception, akses diberikan.
- Perbaikan: bila exception terjadi, akses ditolak.

### Praktikum 2
- Tema: Safe Error Handling.
- Kode awal: menampilkan pesan error, stack trace, dan konfigurasi database.
- Perbaikan: output ke klien disamarkan, hanya log internal yang menyimpan detail.

### Praktikum 3
- Tema: Retry Storm pada Laravel Queue.
- Kode awal: retry sampai 10 kali tanpa backoff.
- Perbaikan: batasi retry ke 3 kali dan gunakan backoff untuk mencegah overloading.

## Cara Menggunakan

- `Praktikum1.php` dapat dieksekusi dengan autoloader PHP, atau digunakan sebagai contoh kode layanan.
- `Praktikum2.php` adalah contoh definisi route Laravel; tempatkan di file route (`routes/web.php`) jika perlu.
- `Praktikum3.php` adalah contoh job Laravel; gunakan pada aplikasi Laravel dengan job dispatch.

## Catatan

File ini dibuat sebagai demonstrasi konsep untuk praktikum, bukan sebagai aplikasi produksi penuh.
