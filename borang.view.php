<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h3>Borang Permohonan</h3>
        </div>

        <div class="card-body">

            <div class="d-flex gap-2 mb-4">
                <a href="index.php?papar=session"
                   class="btn btn-primary">Session</a>

                <a href="index.php?papar=cookies"
                   class="btn btn-success">Cookies</a>

                <a href="index.php?papar=mysql"
                   class="btn btn-warning">MySQL</a>
            </div>

            <?php if ($flash): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($flash) ?>
                </div>
            <?php endif; ?>

            <?php if ($ralatDB): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($ralatDB) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <strong>Sila betulkan perkara berikut:</strong>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama"
                           class="form-control"
                           value="<?= htmlspecialchars($old['nama'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        No Matrik <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="no_matrik"
                           class="form-control"
                           value="<?= htmlspecialchars($old['no_matrik'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        No Telefon <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="no_telefon"
                           class="form-control"
                           value="<?= htmlspecialchars($old['no_telefon'] ?? '') ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Hantar Permohonan
                </button>

            </form>

            <hr>

            <h5 class="mb-3">
                Paparan Data: <?= htmlspecialchars(ucfirst($papar)) ?>
            </h5>

            <?php if (!empty($data)): ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <tr>
                            <th>Nama Penuh</th>
                            <td><?= htmlspecialchars($data['nama'] ?? '') ?></td>
                        </tr>

                        <tr>
                            <th>No Matrik</th>
                            <td><?= htmlspecialchars($data['no_matrik'] ?? '') ?></td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($data['email'] ?? '') ?></td>
                        </tr>

                        <tr>
                            <th>No Telefon</th>
                            <td><?= htmlspecialchars($data['no_telefon'] ?? '') ?></td>
                        </tr>

                        <?php if (isset($data['tarikh_permohonan'])): ?>
                            <tr>
                                <th>Tarikh Permohonan</th>
                                <td><?= htmlspecialchars($data['tarikh_permohonan']) ?></td>
                            </tr>
                        <?php endif; ?>

                    </table>
                </div>

            <?php else: ?>

                <div class="alert alert-secondary">
                    Tiada data untuk dipaparkan.
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>