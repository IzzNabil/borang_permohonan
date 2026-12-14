
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'permohonan';

$sumber = isset($_GET['sumber']) ? $_GET['sumber'] : 'session';

$data = array(
    'nama' => '',
    'no_matrik' => '',
    'no_telefon' => '',
    'emel' => '',
    'jantina' => ''
);

$ralat = array();
$mesej_db = '';

if (isset($_SESSION['mesej_db'])) {
    $mesej_db = $_SESSION['mesej_db'];
    unset($_SESSION['mesej_db']);
}

if (isset($_SESSION['ralat'])) {
    $ralat = $_SESSION['ralat'];

    if (isset($_SESSION['lama']) && is_array($_SESSION['lama'])) {
        $data = array_merge($data, $_SESSION['lama']);
    }

    unset($_SESSION['ralat']);
    unset($_SESSION['lama']);

} elseif ($sumber == 'session') {

    if (isset($_SESSION['permohonan']) && is_array($_SESSION['permohonan'])) {
        $data = array_merge($data, $_SESSION['permohonan']);
    }

} elseif ($sumber == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {
        $c = json_decode($_COOKIE['permohonan'], true);

        if (is_array($c)) {
            $data = array_merge($data, $c);
        }
    }

} elseif ($sumber == 'mysql') {

    $db = @mysqli_connect($db_host, $db_user, $db_pass, $db_nama);

    if (!$db) {
        $mesej_db = 'Tak boleh sambung MySQL: ' . mysqli_connect_error();
    } else {
        mysqli_set_charset($db, 'utf8mb4');

        $hasil = mysqli_query($db, "SELECT * FROM permohonan WHERE id = 1");

        if ($hasil) {
            $baris = mysqli_fetch_assoc($hasil);

            if ($baris) {
                $data = array_merge($data, $baris);
            }
        } else {
            $mesej_db = 'Gagal membaca data: ' . mysqli_error($db);
        }

        mysqli_close($db);
    }
}

function h($teks) {
    return htmlspecialchars((string)($teks ?? ''), ENT_QUOTES, 'UTF-8');
}

function salah($nama) {
    global $ralat;
    return isset($ralat[$nama]) ? ' is-invalid' : '';
}

function mesej($nama) {
    global $ralat;

    if (isset($ralat[$nama])) {
        echo '<div class="invalid-feedback">' . h($ralat[$nama]) . '</div>';
    }
}

function aktif($a, $b) {
    return $a == $b ? 'btn-primary' : 'btn-outline-primary';
}

require 'borang.view.php';

?>
