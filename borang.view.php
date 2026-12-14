
<?php
$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['old'], $_SESSION['errors']);

function value($name, $edit, $old) {
    return e($old[$name] ?? $edit[$name] ?? '');
}

function displaySession($data) {
    if (!is_array($data)) {
        return '<span>' . e($data) . '</span>';
    }

    $html = '<table class="table table-bordered table-sm mb-0">';

    foreach ($data as $key => $item) {
        $html .= '<tr>';
        $html .= '<th class="table-light" style="width:30%">' . e($key) . '</th>';
        $html .= '<td>';

        if (is_array($item)) {
            $html .= displaySession($item);
        } else {
            $html .= e($item);
        }

        $html .= '</td></tr>';
    }

    return $html . '</table>';
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h3>Borang Permohonan</h3>
        </div>

        <div class="card-body">

            <?php if (isset($_SESSION['mesej'])): ?>
                <div class="alert alert-info">
                    <?= e($_SESSION['mesej']) ?>
                </div>
                <?php unset($_SESSION['mesej']); ?>
            <?php endif; ?>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="index.php?view=form" class="btn btn-primary">Borang</a>
                <a href="index.php?view=session" class="btn btn-secondary">Session</a>
                <a href="index.php?view=cookies" class="btn btn-secondary">Cookies</a>
                <a href="index.php?view=mysql" class="btn btn-secondary">MySQL</a>
            </div>

            <?php if ($view === 'form'): ?>

                <h5 class="mb-3">
                    <?= $edit ? 'Kemaskini Permohonan' : 'Maklumat Permohonan' ?>
                </h5>

                <form action="proses.php" method="POST">
                    <input type="hidden" name="edit_id" value="<?= e($edit['id'] ?? '') ?>">

                    <div class="mb-3">
                        <label class="form-label">Nama *</label>
                        <input type="text" name="nama" class="form-control" value="<?= value('nama', $edit, $old) ?>" required>
                        <div class="text-danger"><?= e($errors['nama'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Matrik *</label>
                        <input type="text" name="no_matrik" class="form-control" value="<?= value('no_matrik', $edit, $old) ?>" required>
                        <div class="text-danger"><?= e($errors['no_matrik'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?= value('email', $edit, $old) ?>" required>
                        <div class="text-danger"><?= e($errors['email'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Telefon *</label>
                        <input type="text" name="no_telefon" class="form-control" value="<?= value('no_telefon', $edit, $old) ?>" required>
                        <div class="text-danger"><?= e($errors['no_telefon'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tarikh Permohonan *</label>
                        <input type="date" name="tarikh_permohonan" class="form-control" value="<?= value('tarikh_permohonan', $edit, $old) ?>" required>
                        <div class="text-danger"><?= e($errors['tarikh_permohonan'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Kad Pengenalan *</label>
                        <input type="text" name="no_kp" class="form-control" value="<?= value('no_kp', $edit, $old) ?>" required>
                        <div class="text-danger"><?= e($errors['no_kp'] ?? '') ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jantina *</label>
                        <select name="jantina" class="form-select" required>
                            <option value="">Pilih Jantina</option>
                            <option value="Lelaki" <?= value('jantina', $edit, $old) === 'Lelaki' ? 'selected' : '' ?>>Lelaki</option>
                            <option value="Perempuan" <?= value('jantina', $edit, $old) === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                        <div class="text-danger"><?= e($errors['jantina'] ?? '') ?></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Hantar</button>
                    <a href="index.php" class="btn btn-secondary">Back</a>
                </form>

            <?php elseif ($view === 'session'): ?>

                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">Session</div>
                    <div class="card-body">
                        <?php if (!empty($_SESSION)): ?>
                            <?php foreach ($_SESSION as $key => $item): ?>
                                <div class="mb-3">
                                    <h6 class="fw-bold"><?= e($key) ?></h6>
                                    <?= displaySession($item) ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">Tiada data Session.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php elseif ($view === 'cookies'): ?>

                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">Cookies</div>
                    <div class="card-body">

                        <?php
                        $cookieFields = [
                            'nama' => 'Nama',
                            'no_matrik' => 'No. Matrik',
                            'email' => 'Email',
                            'no_telefon' => 'No. Telefon',
                            'tarikh_permohonan' => 'Tarikh Permohonan',
                            'no_kp' => 'No. Kad Pengenalan',
                            'jantina' => 'Jantina'
                        ];

                        $hasCookies = false;

                        foreach ($cookieFields as $key => $label) {
                            if (isset($_COOKIE['permohonan_' . $key])) {
                                $hasCookies = true;
                                break;
                            }
                        }
                        ?>

                        <?php if ($hasCookies): ?>
                            <table class="table table-bordered table-striped">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>Maklumat</th>
                                        <th>Data Cookies</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $bil = 1; ?>
                                    <?php foreach ($cookieFields as $key => $label): ?>
                                        <?php if (isset($_COOKIE['permohonan_' . $key])): ?>
                                            <tr>
                                                <td><?= $bil++ ?></td>
                                                <td><?= e($label) ?></td>
                                                <td><?= e($_COOKIE['permohonan_' . $key]) ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p class="text-muted mb-0">Cookies disimpan selama 5 minit.</p>
                        <?php else: ?>
                            <p class="text-muted mb-0">Tiada data Cookies. Hantar borang terlebih dahulu.</p>
                        <?php endif; ?>

                    </div>
                </div>

            <?php elseif ($view === 'mysql'): ?>

                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">Senarai Permohonan MySQL</div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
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
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= e($row['id']) ?></td>
                                            <td><?= e($row['nama']) ?></td>
                                            <td><?= e($row['no_matrik']) ?></td>
                                            <td><?= e($row['email']) ?></td>
                                            <td><?= e($row['no_telefon']) ?></td>
                                            <td><?= e($row['tarikh_permohonan']) ?></td>
                                            <td><?= e($row['no_kp']) ?></td>
                                            <td><?= e($row['jantina']) ?></td>
                                            <td>
                                                <a href="index.php?edit=<?= e($row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">Tiada rekod.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
