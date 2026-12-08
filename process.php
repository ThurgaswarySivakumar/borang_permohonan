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

$errors = [];

// Validation wajib diisi
if ($nama === '') {
    $errors[] = "Nama wajib diisi.";
}

if ($no_matrik === '') {
    $errors[] = "No. Matrik wajib diisi.";
}

if ($program === '') {
    $errors[] = "Program wajib diisi.";
}

if ($semester === '' || !in_array($semester, ['1','2','3','4','5','6'], true)) {
    $errors[] = "Semester wajib dipilih.";
}

if ($telefon === '') {
    $errors[] = "No. Telefon wajib diisi.";
}

if ($telefon !== '' && !ctype_digit($telefon)) {
    $errors[] = "No. Telefon hanya boleh mengandungi nombor sahaja.";
}

if ($makmal === '') {
    $errors[] = "Makmal wajib dipilih.";
}

if ($tarikh_guna === '') {
    $errors[] = "Tarikh penggunaan wajib diisi.";
}

if ($masa_mula === '') {
    $errors[] = "Masa mula wajib diisi.";
}

if ($masa_tamat === '') {
    $errors[] = "Masa tamat wajib diisi.";
}

if ($tujuan === '') {
    $errors[] = "Tujuan penggunaan wajib diisi.";
}

// Validation masa
if ($masa_mula !== '' && $masa_tamat !== '') {
    if ($masa_tamat <= $masa_mula) {
        $errors[] = "Masa tamat mesti selepas masa mula.";
    }
}

// Data permohonan
$rekodPermohonan = [
    'nama'        => $nama,
    'no_matrik'   => $no_matrik,
    'program'     => $program,
    'semester'    => (int)$semester,
    'telefon'     => $telefon,
    'makmal'      => $makmal,
    'tarikh_guna' => $tarikh_guna,
    'masa_mula'   => $masa_mula,
    'masa_tamat'  => $masa_tamat,
    'tujuan'      => $tujuan
];

// Jika validation gagal
if (!empty($errors)) {

    $_SESSION['old'] = $rekodPermohonan;
    $_SESSION['mesej'] = implode(" ", $errors);

    $conn->close();

    header("Location: index.php?view=session");
    exit();
}

// Simpan data dalam Session
$_SESSION['permohonan'] = $rekodPermohonan;

// Simpan data dalam Cookies selama 60 saat
setcookie(
    'permohonan_cookie',
    json_encode($rekodPermohonan),
    time() + 60,
    '/'
);

// Semak rekod id = 1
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

// Kali pertama: INSERT
if (!$exists) {

    $sql = "INSERT INTO permohonan
    (id, nama, no_matrik, program, semester, telefon, makmal,
    tarikh_guna, masa_mula, masa_tamat, tujuan)
    VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $mesejBerjaya = "Permohonan berjaya disimpan (INSERT)!";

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

    $mesejBerjaya = "Permohonan berjaya dikemas kini (UPDATE)!";

}

// Prepare SQL
$stmt = $conn->prepare($sql);

if (!$stmt) {

    $_SESSION['mesej'] = "SQL Error: " . $conn->error;

} else {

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

    if ($stmt->execute()) {

        $_SESSION['mesej'] = $mesejBerjaya;

    } else {

        $_SESSION['mesej'] = "Ralat menyimpan data: " . $stmt->error;

    }

    $stmt->close();

}

// Tutup database
$conn->close();

// Kembali ke borang
header("Location: index.php");
exit();

?>