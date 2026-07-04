<?php
/**
 * =========================================================
 * FILE: Pelanggan.php
 * DESKRIPSI: Kelas untuk merepresentasikan data Pelanggan (penyewa motor)
 * KONSEP OOP: Encapsulation, Getter & Setter
 * =========================================================
 */

class Pelanggan
{
    // -------------------------------------------------------
    // KONSEP: Encapsulation
    // Semua properti bersifat private — tidak boleh diakses
    // langsung dari luar kelas. Akses hanya melalui getter/setter.
    // -------------------------------------------------------
    private ?int    $idPelanggan;
    private string  $nama;
    private string  $noHp;

    /**
     * Constructor: Inisialisasi data pelanggan saat objek dibuat.
     *
     * @param string   $nama  Nama lengkap pelanggan
     * @param string   $noHp  Nomor HP pelanggan
     * @param int|null $id    ID pelanggan (null jika belum disimpan ke DB)
     */
    public function __construct(string $nama, string $noHp, ?int $id = null)
    {
        $this->nama        = trim($nama);
        $this->noHp        = trim($noHp);
        $this->idPelanggan = $id;
    }

    // -------------------------------------------------------
    // GETTER — membaca nilai properti private
    // -------------------------------------------------------

    public function getIdPelanggan(): ?int
    {
        return $this->idPelanggan;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNoHp(): string
    {
        return $this->noHp;
    }

    // -------------------------------------------------------
    // SETTER — mengubah nilai properti private
    // -------------------------------------------------------

    public function setIdPelanggan(int $id): void
    {
        $this->idPelanggan = $id;
    }

    public function setNama(string $nama): void
    {
        $this->nama = trim($nama);
    }

    public function setNoHp(string $noHp): void
    {
        $this->noHp = trim($noHp);
    }

    /**
     * Representasi string dari objek Pelanggan —
     * berguna untuk debugging / logging.
     */
    public function __toString(): string
    {
        return "[Pelanggan] ID: {$this->idPelanggan} | Nama: {$this->nama} | HP: {$this->noHp}";
    }
}
