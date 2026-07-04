<?php
/**
 * =========================================================
 * FILE: JenisMotor.php
 * DESKRIPSI: Abstract class JenisMotor dan dua kelas turunannya
 * KONSEP OOP:
 *   - Abstract Class  → JenisMotor tidak bisa diinstansiasi langsung
 *   - Inheritance     → MotorMatic & MotorManual mewarisi JenisMotor
 *   - Polymorphism    → Kedua kelas anak mengimplementasikan hitungTotal()
 *                       secara berbeda (method overriding) sesuai tarif
 *                       harian masing-masing jenis motor
 * =========================================================
 */


// ---------------------------------------------------------
// KONSEP: ABSTRACT CLASS
// Kelas JenisMotor tidak bisa dibuat objeknya secara langsung
// (new JenisMotor() akan error). Ia hanya berfungsi sebagai
// "cetak biru" (blueprint) untuk kelas-kelas turunannya.
// ---------------------------------------------------------
abstract class JenisMotor
{
    // KONSEP: Encapsulation (protected → bisa diakses kelas anak)
    protected string $namaJenis;

    /**
     * KONSEP: ABSTRACT METHOD
     * Setiap kelas turunan WAJIB mengimplementasikan method ini.
     * Inilah yang memungkinkan Polymorphism — setiap jenis motor
     * menghitung total biaya sewa dengan cara yang berbeda.
     *
     * @param int $lamaSewa  Lama sewa dalam satuan hari
     * @return float         Total harga sewa yang dihitung
     */
    abstract public function hitungTotal(int $lamaSewa): float;

    /**
     * KONSEP: ABSTRACT METHOD
     * Setiap kelas turunan WAJIB mengembalikan tarif harian miliknya.
     */
    abstract public function getTarifPerHari(): float;

    /**
     * Getter untuk nama jenis motor — method konkret (bukan abstract)
     * yang diwariskan ke semua kelas anak.
     */
    public function getNamaJenis(): string
    {
        return $this->namaJenis;
    }
}


// =========================================================
// KONSEP: INHERITANCE
// MotorMatic MEWARISI (extends) semua properti dan
// method dari kelas JenisMotor.
// =========================================================
class MotorMatic extends JenisMotor
{
    // Tarif sewa per hari untuk motor matic
    private const TARIF_PER_HARI = 50000;

    public function __construct()
    {
        // Mengisi properti protected yang diwarisi dari JenisMotor
        $this->namaJenis = 'Matic';
    }

    // -------------------------------------------------------
    // KONSEP: POLYMORPHISM (Method Overriding)
    // Kelas ini mendefinisikan ulang (override) method hitungTotal()
    // dengan logika tarif Matic = Rp 50.000/hari.
    // Saat runtime, PHP akan memanggil versi method MILIK kelas ini,
    // bukan milik kelas induk (JenisMotor).
    // -------------------------------------------------------
    public function hitungTotal(int $lamaSewa): float
    {
        return $lamaSewa * self::TARIF_PER_HARI;
    }

    public function getTarifPerHari(): float
    {
        return self::TARIF_PER_HARI;
    }
}


// =========================================================
// KONSEP: INHERITANCE
// MotorManual juga MEWARISI dari JenisMotor, tapi
// mengimplementasikan hitungTotal() dengan tarif berbeda.
// =========================================================
class MotorManual extends JenisMotor
{
    // Tarif sewa per hari untuk motor manual/sport (lebih mahal)
    private const TARIF_PER_HARI = 75000;

    public function __construct()
    {
        $this->namaJenis = 'Manual';
    }

    // -------------------------------------------------------
    // KONSEP: POLYMORPHISM (Method Overriding)
    // Versi hitungTotal() milik kelas ini menggunakan tarif
    // Manual = Rp 75.000/hari — berbeda dari MotorMatic.
    // Inilah inti dari Polymorphism: satu antarmuka (method),
    // banyak bentuk implementasi.
    // -------------------------------------------------------
    public function hitungTotal(int $lamaSewa): float
    {
        return $lamaSewa * self::TARIF_PER_HARI;
    }

    public function getTarifPerHari(): float
    {
        return self::TARIF_PER_HARI;
    }
}


// =========================================================
// FACTORY HELPER (bukan pola wajib, tapi sangat berguna)
// Fungsi ini memilih kelas jenis motor yang tepat berdasarkan
// string input — memanfaatkan Polymorphism saat runtime.
// =========================================================
function buatJenisMotor(string $jenis): JenisMotor
{
    return match (strtolower($jenis)) {
        'matic'  => new MotorMatic(),
        'manual' => new MotorManual(),
        default  => throw new InvalidArgumentException(
            "Jenis motor tidak dikenal: {$jenis}"
        ),
    };
}
