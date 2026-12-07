<?php
session_start();

$papar = $_GET['papar'] ?? '';
$cookie_nama = $_COOKIE['nama'] ?? '';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <!-- TAJUK DAN BUTTON -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <h2>Borang Permohonan</h2>

            <div class="btn-group">
                <a href="?papar=session" class="btn btn-primary">Session</a>
                <a href="?papar=cookies" class="btn btn-success">Cookies</a>
                <a href="?papar=mysql" class="btn btn-dark">MySQL</a>
            </div>

        </div>

        <hr>

        <?php
        $paparanData = [];

        if ($papar == 'session' && isset($_SESSION['permohonan'])) {

            $paparanData[] = $_SESSION['permohonan'];

        }

        elseif ($papar == 'cookies') {

            if (isset($_COOKIE['nama'])) {

                $paparanData[] = [
                    'nama' => $_COOKIE['nama'],
                    'no_matrik' => $_COOKIE['no_matrik'] ?? '',
                    'email' => $_COOKIE['email'] ?? '',
                    'no_telefon' => $_COOKIE['no_telefon'] ?? '',
                    'tarikh_permohonan' => '-'
                ];

            }

        }

        elseif ($papar == 'mysql') {

            try {

                $pdo = new PDO(
                    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
                    "root",
                    ""
                );

                $stmt = $pdo->query("SELECT * FROM permohonan ORDER BY id DESC");

                $paparanData = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {

                echo "Database error.";

            }

        }
        ?>

        <?php if ($papar != ''): ?>

            <h4 class="mb-3">
                Data <?= htmlspecialchars(ucfirst($papar)) ?>
            </h4>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>No Matrik</th>
                            <th>Email</th>
                            <th>No Telefon</th>
                            <th>Tarikh Permohonan</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($paparanData)): ?>

                        <?php foreach ($paparanData as $row): ?>

                            <tr>
                                <td><?= htmlspecialchars((string)($row['id'] ?? '-')) ?></td>

                                <td><?= htmlspecialchars($row['nama'] ?? $row['Nama'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['no_matrik'] ?? $row['No Matrik'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['email'] ?? $row['Email'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['no_telefon'] ?? $row['No Telefon'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['tarikh_permohonan'] ?? '-') ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Tiada data dijumpai.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control"
                    value="<?= htmlspecialchars($cookie_nama) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Matrik</label>
                    <input type="text" name="no_matrik" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Telefon</label>
                    <input type="text" name="no_telefon" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Hantar Permohonan
                </button>

            </form>

        <?php endif; ?>

        <hr>

        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            Kembali ke Borang
        </a>

    </div>

</div>

</body>
</html>
