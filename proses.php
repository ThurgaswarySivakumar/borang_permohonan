<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "makmal_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Pastikan borang dihantar menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $conn->close();
    header("Location: index.php");
    exit();
}

// Ambil data daripada borang
$nama        = trim($_POST['nama'] ?? '');
$no_matrik   = trim($_POST['no_matrik'] ?? '');
$program     = trim($_POST['program'] ?? '');
$semester    = trim($_POST['semester'] ?? '');
$telefon     = trim($_POST['telefon'] ?? '');
$makmal      = trim($_POST['makmal'] ?? '');
$tarikh_guna = trim($_POST['tarikh_guna'] ?? '');
$masa_mula   = trim($_POST['masa_mula'] ?? '');
$masa_tamat  = trim($_POST['masa_tamat'] ?? '');
$tujuan      = trim($_POST['tujuan'] ?? '');

// Array untuk menyimpan error
$errors = [];

// ===================================
// VALIDATION NAMA
// ===================================

if ($nama === '') {
    $errors['nama'] = "Nama penuh wajib diisi.";
}

// ===================================
// VALIDATION NO MATRIK
// ===================================

if ($no_matrik === '') {
    $errors['no_matrik'] = "No. matrik wajib diisi.";
}

// ===================================
// VALIDATION PROGRAM
// ===================================

if ($program === '') {
    $errors['program'] = "Program wajib diisi.";
}

// ===================================
// VALIDATION SEMESTER
// ===================================

if (!in_array($semester, ['1', '2', '3', '4', '5', '6'], true)) {
    $errors['semester'] = "Sila pilih semester.";
}

// ===================================
// VALIDATION TELEFON
// ===================================

if ($telefon === '') {

    $errors['telefon'] = "No. telefon wajib diisi.";

} elseif (!ctype_digit($telefon)) {

    $errors['telefon'] = "No. telefon hanya boleh mengandungi nombor sahaja.";

}

// ===================================
// VALIDATION MAKMAL
// ===================================

$senaraiMakmal = [
    "Makmal Komputer 1",
    "Makmal Komputer 2",
    "Makmal Rangkaian",
    "Makmal Multimedia",
    "Makmal Elektronik"
];

if (!in_array($makmal, $senaraiMakmal, true)) {
    $errors['makmal'] = "Sila pilih makmal.";
}

// ===================================
// VALIDATION TARIKH
// ===================================

if ($tarikh_guna === '') {
    $errors['tarikh_guna'] = "Tarikh penggunaan wajib diisi.";
}

// ===================================
// VALIDATION MASA MULA
// ===================================

if ($masa_mula === '') {
    $errors['masa_mula'] = "Masa mula wajib diisi.";
}

// ===================================
// VALIDATION MASA TAMAT
// ===================================

if ($masa_tamat === '') {

    $errors['masa_tamat'] = "Masa tamat wajib diisi.";

} elseif ($masa_mula !== '' && $masa_tamat <= $masa_mula) {

    $errors['masa_tamat'] = "Masa tamat mesti selepas masa mula.";

}

// ===================================
// VALIDATION TUJUAN
// ===================================

if ($tujuan === '') {
    $errors['tujuan'] = "Tujuan penggunaan wajib diisi.";
}

// ===================================
// DATA PERMOHONAN
// ===================================

$rekodPermohonan = [
    'nama'        => $nama,
    'no_matrik'   => $no_matrik,
    'program'     => $program,
    'semester'    => $semester,
    'telefon'     => $telefon,
    'makmal'      => $makmal,
    'tarikh_guna' => $tarikh_guna,
    'masa_mula'   => $masa_mula,
    'masa_tamat'  => $masa_tamat,
    'tujuan'      => $tujuan
];

// ===================================
// JIKA VALIDATION GAGAL
// ===================================

if (!empty($errors)) {

    $_SESSION['old'] = $rekodPermohonan;

    $_SESSION['errors'] = $errors;

    $conn->close();

    header("Location: index.php");
    exit();
}

// ===================================
// SIMPAN DATA SESSION
// ===================================

$_SESSION['permohonan'] = $rekodPermohonan;

// ===================================
// SIMPAN DATA COOKIES (60 SAAT)
// ===================================

setcookie(
    'permohonan_cookie',
    json_encode($rekodPermohonan),
    time() + 60,
    '/'
);

// ===================================
// SEMAK REKOD MYSQL
// ===================================

$check = $conn->prepare(
    "SELECT id FROM permohonan WHERE id = 1 LIMIT 1"
);

if (!$check) {
    die("SQL Error: " . $conn->error);
}

$check->execute();

$res = $check->get_result();

$exists = ($res && $res->num_rows > 0);

$check->close();

// ===================================
// INSERT ATAU UPDATE
// ===================================

if (!$exists) {

    // Kali pertama: INSERT
    $sql = "INSERT INTO permohonan
    (id, nama, no_matrik, program, semester, telefon, makmal,
    tarikh_guna, masa_mula, masa_tamat, tujuan)
    VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

} else {

    // Kali seterusnya: UPDATE
    $sql = "UPDATE permohonan SET
    nama = ?,
    no_matrik = ?,
    program = ?,
    semester = ?,
    telefon = ?,
    makmal = ?,
    tarikh_guna = ?,
    masa_mula = ?,
    masa_tamat = ?,
    tujuan = ?
    WHERE id = 1";

}

// ===================================
// SIMPAN KE MYSQL
// ===================================

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param(
    "sssissssss",
    $nama,
    $no_matrik,
    $program,
    $rekodPermohonan['semester'],
    $telefon,
    $makmal,
    $tarikh_guna,
    $masa_mula,
    $masa_tamat,
    $tujuan
);

$stmt->execute();

$stmt->close();

// Tutup database
$conn->close();

// Kembali ke borang
header("Location: index.php");
exit();

?>