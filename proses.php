<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_telefon = trim($_POST['no_telefon'] ?? '');

$old = [
    'nama' => $nama,
    'no_matrik' => $no_matrik,
    'email' => $email,
    'no_telefon' => $no_telefon
];

$errors = [];

if (empty($nama)) {
    $errors[] = "Nama penuh wajib diisi.";
}

if (empty($no_matrik)) {
    $errors[] = "No matrik wajib diisi.";
}

if (empty($email)) {
    $errors[] = "Email wajib diisi.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak sah.";
}

if (empty($no_telefon)) {
    $errors[] = "No telefon wajib diisi.";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;

    header("Location: index.php");
    exit;
}

$_SESSION['permohonan'] = $old;

foreach ($old as $key => $value) {
    setcookie($key, $value, time() + 86400, "/");
}

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $check = $pdo->query(
        "SELECT id FROM permohonan ORDER BY id DESC LIMIT 1"
    );

    $existing = $check->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $stmt = $pdo->prepare(
            "UPDATE permohonan
             SET nama = ?, no_matrik = ?, email = ?,
                 no_telefon = ?, tarikh_permohonan = NOW()
             WHERE id = ?"
        );

        $stmt->execute([
            $nama,
            $no_matrik,
            $email,
            $no_telefon,
            $existing['id']
        ]);

        $_SESSION['flash'] = "Rekod berjaya dikemaskini.";

    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO permohonan
            (nama, no_matrik, email, no_telefon, tarikh_permohonan)
            VALUES (?, ?, ?, ?, NOW())"
        );

        $stmt->execute([
            $nama,
            $no_matrik,
            $email,
            $no_telefon
        ]);

        $_SESSION['flash'] = "Rekod berjaya disimpan.";
    }

} catch (PDOException $e) {
    $_SESSION['flash'] = "Ralat: Tidak dapat menyimpan data ke MySQL.";
}

header("Location: index.php?papar=mysql");
exit;