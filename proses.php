
<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Ambil data borang
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tarikh_cuti = $_POST['tarikh_cuti'] ?? '';
    $sebab = trim($_POST['sebab'] ?? '');

    // Semak data
    if ($nama === '' || $kelas === '' ||
        $tarikh_cuti === '' || $sebab === '') {
        die("Sila lengkapkan semua maklumat.");
    }

    // SIMPAN SESSION
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'kelas' => $kelas,
        'tarikh_cuti' => $tarikh_cuti,
        'sebab' => $sebab
    ];

    // SIMPAN COOKIES (30 hari)
    setcookie(
        'permohonan',
        json_encode($_SESSION['permohonan']),
        time() + (86400 * 30),
        '/'
    );

    // SIMPAN MYSQL
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (nama, kelas, tarikh_cuti, sebab)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $nama,
        $kelas,
        $tarikh_cuti,
        $sebab
    );

    $stmt->execute();

    $stmt->close();
    $conn->close();

    // Kembali ke index
    header("Location: index.php?status=success");
    exit;

}

$conn->close();
?>
