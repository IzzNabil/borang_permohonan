
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$data = [
    "id" => "",
    "nama" => "",
    "no_matrik" => "",
    "email" => "",
    "no_telefon" => "",
    "tarikh_permohonan" => ""
];

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM permohonan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }

    $stmt->close();
}

$paparan = $_GET['papar'] ?? "";

$mesej = $_SESSION['mesej'] ?? "";
unset($_SESSION['mesej']);

$sessionData = $_SESSION['data_permohonan'] ?? [];

$senarai = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");

require 'borang.view.php';

$conn->close();
?>
