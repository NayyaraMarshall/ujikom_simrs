<?php

class DokterRepository {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Ambil laporan dokter per bulan & tahun
     */
    public function getLaporan($bulan, $tahun) {

        $query = "
            SELECT 
                d.nama AS nama_dokter,
                d.spesialisasi,
                COUNT(k.id) AS total_kunjungan,
                SUM(k.biaya) AS total_pendapatan,
                AVG(k.kepuasan) AS rata_rata_kepuasan
            FROM dokter d
            JOIN kunjungan k ON d.id = k.dokter_id
            WHERE MONTH(k.tanggal_kunjungan) = :bulan
              AND YEAR(k.tanggal_kunjungan) = :tahun
            GROUP BY d.id
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':bulan', $bulan, PDO::PARAM_INT);
        $stmt->bindParam(':tahun', $tahun, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}