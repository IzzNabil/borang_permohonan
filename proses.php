
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? "");
$no_matrik = trim($_POST['no_matrik'] ?? "");
$email = trim($_POST['email'] ?? "");
$no_telefon = trim($_POST['no_telefon'] ?? "");
$tarikh_permohonan = trim($_POST['tarikh_permohonan'] ?? "");

if (
    $nama === "" ||
    $no_matrik === "" ||
    $email === "" ||
    $no_telefon === "" ||
    $tarikh_permohonan === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $_SESSION['mesej'] = "Sila lengkapkan semua maklumat dengan betul.";
    header("Location: index.php");
    exit;
}

if ($id > 0) {
    $stmt = $conn->prepare("UPDATE permohonan SET nama=?, no_matrik=?, email=?, no_telefon=?, tarikh_permohonan=? WHERE id=?");
    $stmt->bind_param("sssssi", $nama, $no_matrik, $email, $no_telefon, $tarikh_permohonan, $id);
    $successMessage = "Rekod berjaya dikemaskini.";
} else {
    $stmt = $conn->prepare("INSERT INTO permohonan (nama, no_matrik, email, no_telefon, tarikh_permohonan) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $no_matrik, $email, $no_telefon, $tarikh_permohonan);
    $successMessage = "Rekod baharu berjaya ditambah.";
}

if ($stmt->execute()) {

    $_SESSION['data_permohonan'] = [
        "nama" => $nama,
        "no_matrik" => $no_matrik,
        "email" => $email,
        "no_telefon" => $no_telefon,
        "tarikh_permohonan" => $tarikh_permohonan
    ];

    setcookie("nama", $nama, time() + 3600, "/");
    setcookie("no_matrik", $no_matrik, time() + 3600, "/");
    setcookie("email", $email, time() + 3600, "/");
    setcookie("no_telefon", $no_telefon, time() + 3600, "/");
    setcookie("tarikh_permohonan", $tarikh_permohonan, time() + 3600, "/");

    $_SESSION['mesej'] = $successMessage;

} else {
    $_SESSION['mesej'] = "Ralat: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: index.php");
exit;
?>
