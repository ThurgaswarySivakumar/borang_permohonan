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

// Data borang dan error
$formData = [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['errors']);

// ===================================
// PAPARAN SESSION
// ===================================

if ($view === 'session') {

    if (!empty($dataSession)) {
        $formData = $dataSession;
    }

// ===================================
// PAPARAN COOKIES
// ===================================

} elseif ($view === 'cookies') {

    if (!empty($dataCookies)) {
        $formData = $dataCookies;
    }

// ===================================
// PAPARAN MYSQL
// ===================================

} elseif ($view === 'mysql') {

    $sql = "SELECT * FROM permohonan WHERE id = 1 LIMIT 1";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $formData = $result->fetch_assoc();
    }

// ===================================
// PAPARAN BORANG BIASA
// ===================================

} else {

    $view = 'form';

    $formData = $_SESSION['old'] ?? $_SESSION['permohonan'] ?? [];

    unset($_SESSION['old']);

}

// Tutup database
$conn->close();

// Panggil interface
require 'borang.view.php';
?>