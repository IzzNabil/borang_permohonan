
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$view = $_GET['view'] ?? 'form';
$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM permohonan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();

    if (!$edit) {
        die("Rekod tidak dijumpai.");
    }

    $view = 'form';
}

$result = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';
?>
