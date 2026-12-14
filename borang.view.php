
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            padding: 11px 18px;
            margin-top: 18px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .submit {
            background: #198754;
        }

        .session {
            background: #2563eb;
        }

        .cookies {
            background: #d97706;
        }

        .mysql {
            background: #15803d;
        }

        .new {
            background: #6c757d;
            color: white;
            padding: 11px 18px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 18px;
        }

        .message {
            background: #d1e7dd;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .result {
            background: #f1f5f9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #198754;
            color: white;
        }

        .edit {
            color: #2563eb;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Borang Permohonan</h2>

    <?php if ($mesej): ?>
        <div class="message">
            <?= htmlspecialchars($mesej) ?>
        </div>
    <?php endif; ?>

    <form action="proses.php" method="POST">

        <input type="hidden" name="id" value="<?= htmlspecialchars((string)$data['id']) ?>">

        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

        <label>No Matrik</label>
        <input type="text" name="no_matrik" value="<?= htmlspecialchars($data['no_matrik']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>

        <label>No Telefon</label>
        <input type="text" name="no_telefon" value="<?= htmlspecialchars($data['no_telefon']) ?>" required>

        <label>Tarikh Permohonan</label>
        <input type="date" name="tarikh_permohonan" value="<?= htmlspecialchars($data['tarikh_permohonan']) ?>" required>

        <button type="submit" class="submit">
            <?= $data['id'] ? "Kemaskini Rekod" : "Hantar Permohonan" ?>
        </button>

        <a href="index.php" class="new">Rekod Baharu</a>

    </form>

    <hr>

    <a href="index.php?papar=session">
        <button type="button" class="session">SESSION</button>
    </a>

    <a href="index.php?papar=cookies">
        <button type="button" class="cookies">COOKIES</button>
    </a>

    <a href="index.php?papar=mysql">
        <button type="button" class="mysql">MYSQL</button>
    </a>

    <?php if ($paparan === "session"): ?>

        <div class="result">
            <h3>SESSION</h3>

            <?php if (!empty($sessionData)): ?>
                <?php foreach ($sessionData as $key => $value): ?>
                    <p>
                        <strong><?= htmlspecialchars($key) ?>:</strong>
                        <?= htmlspecialchars($value) ?>
                    </p>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tiada data Session. Sila hantar borang dahulu.</p>
            <?php endif; ?>
        </div>

    <?php elseif ($paparan === "cookies"): ?>

        <div class="result">
            <h3>COOKIES</h3>

            <?php if (isset($_COOKIE['nama'])): ?>

                <p><strong>Nama:</strong> <?= htmlspecialchars($_COOKIE['nama']) ?></p>
                <p><strong>No Matrik:</strong> <?= htmlspecialchars($_COOKIE['no_matrik'] ?? '') ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($_COOKIE['email'] ?? '') ?></p>
                <p><strong>No Telefon:</strong> <?= htmlspecialchars($_COOKIE['no_telefon'] ?? '') ?></p>
                <p><strong>Tarikh Permohonan:</strong> <?= htmlspecialchars($_COOKIE['tarikh_permohonan'] ?? '') ?></p>

            <?php else: ?>

                <p>Tiada data Cookies.</p>

            <?php endif; ?>
        </div>

    <?php elseif ($paparan === "mysql"): ?>

        <div class="result">
            <h3>MYSQL</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No Matrik</th>
                    <th>Email</th>
                    <th>No Telefon</th>
                    <th>Tarikh</th>
                    <th>Tindakan</th>
                </tr>

                <?php if ($senarai && $senarai->num_rows > 0): ?>
                    <?php while ($row = $senarai->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['no_matrik']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['no_telefon']) ?></td>
                            <td><?= htmlspecialchars($row['tarikh_permohonan']) ?></td>
                            <td>
                                <a class="edit" href="index.php?edit=<?= (int)$row['id'] ?>">Edit</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Tiada rekod.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
