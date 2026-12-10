
<?php

session_start();

// Semak status permohonan
$berjaya = isset($_GET['status']) && $_GET['status'] === 'success';

// Kenal pasti butang yang ditekan
$paparan = $_GET['paparan'] ?? '';

// Sediakan data
$data = [];

// Fungsi keselamatan
function papar($teks)
{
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

        $mesej = "Sambungan MySQL gagal: " . $conn->connect_error;

    } else {

        $result = $conn->query(
            "SELECT nama, no_pendaftaran, kelas, tarikh_cuti, sebab
             FROM permohonan
             ORDER BY id DESC
             LIMIT 1"
        );

        if ($result && $result->num_rows > 0) {

            $data = $result->fetch_assoc();

        }

        $conn->close();

    }

}

require 'borang.view.php';

?>
