
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "borang_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS permohonan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    no_matrik VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL,
    no_telefon VARCHAR(30) NOT NULL,
    tarikh_permohonan DATE NOT NULL,
    no_kp VARCHAR(30) NOT NULL,
    jantina VARCHAR(20) NOT NULL
)");

$fields = [
    'nama',
    'no_matrik',
    'email',
    'no_telefon',
    'tarikh_permohonan',
    'no_kp',
    'jantina'
];

$view = $_GET['view'] ?? 'form';
$edit = null;
$formData = array_fill_keys($fields, '');
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM permohonan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit = $stmt->get_result()->fetch_assoc();

    if ($edit) {
        foreach ($fields as $field) {
            $formData[$field] = $edit[$field] ?? '';
        }
    }

    $view = 'form';
} else {
    if ($view === 'session' && isset($_SESSION['permohonan'])) {
        $formData = array_merge($formData, $_SESSION['permohonan']);
    } elseif ($view === 'cookies') {
        foreach ($fields as $field) {
            $formData[$field] = $_COOKIE['permohonan_' . $field] ?? '';
        }
    } elseif ($view === 'mysql') {
        $latest = $conn->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1")->fetch_assoc();

        if ($latest) {
            foreach ($fields as $field) {
                $formData[$field] = $latest[$field] ?? '';
            }
        }
    } elseif (isset($_SESSION['permohonan'])) {
        $formData = array_merge($formData, $_SESSION['permohonan']);
    }
}

if (!empty($old)) {
    $formData = array_merge($formData, $old);
}

$result = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';
?>
