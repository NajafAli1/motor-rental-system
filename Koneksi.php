<?php
/**
 * =========================================================
 * FILE: Koneksi.php
 * DESKRIPSI: Kelas koneksi database menggunakan PDO (Singleton)
 * KONSEP OOP: Encapsulation, Singleton Pattern
 * =========================================================
 */

class Koneksi
{
    // -------------------------------------------------------
    // KONSEP: Encapsulation
    // Properti $instance bersifat private dan static
    // sehingga hanya bisa diakses dari dalam kelas ini.
    // -------------------------------------------------------
    private static ?Koneksi $instance = null;
    private PDO $pdo;

    // Konfigurasi database — sesuaikan sebelum dijalankan
    private string $host   = 'localhost';
    private string $dbName = 'db_rental_motor';
    private string $user   = 'root';
    private string $pass   = '';
    private string $charset = 'utf8mb4';

    // -------------------------------------------------------
    // Constructor private agar tidak bisa diinstansiasi
    // dari luar (bagian dari pola Singleton).
    // -------------------------------------------------------
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            // Tampilkan pesan error yang aman untuk pengguna
            die(json_encode([
                'status'  => 'error',
                'message' => 'Koneksi database gagal: ' . $e->getMessage()
            ]));
        }
    }

    // -------------------------------------------------------
    // KONSEP: Singleton Pattern
    // Method statis ini memastikan hanya ADA SATU instance
    // koneksi PDO selama aplikasi berjalan, menghemat resource.
    // -------------------------------------------------------
    public static function getInstance(): Koneksi
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Mengembalikan objek PDO yang bisa digunakan
     * untuk menjalankan query di kelas lain.
     */
    public function getPDO(): PDO
    {
        return $this->pdo;
    }

    // Cegah cloning objek (bagian dari Singleton)
    private function __clone() {}
}
