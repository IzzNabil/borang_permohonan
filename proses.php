
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$fields = [
    'nama',
    'no_matrik',
    'email',
    'no_telefon',
    'tarikh_permohonan',
    'no_kp',
    'jantina'
];

$data = [];
$errors = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');

    if ($data[$field] === '') {
        $errors[$field] = "Ruangan ini wajib diisi.";
    }
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Format email tidak sah.";
}

$editId = (int)($_POST['edit_id'] ?? 0);

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header("Location: index.php" . ($editId > 0 ? "?edit=$editId" : ""));
    exit;
}

if ($editId > 0) {
    $sql = "UPDATE permohonan SET
        nama = ?,
        no_matrik = ?,
        email = ?,
        no_telefon = ?,
        tarikh_permohonan = ?,
        no_kp = ?,
        jantina = ?
        WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssi",
        $data['nama'],
        $data['no_matrik'],
        $data['email'],
        $data['no_telefon'],
        $data['tarikh_permohonan'],
        $data['no_kp'],
        $data['jantina'],
        $editId
    );
} else {
    $sql = "INSERT INTO permohonan (
        nama,
        no_matrik,
        email,
        no_telefon,
        tarikh_permohonan,
        no_kp,
        jantina
    ) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $data['nama'],
        $data['no_matrik'],
        $data['email'],
        $data['no_telefon'],
        $data['tarikh_permohonan'],
        $data['no_kp'],
        $data['jantina']
    );
}

if ($stmt->execute()) {
    $_SESSION['permohonan'] = $data;
    $_SESSION['mesej'] = $editId > 0
        ? "Data berjaya dikemaskini."
        : "Data berjaya disimpan.";

    foreach ($data as $key => $value) {
        setcookie("permohonan_" . $key, $value, time() + 300, "/");
    }
} else {
    $_SESSION['mesej'] = "Data gagal disimpan: " . $stmt->error;
}

header("Location: index.php?view=session");
exit;
?>
