<?php
/**
 * =========================================================
 * FILE: TransaksiController.php
 * DESKRIPSI: Kelas controller untuk operasi CRUD pelanggan,
 *            motor, dan transaksi sewa ke/dari database MySQL via PDO
 * KONSEP OOP:
 *   - Encapsulation → PDO connection disimpan sebagai private property
 *   - Dependency    → Controller menerima Koneksi dari luar (constructor injection)
 *   - Single Responsibility → Hanya menangani logika database
 * =========================================================
 */

require_once __DIR__ . '/Koneksi.php';
require_once __DIR__ . '/Pelanggan.php';
require_once __DIR__ . '/JenisMotor.php';
require_once __DIR__ . '/Motor.php';
require_once __DIR__ . '/Transaksi.php';

class TransaksiController
{
    // -------------------------------------------------------
    // KONSEP: Encapsulation
    // Objek PDO disimpan private — tidak bisa diakses langsung
    // dari luar kelas ini.
    // -------------------------------------------------------
    private PDO $db;

    /**
     * Constructor menerima objek Koneksi (Dependency Injection).
     * Kita tidak membuat koneksi di sini — kita "minta" dari luar.
     */
    public function __construct(Koneksi $koneksi)
    {
        $this->db = $koneksi->getPDO();
    }

    // =========================================================
    // PELANGGAN
    // =========================================================

    /**
     * Simpan pelanggan baru ke tabel `pelanggan`.
     * Jika no HP sudah ada, kembalikan ID yang sudah ada (tidak duplikat).
     *
     * @param Pelanggan $pelanggan
     * @return int  ID pelanggan
     */
    public function simpanPelanggan(Pelanggan $pelanggan): int
    {
        $existing = $this->cariPelangganByHp($pelanggan->getNoHp());
        if ($existing !== null) {
            $pelanggan->setIdPelanggan($existing->getIdPelanggan());
            return $existing->getIdPelanggan();
        }

        $stmt = $this->db->prepare(
            'INSERT INTO pelanggan (nama, no_hp) VALUES (:nama, :no_hp)'
        );
        $stmt->execute([
            ':nama'  => $pelanggan->getNama(),
            ':no_hp' => $pelanggan->getNoHp(),
        ]);

        $id = (int) $this->db->lastInsertId();
        $pelanggan->setIdPelanggan($id);
        return $id;
    }

    /**
     * Cari pelanggan berdasarkan nomor HP.
     *
     * @param string $noHp
     * @return Pelanggan|null
     */
    private function cariPelangganByHp(string $noHp): ?Pelanggan
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM pelanggan WHERE no_hp = :no_hp LIMIT 1'
        );
        $stmt->execute([':no_hp' => $noHp]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Pelanggan($row['nama'], $row['no_hp'], (int) $row['id_pelanggan']);
    }

    // =========================================================
    // MOTOR — CRUD data motor
    // =========================================================

    /**
     * Simpan motor baru ke tabel `motor`.
     *
     * @param Motor $motor
     * @return int  ID motor yang baru dimasukkan
     */
    public function simpanMotor(Motor $motor): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO motor (plat_nomor, merk, jenis_motor, status)
             VALUES (:plat_nomor, :merk, :jenis_motor, :status)'
        );
        $stmt->execute([
            ':plat_nomor'  => $motor->getPlatNomor(),
            ':merk'        => $motor->getMerk(),
            ':jenis_motor' => $motor->getJenisMotor(),
            ':status'      => $motor->getStatus(),
        ]);

        $id = (int) $this->db->lastInsertId();
        $motor->setIdMotor($id);
        return $id;
    }

    /**
     * Ambil semua data motor.
     *
     * @return array
     */
    public function getAllMotor(): array
    {
        $stmt = $this->db->query('SELECT * FROM motor ORDER BY id_motor DESC');
        return $stmt->fetchAll();
    }

    /**
     * Ambil motor yang berstatus 'Tersedia' saja (untuk dropdown sewa).
     *
     * @return array
     */
    public function getMotorTersedia(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM motor WHERE status = 'Tersedia' ORDER BY merk ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu motor berdasarkan ID.
     *
     * @param int $idMotor
     * @return array|null
     */
    public function getMotorById(int $idMotor): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM motor WHERE id_motor = :id');
        $stmt->execute([':id' => $idMotor]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Update status motor ('Tersedia' / 'Disewa').
     *
     * @param int    $idMotor
     * @param string $status
     * @return bool
     */
    public function updateStatusMotor(int $idMotor, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE motor SET status = :status WHERE id_motor = :id'
        );
        $stmt->execute([':status' => $status, ':id' => $idMotor]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Hapus data motor — hanya boleh jika statusnya masih 'Tersedia'
     * (mencegah motor yang sedang disewa terhapus).
     *
     * @param int $idMotor
     * @return bool
     */
    public function deleteMotor(int $idMotor): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM motor WHERE id_motor = :id AND status = 'Tersedia'"
        );
        $stmt->execute([':id' => $idMotor]);
        return $stmt->rowCount() > 0;
    }

    // =========================================================
    // TRANSAKSI — Sewa & Kembali
    // =========================================================

    /**
     * Simpan transaksi sewa baru ke tabel `transaksi`,
     * lalu otomatis ubah status motor terkait menjadi 'Disewa'.
     *
     * KONSEP: Polymorphism digunakan di sini — total_harga sudah
     * dihitung oleh objek JenisMotor yang sesuai (Matic/Manual)
     * saat objek Transaksi dibuat.
     *
     * @param Transaksi $transaksi
     * @return int  ID transaksi yang baru dimasukkan
     */
    public function simpanTransaksi(Transaksi $transaksi): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO transaksi (id_pelanggan, id_motor, tanggal_sewa, lama_sewa, total_harga, status)
             VALUES (:id_pelanggan, :id_motor, :tanggal_sewa, :lama_sewa, :total_harga, :status)'
        );
        $stmt->execute([
            ':id_pelanggan' => $transaksi->getPelanggan()->getIdPelanggan(),
            ':id_motor'     => $transaksi->getMotor()->getIdMotor(),
            ':tanggal_sewa' => $transaksi->getTanggalSewa(),
            ':lama_sewa'    => $transaksi->getLamaSewa(),
            ':total_harga'  => $transaksi->getTotalHarga(),
            ':status'       => $transaksi->getStatus(),
        ]);

        $id = (int) $this->db->lastInsertId();
        $transaksi->setIdTransaksi($id);

        // Motor yang baru disewa otomatis jadi tidak tersedia
        $this->updateStatusMotor($transaksi->getMotor()->getIdMotor(), 'Disewa');

        return $id;
    }

    /**
     * Ambil semua transaksi beserta data pelanggan & motor (JOIN).
     *
     * @return array
     */
    public function getAllTransaksi(): array
    {
        $stmt = $this->db->query(
            'SELECT
                t.id_transaksi,
                p.nama          AS nama_pelanggan,
                p.no_hp,
                m.id_motor,
                m.plat_nomor,
                m.merk,
                m.jenis_motor,
                t.tanggal_sewa,
                t.lama_sewa,
                t.tanggal_kembali,
                t.total_harga,
                t.status
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             JOIN motor m     ON t.id_motor = m.id_motor
             ORDER BY t.id_transaksi DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Ambil satu transaksi berdasarkan ID (lengkap dengan data pelanggan & motor).
     *
     * @param int $idTransaksi
     * @return array|null
     */
    public function getTransaksiById(int $idTransaksi): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT
                t.id_transaksi,
                p.id_pelanggan,
                p.nama           AS nama_pelanggan,
                p.no_hp,
                m.id_motor,
                m.plat_nomor,
                m.merk,
                m.jenis_motor,
                t.tanggal_sewa,
                t.lama_sewa,
                t.tanggal_kembali,
                t.total_harga,
                t.status
             FROM transaksi t
             JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
             JOIN motor m     ON t.id_motor = m.id_motor
             WHERE t.id_transaksi = :id'
        );
        $stmt->execute([':id' => $idTransaksi]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Proses PENGEMBALIAN motor: ubah status transaksi menjadi
     * 'Dikembalikan' + isi tanggal_kembali, dan ubah status
     * motor terkait kembali menjadi 'Tersedia'.
     *
     * @param int $idTransaksi
     * @return bool
     */
    public function kembalikanMotor(int $idTransaksi): bool
    {
        $row = $this->getTransaksiById($idTransaksi);
        if (!$row || $row['status'] !== 'Disewa') {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE transaksi
             SET status = 'Dikembalikan', tanggal_kembali = :tanggal_kembali
             WHERE id_transaksi = :id"
        );
        $stmt->execute([
            ':tanggal_kembali' => date('Y-m-d'),
            ':id'              => $idTransaksi,
        ]);

        $this->updateStatusMotor((int) $row['id_motor'], 'Tersedia');

        return true;
    }

    /**
     * Hapus transaksi berdasarkan ID. Jika transaksi masih berstatus
     * 'Disewa', motor terkait dikembalikan otomatis ke 'Tersedia'.
     *
     * @param int $idTransaksi
     * @return bool
     */
    public function deleteTransaksi(int $idTransaksi): bool
    {
        $row = $this->getTransaksiById($idTransaksi);

        $stmt = $this->db->prepare('DELETE FROM transaksi WHERE id_transaksi = :id');
        $stmt->execute([':id' => $idTransaksi]);
        $berhasil = $stmt->rowCount() > 0;

        if ($berhasil && $row && $row['status'] === 'Disewa') {
            $this->updateStatusMotor((int) $row['id_motor'], 'Tersedia');
        }

        return $berhasil;
    }

    // =========================================================
    // STATISTIK — Data ringkasan untuk dashboard
    // =========================================================

    /**
     * Mengembalikan statistik ringkasan untuk header dashboard.
     *
     * @return array
     */
    public function getStatistik(): array
    {
        $stmt = $this->db->query(
            'SELECT
                COUNT(*)                      AS total_transaksi,
                COALESCE(SUM(total_harga), 0) AS total_pendapatan,
                SUM(status = "Disewa")        AS total_disewa,
                SUM(status = "Dikembalikan")  AS total_dikembalikan
             FROM transaksi'
        );
        $statTransaksi = $stmt->fetch();

        $stmtMotor = $this->db->query(
            'SELECT
                COUNT(*)                        AS total_motor,
                SUM(status = "Tersedia")        AS motor_tersedia,
                SUM(status = "Disewa")          AS motor_disewa
             FROM motor'
        );
        $statMotor = $stmtMotor->fetch();

        return array_merge($statTransaksi, $statMotor);
    }
}
