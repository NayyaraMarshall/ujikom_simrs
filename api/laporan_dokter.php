<?php

header("Content-Type: application/json");

require_once "db_connection.php";
require_once "DokterRepository.php";

//ambil parameter get
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : 0;
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : 0;

//valid input
if ($bulan == 0 || $tahun == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "bulan dan tahun wajib diisi"
    ]);
    exit;
}

$db = new DBConnection();
$conn = $db->connect();


$repo = new DokterRepository($conn);

$data = $repo->getLaporan($bulan, $tahun);

echo json_encode([
    "status" => "success",
    "data" => $data
]);