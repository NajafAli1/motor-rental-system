<?php
/**
 * =========================================================
 * FILE: Transaksi.php
 * DESKRIPSI: Kelas untuk merepresentasikan data Transaksi Sewa Motor
 * KONSEP OOP:
 *   - Aggregation → Transaksi *memiliki* (has-a) objek Pelanggan
 *                   dan objek Motor, namun keduanya tetap
 *                   bisa berdiri sendiri / independen.
 *   - Polymorphism → Total harga dihitung lewat objek JenisMotor
 *                   (MotorMatic/MotorManual) milik Motor tersebut.
 *   - Encapsulation → Semua properti private, akses via getter/setter
 * =========================================================
 */

// Pastikan file kelas pendukung sudah di-include
require_once __DIR__ . '/Pelanggan.php';
require_once __DIR__ . '/Motor.php';

class Transaksi
{
    // -------------------------------------------------------
    // KONSEP: Encapsulation
    // -------------------------------------------------------
    private ?int     $idTransaksi;
    private int      $lamaSewa;        // dalam satuan hari
    private string   $tanggalSewa;     // format: Y-m-d
    private ?string  $tanggalKembali;  // null jika belum dikembalikan
    private string   $status;          // 'Disewa' atau 'Dikembalikan'
    private float    $totalHarga;

    // -------------------------------------------------------
    // KONSEP: AGGREGATION
    //
    // Objek Pelanggan dan Motor di-inject dari luar (bukan
    // dibuat di dalam kelas ini). Artinya:
    //   - Pelanggan bisa ada tanpa Transaksi
    //   - Motor bisa ada tanpa Transaksi
    //   - Transaksi "menggunakan" keduanya, bukan "memiliki" secara ketat
    //
    // Ini berbeda dari Composition (di mana objek anak akan
    // hancur jika objek induk hancur).
    // -------------------------------------------------------
    private Pelanggan $pelanggan;  // <-- Aggregation ke Pelanggan
    private Motor     $motor;      // <-- Aggregation ke Motor

    /**
     * Constructor menerima objek Pelanggan dan Motor dari luar.
     * Ini adalah implementasi nyata dari AGGREGATION.
     *
     * @param Pelanggan   $pelanggan       Objek pelanggan yang sudah dibuat
     * @param Motor       $motor           Objek motor (unit) yang disewa
     * @param int         $lamaSewa        Lama sewa dalam hari
     * @param string|null $tanggalSewa     Tanggal mulai sewa (default: hari ini)
     * @param string      $status          Status awal transaksi
     * @param string|null $tanggalKembali  Tanggal pengembalian (null jika belum)
     * @param int|null    $id              ID transaksi (null jika baru)
     */
    public function __construct(
        Pelanggan $pelanggan,
        Motor     $motor,
        int       $lamaSewa,
        ?string   $tanggalSewa = null,
        string    $status = 'Disewa',
        ?string   $tanggalKembali = null,
        ?int      $id = null
    ) {
        $this->pelanggan      = $pelanggan;
        $this->motor          = $motor;
        $this->lamaSewa       = $lamaSewa;
        $this->tanggalSewa    = $tanggalSewa ?? date('Y-m-d');
        $this->status         = $status;
        $this->tanggalKembali = $tanggalKembali;
        $this->idTransaksi    = $id;

        // -------------------------------------------------------
        // KONSEP: POLYMORPHISM dalam aksi
        // Kita ambil objek JenisMotor (MotorMatic/MotorManual) yang
        // sesuai dari Motor ini, lalu panggil hitungTotal() padanya.
        // PHP secara otomatis memanggil implementasi yang TEPAT
        // sesuai kelas sesungguhnya — pemanggil tidak perlu tahu.
        // -------------------------------------------------------
        $this->totalHarga = $this->motor->getJenisMotorObj()->hitungTotal($this->lamaSewa);
    }

    // -------------------------------------------------------
    // GETTER
    // -------------------------------------------------------

    public function getIdTransaksi(): ?int
    {
        return $this->idTransaksi;
    }

    /** Mengembalikan objek Pelanggan (bukan sekadar ID) */
    public function getPelanggan(): Pelanggan
    {
        return $this->pelanggan;
    }

    /** Mengembalikan objek Motor yang disewa */
    public function getMotor(): Motor
    {
        return $this->motor;
    }

    public function getLamaSewa(): int
    {
        return $this->lamaSewa;
    }

    public function getTanggalSewa(): string
    {
        return $this->tanggalSewa;
    }

    public function getTanggalKembali(): ?string
    {
        return $this->tanggalKembali;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotalHarga(): float
    {
        return $this->totalHarga;
    }

    // -------------------------------------------------------
    // SETTER
    // -------------------------------------------------------

    public function setIdTransaksi(int $id): void
    {
        $this->idTransaksi = $id;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setTanggalKembali(string $tanggalKembali): void
    {
        $this->tanggalKembali = $tanggalKembali;
    }

    /**
     * Hitung ulang total harga jika lama sewa berubah.
     * Kembali memanfaatkan Polymorphism dari objek JenisMotor.
     */
    public function setLamaSewa(int $lamaSewa): void
    {
        $this->lamaSewa    = $lamaSewa;
        $this->totalHarga  = $this->motor->getJenisMotorObj()->hitungTotal($lamaSewa);
    }

    /**
     * Format harga ke format Rupiah Indonesia
     * Contoh: 150000 → "Rp 150.000"
     */
    public function getTotalHargaFormatted(): string
    {
        return 'Rp ' . number_format($this->totalHarga, 0, ',', '.');
    }

    public function __toString(): string
    {
        return "[Transaksi] ID: {$this->idTransaksi} | "
            . "Pelanggan: {$this->pelanggan->getNama()} | "
            . "Motor: {$this->motor->getPlatNomor()} | "
            . "Lama Sewa: {$this->lamaSewa} hari | "
            . "Total: {$this->getTotalHargaFormatted()} | "
            . "Status: {$this->status}";
    }
}
