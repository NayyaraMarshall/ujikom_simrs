<?php

header("Content-Type: application/json");

require_once "db_connection.php";
require_once "DokterRepository.php";

/**
 * Ambil parameter GET
 */
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : 0;
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : 0;

/**
 * Validasi input
 */
if ($bulan == 0 || $tahun == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "bulan dan tahun wajib diisi"
    ]);
    exit;
}

/**
 * Koneksi database
 */
$db = new DBConnection();
$conn = $db->connect();

/**
 * Repository
 */
$repo = new DokterRepository($conn);

/**
 * Ambil data
 */
$data = $repo->getLaporan($bulan, $tahun);

/**
 * Response JSON
 */
echo json_encode([
    "status" => "success",
    "data" => $data
]);