
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef4fb;
            font-family: Arial, sans-serif;
        }

        .main-container {
            max-width: 950px;
            margin: 40px auto;
        }

        .main-card {
            background: white;
            border: 1px solid #b8cee5;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .section-card {
            background: white;
            border: 1px solid #b8cee5;
            border-radius: 10px;
            padding: 20px;
            margin-top: 22px;
        }

        .page-title {
            color: #164a80;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
            color: #29445f;
        }

        .form-control, .form-select {
            border: 1px solid #b8cee5;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2878bd;
            box-shadow: 0 0 0 0.2rem rgba(40,120,189,0.15);
        }

        .btn-primary {
            background: #1765a5;
            border-color: #1765a5;
        }

        .btn-primary:hover {
            background: #104b7c;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .table th {
            background: #e5f0fa;
            color: #164a80;
        }
    </style>
</head>

<body>

<div class="container main-container">

    <div class="main-card">

        <h3 class="page-title text-center mb-4">BORANG PERMOHONAN</h3>

        <div class="nav-buttons">
            <a href="index.php?view=session" class="btn btn-primary">Session</a>
            <a href="index.php?view=cookies" class="btn btn-primary">Cookies</a>
            <a href="index.php?view=mysql" class="btn btn-primary">MySQL</a>
        </div>

        <?php if (!empty($_SESSION['mesej'])): ?>
            <div class="alert alert-info">
                <?= e($_SESSION['mesej']) ?>
            </div>
            <?php unset($_SESSION['mesej']); ?>
        <?php endif; ?>

        <form action="proses.php" method="POST">

            <input type="hidden" name="edit_id" value="<?= e($edit['id'] ?? '') ?>">

            <div class="mb-3">
                <label class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= e($formData['nama']) ?>" required>
                <?php if (isset($errors['nama'])): ?>
                    <small class="text-danger"><?= e($errors['nama']) ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                <input type="text" name="no_matrik" class="form-control" value="<?= e($formData['no_matrik']) ?>" required>
                <?php if (isset($errors['no_matrik'])): ?>
                    <small class="text-danger"><?= e($errors['no_matrik']) ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="<?= e($formData['email']) ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <small class="text-danger"><?= e($errors['email']) ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                <input type="text" name="no_telefon" class="form-control" value="<?= e($formData['no_telefon']) ?>" required>
                <?php if (isset($errors['no_telefon'])): ?>
                    <small class="text-danger"><?= e($errors['no_telefon']) ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Tarikh Permohonan <span class="text-danger">*</span></label>
                <input type="date" name="tarikh_permohonan" class="form-control" value="<?= e($formData['tarikh_permohonan']) ?>" required>
                <?php if (isset($errors['tarikh_permohonan'])): ?>
                    <small class="text-danger"><?= e($errors['tarikh_permohonan']) ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
                <input type="text" name="no_kp" class="form-control" value="<?= e($formData['no_kp']) ?>" required>
                <?php if (isset($errors['no_kp'])): ?>
                    <small class="text-danger"><?= e($errors['no_kp']) ?></small>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="form-label">Jantina <span class="text-danger">*</span></label>
                <select name="jantina" class="form-select" required>
                    <option value="">-- Pilih Jantina --</option>
                    <option value="Lelaki" <?= $formData['jantina'] === 'Lelaki' ? 'selected' : '' ?>>Lelaki</option>
                    <option value="Perempuan" <?= $formData['jantina'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                <?php if (isset($errors['jantina'])): ?>
                    <small class="text-danger"><?= e($errors['jantina']) ?></small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <?= !empty($edit) ? 'Kemaskini' : 'Hantar' ?>
            </button>

        </form>

    </div>

    <?php if ($view === 'session'): ?>
        <div class="section-card">
            <h5 class="page-title mb-3">Data Session</h5>

            <?php if (!empty($_SESSION['permohonan'])): ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Bil.</th>
                            <th>Maklumat</th>
                            <th>Data Session</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($_SESSION['permohonan'] as $key => $value): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= e(ucwords(str_replace('_', ' ', $key))) ?></td>
                                <td><?= e($value) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted mb-0">Tiada data session.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($view === 'cookies'): ?>
        <div class="section-card">
            <h5 class="page-title mb-3">Data Cookies</h5>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Bil.</th>
                        <th>Maklumat</th>
                        <th>Data Cookies</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; $hasCookie = false; ?>
                    <?php foreach ($fields ?? ['nama', 'no_matrik', 'email', 'no_telefon', 'tarikh_permohonan', 'no_kp', 'jantina'] as $field): ?>
                        <?php if (isset($_COOKIE['permohonan_' . $field])): $hasCookie = true; ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= e(ucwords(str_replace('_', ' ', $field))) ?></td>
                                <td><?= e($_COOKIE['permohonan_' . $field]) ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if (!$hasCookie): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">Tiada data cookies.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($view === 'mysql'): ?>
        <div class="section-card">
            <h5 class="page-title mb-3">Data MySQL</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Bil.</th>
                            <th>Nama</th>
                            <th>No. Matrik</th>
                            <th>Email</th>
                            <th>No. Telefon</th>
                            <th>Tarikh</th>
                            <th>No. KP</th>
                            <th>Jantina</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php $i = 1; ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= e($row['nama']) ?></td>
                                    <td><?= e($row['no_matrik']) ?></td>
                                    <td><?= e($row['email']) ?></td>
                                    <td><?= e($row['no_telefon']) ?></td>
                                    <td><?= e($row['tarikh_permohonan']) ?></td>
                                    <td><?= e($row['no_kp']) ?></td>
                                    <td><?= e($row['jantina']) ?></td>
                                    <td>
                                        <a href="index.php?edit=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">Tiada rekod MySQL.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
