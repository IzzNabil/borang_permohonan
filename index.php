<?php
session_start();

$papar = $_GET['papar'] ?? 'session';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? null;

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

$data = [];
$senarai = [];
$ralatDB = '';

if ($papar == 'session') {
    $data = $_SESSION['permohonan'] ?? [];

} elseif ($papar == 'cookies') {
    foreach (['nama', 'no_matrik', 'email', 'no_telefon'] as $field) {
        if (isset($_COOKIE[$field])) {
            $data[$field] = $_COOKIE[$field];
        }
    }

} elseif ($papar == 'mysql') {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
            "root",
            ""
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query(
            "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
        );

        $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
        $ralatDB = "Database tidak dapat dihubungkan.";
    }
}
require 'borang.view.php';