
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

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    $editId = (int)($_POST['edit_id'] ?? 0);

    header("Location: index.php" . ($editId ? "?edit=$editId" : ""));
    exit;
}

$editId = (int)($_POST['edit_id'] ?? 0);

if ($editId > 0) {
    $sql = "UPDATE permohonan SET
        nama=?,
        no_matrik=?,
        email=?,
        no_telefon=?,
        tarikh_permohonan=?,
        no_kp=?,
        no_pendaftaran=?,
        jantina=?,
        telefon=?
        WHERE id=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssssi",
        $data['nama'],
        $data['no_matrik'],
        $data['email'],
        $data['no_telefon'],
        $data['tarikh_permohonan'],
        $data['no_kp'],
        $data['no_matrik'],
        $data['jantina'],
        $data['no_telefon'],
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
        no_pendaftaran,
        jantina,
        program,
        semester,
        telefon,
        blok,
        sebab,
        jenis_bilik
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, '', '', ?, '', '', '')";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssss",
        $data['nama'],
        $data['no_matrik'],
        $data['email'],
        $data['no_telefon'],
        $data['tarikh_permohonan'],
        $data['no_kp'],
        $data['no_matrik'],
        $data['jantina'],
        $data['no_telefon']
    );
}

if ($stmt->execute()) {
    foreach ($data as $key => $value) {
        setcookie("permohonan_" . $key, $value, time() + 300, "/");
    }

    $_SESSION['mesej'] = "Permohonan berjaya disimpan.";
} else {
    $_SESSION['mesej'] = "Permohonan gagal disimpan: " . $stmt->error;
}

header("Location: index.php?view=mysql");
exit;
?>
