<?php
/**
 * =========================================================
 * FILE: CetakNota.php
 * DESKRIPSI: Kelas untuk mencetak/menghasilkan nota transaksi sewa motor
 * KONSEP OOP:
 *   - Dependency → CetakNota BERGANTUNG pada objek Transaksi
 *                  untuk menjalankan tugasnya. Tanpa Transaksi,
 *                  kelas ini tidak bisa bekerja.
 *   - Single Responsibility → Kelas ini hanya bertanggung jawab
 *                  untuk urusan cetak nota.
 * =========================================================
 */

require_once __DIR__ . '/Transaksi.php';

class CetakNota
{
    // -------------------------------------------------------
    // KONSEP: DEPENDENCY
    //
    // CetakNota tidak mewarisi Transaksi, tidak juga membuat
    // objek Transaksi di dalamnya. Ia menerima objek Transaksi
    // sebagai PARAMETER METHOD (dependency injection via method).
    //
    // Hubungan ini disebut "Dependency" (ketergantungan):
    //   - CetakNota MENGGUNAKAN Transaksi
    //   - Tapi CetakNota bukan bagian dari Transaksi
    //   - Keduanya bisa berdiri sendiri
    // -------------------------------------------------------

    /**
     * Menghasilkan HTML nota sewa berdasarkan objek Transaksi.
     *
     * KONSEP: DEPENDENCY — method ini secara eksplisit
     * mensyaratkan objek Transaksi sebagai parameter.
     * Tanpa Transaksi, nota tidak bisa dibuat.
     *
     * @param Transaksi $transaksi  Objek transaksi yang akan dicetak
     * @return string               HTML nota dalam bentuk string
     */
    public function generateHtmlNota(Transaksi $transaksi): string
    {
        $pelanggan      = $transaksi->getPelanggan();
        $motor          = $transaksi->getMotor();
        $idTransaksi    = $transaksi->getIdTransaksi() ?? '-';
        $lamaSewa       = $transaksi->getLamaSewa();
        $totalHarga     = $transaksi->getTotalHargaFormatted();
        $status         = $transaksi->getStatus();
        $tanggalSewa    = date('d/m/Y', strtotime($transaksi->getTanggalSewa()));
        $tanggalKembali = $transaksi->getTanggalKembali()
            ? date('d/m/Y', strtotime($transaksi->getTanggalKembali()))
            : '-';

        // Tentukan warna status
        $statusColor  = ($status === 'Dikembalikan') ? '#16a34a' : '#d97706';
        $statusBg     = ($status === 'Dikembalikan') ? '#dcfce7' : '#fef3c7';

        // Bangun HTML nota
        $html = <<<HTML
        <div class="nota-wrapper">
            <div class="nota-header">
                <div class="nota-logo">🏍️</div>
                <h2 class="nota-title">RENTAL MOTOR JAYA</h2>
                <p class="nota-subtitle">Nota Sewa Motor</p>
            </div>

            <div class="nota-divider"></div>

            <table class="nota-table">
                <tr>
                    <td class="nota-label">No. Transaksi</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value"><strong>#SWA-{$idTransaksi}</strong></td>
                </tr>
                <tr>
                    <td class="nota-label">Tanggal Sewa</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$tanggalSewa}</td>
                </tr>
                <tr>
                    <td class="nota-label">Nama Penyewa</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$pelanggan->getNama()}</td>
                </tr>
                <tr>
                    <td class="nota-label">No. HP</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$pelanggan->getNoHp()}</td>
                </tr>
                <tr>
                    <td class="nota-label">Motor</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$motor->getMerk()} ({$motor->getPlatNomor()})</td>
                </tr>
                <tr>
                    <td class="nota-label">Jenis Motor</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$motor->getJenisMotor()}</td>
                </tr>
                <tr>
                    <td class="nota-label">Lama Sewa</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$lamaSewa} hari</td>
                </tr>
                <tr>
                    <td class="nota-label">Tanggal Kembali</td>
                    <td class="nota-sep">:</td>
                    <td class="nota-value">{$tanggalKembali}</td>
                </tr>
            </table>

            <div class="nota-divider"></div>

            <div class="nota-total-row">
                <span class="nota-total-label">TOTAL PEMBAYARAN</span>
                <span class="nota-total-amount">{$totalHarga}</span>
            </div>

            <div class="nota-status-row">
                <span class="nota-status-badge" style="background:{$statusBg};color:{$statusColor};">
                    Status: {$status}
                </span>
            </div>

            <div class="nota-divider"></div>

            <p class="nota-footer">Terima kasih telah menyewa motor di tempat kami.<br>
            Simpan nota ini sebagai bukti sewa.</p>
        </div>
        HTML;

        return $html;
    }

    /**
     * Menghasilkan nota dalam format teks biasa (plain text).
     * Berguna untuk debugging atau fallback.
     *
     * @param Transaksi $transaksi
     * @return string
     */
    public function generateTextNota(Transaksi $transaksi): string
    {
        $pelanggan = $transaksi->getPelanggan();
        $motor     = $transaksi->getMotor();

        $lines = [
            '===================================',
            '       RENTAL MOTOR JAYA           ',
            '          Nota Sewa Motor          ',
            '===================================',
            'No. Transaksi : #SWA-' . ($transaksi->getIdTransaksi() ?? '-'),
            'Tanggal Sewa  : ' . date('d/m/Y', strtotime($transaksi->getTanggalSewa())),
            'Nama          : ' . $pelanggan->getNama(),
            'No. HP        : ' . $pelanggan->getNoHp(),
            'Motor         : ' . $motor->getMerk() . ' (' . $motor->getPlatNomor() . ')',
            'Jenis Motor   : ' . $motor->getJenisMotor(),
            'Lama Sewa     : ' . $transaksi->getLamaSewa() . ' hari',
            '-----------------------------------',
            'TOTAL         : ' . $transaksi->getTotalHargaFormatted(),
            'Status        : ' . $transaksi->getStatus(),
            '===================================',
            'Terima kasih atas kepercayaan Anda.',
            '===================================',
        ];

        return implode("\n", $lines);
    }
}
