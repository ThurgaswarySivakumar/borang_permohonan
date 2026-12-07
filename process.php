<?php
session_start();

$COOKIE_LIFETIME = 300; // seconds (300 = 5 minutes). Change this to test expiry.

$LABS = [
    'Computer Lab 1',
    'Computer Lab 2',
    'Physics Lab',
    'Chemistry Lab',
    'Biology Lab',
    'Electronics Lab',
    'Language Lab',
];

$FIELDS = [
    'name', 'phone', 'email', 'id_no', 'department', 'lab',
    'usage_date', 'start_time', 'end_time', 'num_users',
    'supervisor', 'equipment', 'purpose',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$method = $_POST['method'] ?? $_POST['method_choice'] ?? '';
if (!in_array($method, ['session', 'cookies', 'mysql'], true)) { header('Location: index.php'); exit; }

// Collect and clean input
$data = [];
foreach ($FIELDS as $f) {
    $data[$f] = trim((string)($_POST[$f] ?? ''));
}

// Validation
$errors = [];
if ($data['name'] === '')       $errors['name'] = 'Name is required.';
if ($data['id_no'] === '')      $errors['id_no'] = 'Matric / staff number is required.';
if ($data['department'] === '') $errors['department'] = 'Department / faculty is required.';

if (!preg_match('/^01\d-?\d{7,8}$/', $data['phone'])) $errors['phone'] = 'Invalid phone number (e.g. 012-3456789).';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Invalid email address.';

if (!in_array($data['lab'], $LABS, true)) $errors['lab'] = 'Please select a laboratory.';

$d = DateTime::createFromFormat('Y-m-d', $data['usage_date']);
if (!$d || $d->format('Y-m-d') !== $data['usage_date']) {
    $errors['usage_date'] = 'Invalid date.';
} elseif ($data['usage_date'] < date('Y-m-d')) {
    $errors['usage_date'] = 'Date cannot be earlier than today.';
}

if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $data['start_time'])) $errors['start_time'] = 'Invalid start time.';
if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $data['end_time']))   $errors['end_time']   = 'Invalid end time.';
if (!isset($errors['start_time']) && !isset($errors['end_time'])
    && $data['end_time'] <= $data['start_time']) {
    $errors['end_time'] = 'End time must be after start time.';
}

if (!ctype_digit($data['num_users']) || (int)$data['num_users'] < 1 || (int)$data['num_users'] > 100) {
    $errors['num_users'] = 'Number must be between 1 and 100.';
}
if ($data['supervisor'] === '') $errors['supervisor'] = 'Supervisor name is required.';
if ($data['purpose'] === '')    $errors['purpose'] = 'Purpose is required.';
if (mb_strlen($data['equipment']) > 300) $errors['equipment'] = 'Maximum 300 characters.';
if (mb_strlen($data['purpose']) > 300)   $errors['purpose']   = 'Maximum 300 characters.';

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $data;
    header('Location: index.php');
    exit;
}

// Save using the chosen method
try {
    if ($method === 'session') {
        // Session cookie is removed when the browser closes
        $_SESSION['data'] = $data;

    } elseif ($method === 'cookies') {
        // Cookie expires after $COOKIE_LIFETIME seconds
        setcookie('data', json_encode($data, JSON_UNESCAPED_UNICODE), time() + $COOKIE_LIFETIME, '/');

    } else { // mysql
        // Connect without a database first, so it can be created if it doesn't exist
        $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS application_db CHARACTER SET utf8mb4");
        $pdo->exec("USE application_db");

        $pdo->exec("CREATE TABLE IF NOT EXISTS lab_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100), phone VARCHAR(15), email VARCHAR(100),
            id_no VARCHAR(30), department VARCHAR(100), lab VARCHAR(50),
            usage_date DATE, start_time TIME, end_time TIME,
            num_users INT, supervisor VARCHAR(100),
            equipment TEXT, purpose TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) CHARACTER SET utf8mb4");

        $sql = "INSERT INTO lab_requests (" . implode(',', $FIELDS) . ")
                VALUES (:" . implode(', :', $FIELDS) . ")";
        $pdo->prepare($sql)->execute($data);
    }

    // Remember which method was used last (30 days) so index.php shows the right output
    setcookie('last_method', $method, time() + 60 * 60 * 24 * 30, '/');

    $_SESSION['flash'] = 'Application saved successfully using ' . strtoupper($method) . '.';
    $_SESSION['old']   = $data;   // keep the submitted values in the form fields

} catch (PDOException $ex) {
    $_SESSION['errors'] = ['name' => 'Database error: ' . $ex->getMessage()];
    $_SESSION['old']    = $data;
}

header('Location: index.php');
exit;