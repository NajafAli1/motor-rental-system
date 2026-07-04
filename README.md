# Sistem Rental Motor — UAS PBO

Project ini hasil konversi dari sistem laundry yang sudah kamu buat sebelumnya,
dengan semua konsep OOP yang sama, hanya domain datanya diganti jadi rental motor.

## Cara menjalankan (XAMPP / Laragon)

1. Copy semua file `.php` ke folder project kamu (htdocs/laragon www).
2. Buka phpMyAdmin → tab **SQL** → buat database baru atau langsung import
   file `db_rental_motor.sql` (tab **Impor**). File ini sudah membuat
   database `db_rental_motor` + tabel + 5 data motor contoh.
3. Cek `Koneksi.php` — kalau MySQL kamu pakai password, isi di properti `$pass`.
   Default-nya sama seperti project laundry kamu (`root` tanpa password).
4. Buka `index.php` lewat browser. Selesai.

## Mapping konsep dari versi Laundry → Rental Motor

| Laundry (sebelumnya)              | Rental Motor (sekarang)                          |
|------------------------------------|---------------------------------------------------|
| `Pelanggan` (nama, no_hp)          | `Pelanggan` — tetap sama, dipakai sebagai penyewa  |
| `Layanan` (abstract)               | `JenisMotor` (abstract)                            |
| `LayananReguler` / `LayananEkspres`| `MotorMatic` (Rp 50rb/hari) / `MotorManual` (Rp 75rb/hari) |
| `hitungTotal(float $berat)`        | `hitungTotal(int $lamaSewa)`                       |
| —                                   | `Motor` (BARU) — data unit motor: plat nomor, merk, jenis, status |
| `Transaksi` (Pelanggan + Layanan)  | `Transaksi` (Pelanggan + **Motor**), tambah field lama_sewa, tanggal_sewa, tanggal_kembali |
| Status: Diproses/Selesai/Diambil   | Status: **Disewa** / **Dikembalikan**              |
| `CetakNota`                         | `CetakNota` — sama, isinya disesuaikan jadi nota sewa |
| `Koneksi` (Singleton)               | `Koneksi` — sama, ganti nama database              |
| `TransaksiController`               | `TransaksiController` — tambah CRUD motor + method `kembalikanMotor()` |

## Fitur yang ada

- **Tambah data motor** (plat nomor, merk, jenis Matic/Manual) — tarif otomatis
  mengikuti jenisnya lewat Polymorphism.
- **Data motor** — tabel semua motor + status, motor yang masih disewa tidak
  bisa dihapus.
- **Tambah transaksi sewa** — pilih penyewa, pilih motor yang masih *Tersedia*,
  input lama sewa (hari). Total harga dihitung otomatis.
- **Kembalikan motor** — tombol di tabel transaksi, otomatis ubah status
  transaksi jadi "Dikembalikan" dan motor balik jadi "Tersedia".
- **Cetak nota** sewa per transaksi.
- **Hapus transaksi / hapus motor.**
- Dashboard ringkasan: total motor, motor tersedia, motor disewa, total
  pendapatan.

## Konsep OOP yang dipakai (sama seperti versi laundry)

- **Encapsulation** — semua properti di `Pelanggan`, `Motor`, `Transaksi` private.
- **Abstract Class + Inheritance** — `JenisMotor` ➜ `MotorMatic`, `MotorManual`.
- **Polymorphism** — `hitungTotal()` beda implementasi per kelas anak, dipanggil
  lewat factory `buatJenisMotor()`.
- **Aggregation** — `Transaksi` menerima objek `Pelanggan` & `Motor` dari luar
  (constructor injection), keduanya tetap bisa berdiri sendiri.
- **Dependency** — `CetakNota` butuh objek `Transaksi` sebagai parameter method,
  tapi tidak mewarisi/membuatnya sendiri.
- **Singleton** — `Koneksi` memastikan hanya satu koneksi PDO aktif.

Semua file sudah saya cek syntax-nya dan saya test langsung end-to-end pakai
MySQL sungguhan (tambah motor, sewa, kembalikan, hapus, cetak nota) — semuanya
jalan normal tanpa error.
