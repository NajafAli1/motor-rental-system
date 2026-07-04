<?php
/**
 * =========================================================
 * FILE: Motor.php
 * DESKRIPSI: Kelas untuk merepresentasikan satu unit motor fisik
 *            (data motor: plat nomor, merk, jenis, status)
 * KONSEP OOP:
 *   - Encapsulation → Semua properti private, akses via getter/setter
 *   - Polymorphism  → getJenisMotorObj() mengembalikan objek JenisMotor
 *                      (MotorMatic/MotorManual) yang sesuai, sehingga
 *                      tarif & perhitungan total memanfaatkan
 *                      method hitungTotal() versi masing-masing kelas
 * =========================================================
 */

require_once __DIR__ . '/JenisMotor.php';

class Motor
{
    // -------------------------------------------------------
    // KONSEP: Encapsulation
    // -------------------------------------------------------
    private ?int   $idMotor;
    private string $platNomor;
    private string $merk;
    private string $jenisMotor;   // 'Matic' atau 'Manual'
    private string $status;       // 'Tersedia' atau 'Disewa'

    /**
     * @param string   $platNomor
     * @param string   $merk
     * @param string   $jenisMotor  'Matic' atau 'Manual'
     * @param string   $status      'Tersedia' (default) atau 'Disewa'
     * @param int|null $id          ID motor (null jika belum disimpan ke DB)
     */
    public function __construct(
        string $platNomor,
        string $merk,
        string $jenisMotor,
        string $status = 'Tersedia',
        ?int   $id = null
    ) {
        $this->platNomor  = trim($platNomor);
        $this->merk       = trim($merk);
        $this->jenisMotor  = $jenisMotor;
        $this->status      = $status;
        $this->idMotor     = $id;
    }

    // -------------------------------------------------------
    // GETTER
    // -------------------------------------------------------

    public function getIdMotor(): ?int
    {
        return $this->idMotor;
    }

    public function getPlatNomor(): string
    {
        return $this->platNomor;
    }

    public function getMerk(): string
    {
        return $this->merk;
    }

    public function getJenisMotor(): string
    {
        return $this->jenisMotor;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // -------------------------------------------------------
    // SETTER
    // -------------------------------------------------------

    public function setIdMotor(int $id): void
    {
        $this->idMotor = $id;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    // -------------------------------------------------------
    // KONSEP: POLYMORPHISM
    // Method ini mengubah string jenis motor ('Matic'/'Manual')
    // menjadi OBJEK JenisMotor yang tepat lewat factory buatJenisMotor().
    // Pemanggil (mis. Transaksi) tidak perlu tahu kelas konkretnya —
    // ia hanya memanggil hitungTotal() / getTarifPerHari() dan PHP
    // otomatis menjalankan versi milik MotorMatic atau MotorManual.
    // -------------------------------------------------------
    public function getJenisMotorObj(): JenisMotor
    {
        return buatJenisMotor($this->jenisMotor);
    }

    /**
     * Tarif sewa per hari untuk motor ini, diambil secara
     * polymorphic dari objek JenisMotor yang sesuai.
     */
    public function getTarifHarian(): float
    {
        return $this->getJenisMotorObj()->getTarifPerHari();
    }

    public function __toString(): string
    {
        return "[Motor] ID: {$this->idMotor} | Plat: {$this->platNomor} | "
            . "Merk: {$this->merk} | Jenis: {$this->jenisMotor} | Status: {$this->status}";
    }
}
