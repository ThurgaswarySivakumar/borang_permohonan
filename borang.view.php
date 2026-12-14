<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Penggunaan Makmal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-4">

    <!-- 3 BUTTON SAHAJA -->
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="index.php?view=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?view=cookies" class="btn btn-warning text-dark">
            Cookies
        </a>

        <a href="index.php?view=mysql" class="btn btn-success">
            MySQL
        </a>

    </div>

    <!-- MAIN CARD -->
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white text-center p-4">

            <h2 class="h3 mb-1">
                BORANG PERMOHONAN PENGGUNAAN MAKMAL
            </h2>

            <p class="mb-0">
                Sistem Pengurusan Tempahan &amp; Penggunaan Makmal
            </p>

        </div>

        <div class="card-body p-4">

            <!-- TAJUK BORANG -->
            <h5 class="mb-3">

                <?php
                if ($view == 'session') {
                    echo "Maklumat Pemohon (Session)";
                } elseif ($view == 'cookies') {
                    echo "Maklumat Pemohon (Cookies)";
                } elseif ($view == 'mysql') {
                    echo "Maklumat Pemohon (MySQL)";
                } else {
                    echo "Maklumat Pemohon & Penggunaan Makmal";
                }
                ?>

            </h5>

            <p class="small text-secondary mb-3">
                <span class="text-danger">*</span> Wajib diisi.
            </p>

            <!-- FORM -->
            <form action="proses.php" method="POST" novalidate>

                <!-- NAMA -->
                <div class="mb-3">

                    <label for="nama" class="form-label fw-bold">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           id="nama"
                           class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           placeholder="Masukkan nama penuh"
                           value="<?= e($formData['nama'] ?? '') ?>">

                    <?php if (isset($errors['nama'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['nama']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- NO MATRIK -->
                <div class="mb-3">

                    <label for="no_matrik" class="form-label fw-bold">
                        No. Matrik / No. Pendaftaran
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_matrik"
                           id="no_matrik"
                           class="form-control <?= isset($errors['no_matrik']) ? 'is-invalid' : '' ?>"
                           placeholder="Masukkan no. matrik"
                           value="<?= e($formData['no_matrik'] ?? '') ?>">

                    <?php if (isset($errors['no_matrik'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['no_matrik']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- PROGRAM -->
                <div class="mb-3">

                    <label for="program" class="form-label fw-bold">
                        Program / Jabatan <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="program"
                           id="program"
                           class="form-control <?= isset($errors['program']) ? 'is-invalid' : '' ?>"
                           placeholder="Masukkan program atau jabatan"
                           value="<?= e($formData['program'] ?? '') ?>">

                    <?php if (isset($errors['program'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['program']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- SEMESTER -->
                <div class="mb-3">

                    <label for="semester" class="form-label fw-bold">
                        Semester <span class="text-danger">*</span>
                    </label>

                    <select name="semester"
                            id="semester"
                            class="form-select <?= isset($errors['semester']) ? 'is-invalid' : '' ?>">

                        <option value="">-- Pilih Semester --</option>

                        <?php for ($i = 1; $i <= 6; $i++) { ?>

                            <option value="<?= $i ?>"
                                <?= ((string)($formData['semester'] ?? '') === (string)$i) ? 'selected' : '' ?>>

                                Semester <?= $i ?>

                            </option>

                        <?php } ?>

                    </select>

                    <?php if (isset($errors['semester'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['semester']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- TELEFON -->
                <div class="mb-3">

                    <label for="telefon" class="form-label fw-bold">
                        No. Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="telefon"
                           id="telefon"
                           class="form-control <?= isset($errors['telefon']) ? 'is-invalid' : '' ?>"
                           placeholder="Contoh: 0123456789"
                           value="<?= e($formData['telefon'] ?? '') ?>">

                    <?php if (isset($errors['telefon'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['telefon']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- MAKMAL -->
                <div class="mb-3">

                    <label for="makmal" class="form-label fw-bold">
                        Nama / Kod Makmal <span class="text-danger">*</span>
                    </label>

                    <select name="makmal"
                            id="makmal"
                            class="form-select <?= isset($errors['makmal']) ? 'is-invalid' : '' ?>">

                        <option value="">-- Pilih Makmal --</option>

                        <?php foreach ($senaraiMakmal as $m) { ?>

                            <option value="<?= e($m) ?>"
                                <?= (($formData['makmal'] ?? '') === $m) ? 'selected' : '' ?>>

                                <?= e($m) ?>

                            </option>

                        <?php } ?>

                    </select>

                    <?php if (isset($errors['makmal'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['makmal']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- TARIKH -->
                <div class="mb-3">

                    <label for="tarikh_guna" class="form-label fw-bold">
                        Tarikh Penggunaan <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tarikh_guna"
                           id="tarikh_guna"
                           class="form-control <?= isset($errors['tarikh_guna']) ? 'is-invalid' : '' ?>"
                           value="<?= e($formData['tarikh_guna'] ?? '') ?>">

                    <?php if (isset($errors['tarikh_guna'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['tarikh_guna']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- MASA -->
                <div class="row g-3 mb-3">

                    <div class="col-md-6">

                        <label for="masa_mula" class="form-label fw-bold">
                            Masa Mula <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="masa_mula"
                               id="masa_mula"
                               class="form-control <?= isset($errors['masa_mula']) ? 'is-invalid' : '' ?>"
                               value="<?= e($formData['masa_mula'] ?? '') ?>">

                        <?php if (isset($errors['masa_mula'])) { ?>
                            <div class="text-danger small mt-1">
                                <?= e($errors['masa_mula']) ?>
                            </div>
                        <?php } ?>

                    </div>

                    <div class="col-md-6">

                        <label for="masa_tamat" class="form-label fw-bold">
                            Masa Tamat <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="masa_tamat"
                               id="masa_tamat"
                               class="form-control <?= isset($errors['masa_tamat']) ? 'is-invalid' : '' ?>"
                               value="<?= e($formData['masa_tamat'] ?? '') ?>">

                        <?php if (isset($errors['masa_tamat'])) { ?>
                            <div class="text-danger small mt-1">
                                <?= e($errors['masa_tamat']) ?>
                            </div>
                        <?php } ?>

                    </div>

                </div>

                <!-- TUJUAN -->
                <div class="mb-3">

                    <label for="tujuan" class="form-label fw-bold">
                        Tujuan Penggunaan Makmal
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="tujuan"
                              id="tujuan"
                              class="form-control <?= isset($errors['tujuan']) ? 'is-invalid' : '' ?>"
                              rows="4"
                              placeholder="Nyatakan tujuan penggunaan makmal"><?= e($formData['tujuan'] ?? '') ?></textarea>

                    <?php if (isset($errors['tujuan'])) { ?>
                        <div class="text-danger small mt-1">
                            <?= e($errors['tujuan']) ?>
                        </div>
                    <?php } ?>

                </div>

                <!-- SUBMIT -->
                <div class="d-grid gap-2 mt-4">

                    <button type="submit" class="btn btn-primary btn-lg">
                        Submit
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>