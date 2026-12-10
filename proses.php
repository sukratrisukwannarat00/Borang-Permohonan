<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Proses apabila borang dihantar
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Ambil data daripada borang
    $nama = trim($_POST['nama'] ?? '');
    $no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tarikh_cuti = $_POST['tarikh_cuti'] ?? '';
    $sebab = trim($_POST['sebab'] ?? '');

    // Semak input
    if (
        $nama === '' ||
        $no_pendaftaran === '' ||
        $kelas === '' ||
        $tarikh_cuti === '' ||
        $sebab === ''
    ) {
        die("Sila lengkapkan semua maklumat.");
    }

    