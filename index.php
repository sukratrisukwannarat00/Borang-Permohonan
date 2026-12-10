
<?php
session_start();

$paparan = $_GET['paparan'] ?? '';
$data = [];
$mesej = '';

function papar($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// SESSION
if ($paparan === 'session') {
    $data = $_SESSION['permohonan'] ?? [];
}

// COOKIES
elseif ($paparan === 'cookies') {
    $data = json_decode($_COOKIE['permohonan'] ?? '', true) ?? [];
}

// MYSQL
elseif ($paparan === 'mysql') {

    $conn = new mysqli("localhost", "root", "", "db_permohonan");

    if ($conn->connect_error) {
        $mesej = "Sambungan MySQL gagal!";
    } else {

        $sql = "SELECT nama, kelas, tarikh_cuti, sebab
                FROM permohonan
                ORDER BY id DESC
                LIMIT 1";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }

        $conn->close();
    }
}

require 'borang.view.php';
?>
