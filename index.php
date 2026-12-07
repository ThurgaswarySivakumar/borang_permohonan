<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$LABS = [
    'Computer Lab 1',
    'Computer Lab 2',
    'Physics Lab',
    'Chemistry Lab',
    'Biology Lab',
    'Electronics Lab',
    'Language Lab',
];

$LABELS = [
    'name'       => 'Name',
    'phone'      => 'Phone No.',
    'email'      => 'Email',
    'id_no'      => 'Matric No. / Staff No.',
    'department' => 'Department / Faculty',
    'lab'        => 'Laboratory',
    'usage_date' => 'Usage Date',
    'start_time' => 'Start Time',
    'end_time'   => 'End Time',
    'num_users'  => 'Number of Users',
    'supervisor' => 'Supervisor / Lecturer Name',
    'equipment'  => 'Equipment Required',
    'purpose'    => 'Purpose of Use',
];

function e($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }

function err($errors, $k) {
    return isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>' : '';
}
function cls($errors, $k) { return isset($errors[$k]) ? ' is-invalid' : ''; }

// Flash data from process.php (guard against unexpected types)
$errors = is_array($_SESSION['errors'] ?? null) ? $_SESSION['errors'] : [];
$old    = is_array($_SESSION['old'] ?? null)    ? $_SESSION['old']    : [];
$flash  = is_string($_SESSION['flash'] ?? null) ? $_SESSION['flash']  : '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

$INFO = [
    'session' => [
        'title' => 'SESSION', 'color' => 'primary', 'text' => 'text-white',
        'note'  => 'Data is lost when the browser is closed',
        'empty' => 'No data. The session has ended (browser was closed), so the data is gone.',
    ],
    'cookies' => [
        'title' => 'COOKIES', 'color' => 'warning', 'text' => 'text-dark',
        'note'  => 'Data is lost when the cookie expires',
        'empty' => 'No data. The cookie has expired, so the data is gone.',
    ],
    'mysql' => [
        'title' => 'MYSQL', 'color' => 'success', 'text' => 'text-white',
        'note'  => 'Data is stored permanently',
        'empty' => 'No records found in the database yet.',
    ],
];

// Which method was used last (remembered in a long-lived cookie)
$active = $_COOKIE['last_method'] ?? '';
if (!is_string($active) || !isset($INFO[$active])) { $active = ''; }

// Load saved data for the active method only
$data = null;
if ($active === 'session') {
    $data = is_array($_SESSION['data'] ?? null) ? $_SESSION['data'] : null;

} elseif ($active === 'cookies') {
    if (isset($_COOKIE['data'])) {
        $decoded = json_decode($_COOKIE['data'], true);
        $data = is_array($decoded) ? $decoded : null;
    }

} elseif ($active === 'mysql') {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=application_db;charset=utf8mb4", "root", "");
        $row = $pdo->query("SELECT * FROM lab_requests ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $data = $row ?: null;
    } catch (Throwable $ex) { $data = null; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratory Usage Application Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <form action="process.php" method="post" novalidate>

        <div class="text-end mb-3">
          <button type="submit" name="method" value="session" class="btn btn-primary">Session</button>
          <button type="submit" name="method" value="cookies" class="btn btn-warning">Cookies</button>
          <button type="submit" name="method" value="mysql"   class="btn btn-success">MySQL</button>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white text-center py-3">
            <h3 class="mb-0">Laboratory Usage Application Form</h3>
          </div>

          <div class="card-body">

            <?php if ($flash !== ''): ?>
              <div class="alert alert-success"><?= e($flash) ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger">
                Please fix the errors below and submit again.
              </div>
            <?php endif; ?>

            <?php if ($active !== ''): ?>
              <?php $info = $INFO[$active]; ?>
              <div class="border rounded mb-4">
                <div class="bg-<?= e($info['color']) ?> <?= e($info['text']) ?> px-3 py-2">
                  <b>Saved Data (<?= e($info['title']) ?>)</b>
                  <span class="small ms-2">- <?= e($info['note']) ?></span>
                </div>
                <?php if ($data): ?>
                  <table class="table table-sm mb-0">
                    <?php foreach ($LABELS as $key => $label): ?>
                      <tr>
                        <th class="w-25"><?= e($label) ?></th>
                        <td><?= nl2br(e($data[$key] ?? '')) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </table>
                <?php else: ?>
                  <div class="p-3 text-muted"><?= e($info['empty']) ?></div>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <h6 class="text-muted mb-3">Applicant Information</h6>

            <div class="mb-3">
              <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" id="name" name="name" class="form-control<?= cls($errors,'name') ?>" value="<?= e($old['name'] ?? '') ?>">
              <?= err($errors,'name') ?>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="id_no" class="form-label">Matric No. / Staff No. <span class="text-danger">*</span></label>
                <input type="text" id="id_no" name="id_no" class="form-control<?= cls($errors,'id_no') ?>" value="<?= e($old['id_no'] ?? '') ?>">
                <?= err($errors,'id_no') ?>
              </div>
              <div class="col-md-6 mb-3">
                <label for="department" class="form-label">Department / Faculty <span class="text-danger">*</span></label>
                <input type="text" id="department" name="department" class="form-control<?= cls($errors,'department') ?>" value="<?= e($old['department'] ?? '') ?>">
                <?= err($errors,'department') ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Phone No. <span class="text-danger">*</span></label>
                <input type="text" id="phone" name="phone" placeholder="e.g. 012-3456789" class="form-control<?= cls($errors,'phone') ?>" value="<?= e($old['phone'] ?? '') ?>">
                <?= err($errors,'phone') ?>
              </div>
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="text" id="email" name="email" class="form-control<?= cls($errors,'email') ?>" value="<?= e($old['email'] ?? '') ?>">
                <?= err($errors,'email') ?>
              </div>
            </div>

            <hr>
            <h6 class="text-muted mb-3">Laboratory Usage Information</h6>

            <div class="mb-3">
              <label for="lab" class="form-label">Laboratory <span class="text-danger">*</span></label>
              <select id="lab" name="lab" class="form-select<?= cls($errors,'lab') ?>">
                <option value="">-- Select Laboratory --</option>
                <?php foreach ($LABS as $l): ?>
                  <option value="<?= e($l) ?>" <?= ($old['lab'] ?? '') === $l ? 'selected' : '' ?>><?= e($l) ?></option>
                <?php endforeach; ?>
              </select>
              <?= err($errors,'lab') ?>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label for="usage_date" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" id="usage_date" name="usage_date" min="<?= date('Y-m-d') ?>" class="form-control<?= cls($errors,'usage_date') ?>" value="<?= e($old['usage_date'] ?? '') ?>">
                <?= err($errors,'usage_date') ?>
              </div>
              <div class="col-md-4 mb-3">
                <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                <input type="time" id="start_time" name="start_time" class="form-control<?= cls($errors,'start_time') ?>" value="<?= e($old['start_time'] ?? '') ?>">
                <?= err($errors,'start_time') ?>
              </div>
              <div class="col-md-4 mb-3">
                <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                <input type="time" id="end_time" name="end_time" class="form-control<?= cls($errors,'end_time') ?>" value="<?= e($old['end_time'] ?? '') ?>">
                <?= err($errors,'end_time') ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label for="num_users" class="form-label">Number of Users <span class="text-danger">*</span></label>
                <input type="number" id="num_users" name="num_users" min="1" max="100" class="form-control<?= cls($errors,'num_users') ?>" value="<?= e($old['num_users'] ?? '') ?>">
                <?= err($errors,'num_users') ?>
              </div>
              <div class="col-md-8 mb-3">
                <label for="supervisor" class="form-label">Supervisor / Lecturer Name <span class="text-danger">*</span></label>
                <input type="text" id="supervisor" name="supervisor" class="form-control<?= cls($errors,'supervisor') ?>" value="<?= e($old['supervisor'] ?? '') ?>">
                <?= err($errors,'supervisor') ?>
              </div>
            </div>

            <div class="mb-3">
              <label for="equipment" class="form-label">Equipment Required</label>
              <textarea id="equipment" name="equipment" rows="2" class="form-control<?= cls($errors,'equipment') ?>" placeholder="e.g. Projector, 20 computers, microscope"><?= e($old['equipment'] ?? '') ?></textarea>
              <?= err($errors,'equipment') ?>
            </div>

            <div class="mb-3">
              <label for="purpose" class="form-label">Purpose of Use <span class="text-danger">*</span></label>
              <textarea id="purpose" name="purpose" rows="3" class="form-control<?= cls($errors,'purpose') ?>"><?= e($old['purpose'] ?? '') ?></textarea>
              <?= err($errors,'purpose') ?>
            </div>

            <div class="row align-items-end mb-3">
              <div class="col-md-6 mb-2 mb-md-0">
                <label for="method_choice" class="form-label">Save Method</label>
                <select id="method_choice" name="method_choice" class="form-select">
                  <option value="session">Session</option>
                  <option value="cookies">Cookies</option>
                  <option value="mysql">MySQL</option>
                </select>
              </div>
              <div class="col-md-6 d-grid">
                <button type="submit" class="btn btn-dark">Submit</button>
              </div>
            </div>

            <hr>
            <div class="small text-muted">
              <div><b>Session:</b> data is lost when the browser is closed</div>
              <div><b>Cookies:</b> data is lost when it expires</div>
              <div><b>MySQL:</b> data is stored permanently</div>
            </div>

          </div>
        </div>
      </form>

    </div>
  </div>
</div>
</body>
</html>