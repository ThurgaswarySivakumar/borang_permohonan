
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "makmal_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Pilihan paparan
$view = $_GET['view'] ?? 'form';

// Mesej selepas Submit
$mesej = $_SESSION['mesej'] ?? '';
unset($_SESSION['mesej']);

// Data Session
$dataSession = $_SESSION['permohonan'] ?? null;

// Data Cookies
$dataCookies = null;

if (isset($_COOKIE['permohonan_cookie'])) {

    $decoded = json_decode($_COOKIE['permohonan_cookie'], true);

    if (is_array($decoded) && !empty($decoded)) {
        $dataCookies = $decoded;
    }
}

// Senarai makmal
$senaraiMakmal = [
    "Makmal Komputer 1",
    "Makmal Komputer 2",
    "Makmal Rangkaian",
    "Makmal Multimedia",
    "Makmal Elektronik"
];

// Data untuk borang
$formData = [];
$infoPemberitahuan = '';
$jenisAlert = 'alert-info';

// ===================================
// PAPARAN SESSION
// ===================================

if ($view === 'session') {

    if (!empty($dataSession)) {

        $formData = $dataSession;

        $infoPemberitahuan = "Data berjaya dipaparkan daripada Session.";
        $jenisAlert = 'alert-info';

    } else {

        $infoPemberitahuan = "Tiada data Session. Sila hantar permohonan dahulu.";
        $jenisAlert = 'alert-warning';

    }

// ===================================
// PAPARAN COOKIES
// ===================================

} elseif ($view === 'cookies') {

    if (!empty($dataCookies)) {

        $formData = $dataCookies;

        $infoPemberitahuan = "Data berjaya dipaparkan daripada Cookies.";
        $jenisAlert = 'alert-success';

    } else {

        $infoPemberitahuan = "Tiada data Cookies atau Cookies telah tamat tempoh.";
        $jenisAlert = 'alert-warning';

    }

// ===================================
// PAPARAN MYSQL
// ===================================

} elseif ($view === 'mysql') {

    $sql = "SELECT * FROM permohonan WHERE id = 1 LIMIT 1";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $formData = $result->fetch_assoc();

        $infoPemberitahuan = "Data berjaya dipaparkan daripada MySQL.";
        $jenisAlert = 'alert-success';

    } else {

        $infoPemberitahuan = "Tiada data MySQL. Sila hantar permohonan dahulu.";
        $jenisAlert = 'alert-warning';

    }

// ===================================
// PAPARAN BORANG BIASA / SELEPAS SUBMIT
// ===================================

} else {

    // Ambil data lama jika validation gagal
    // Jika tiada, ambil data daripada Session
    $formData = $_SESSION['old'] ?? $_SESSION['permohonan'] ?? [];

    // Padam data lama selepas digunakan
    unset($_SESSION['old']);

}

// Tutup database connection
$conn->close();

// Panggil fail interface
require 'borang.view.php';