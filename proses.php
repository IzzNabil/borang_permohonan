
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'permohonan';

$tempoh_cookie = 120;

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

function gagal($mesej) {
    $_SESSION['mesej_db'] = $mesej;
    header('Location: index.php?sumber=mysql');
    exit;
}

$data = array(
    'nama' => isset($_POST['nama']) ? trim($_POST['nama']) : '',
    'no_matrik' => isset($_POST['no_matrik']) ? trim($_POST['no_matrik']) : '',
    'no_telefon' => isset($_POST['no_telefon']) ? trim($_POST['no_telefon']) : '',
    'emel' => isset($_POST['emel']) ? trim($_POST['emel']) : '',
    'jantina' => isset($_POST['jantina']) ? trim($_POST['jantina']) : ''
);

$ralat = array();

if ($data['nama'] == '') {
    $ralat['nama'] = 'Sila isi nama penuh.';
} elseif (strlen($data['nama']) > 100) {
    $ralat['nama'] = 'Nama terlalu panjang (maksimum 100 aksara).';
}

if ($data['no_matrik'] == '') {
    $ralat['no_matrik'] = 'Sila isi nombor matrik.';
} elseif (!ctype_alnum($data['no_matrik'])) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah huruf dan nombor sahaja.';
} elseif (strlen($data['no_matrik']) < 8 || strlen($data['no_matrik']) > 15) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah antara 8 hingga 15 aksara.';
}

if ($data['no_telefon'] == '') {
    $ralat['no_telefon'] = 'Sila isi nombor telefon.';
} elseif (!ctype_digit($data['no_telefon'])) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah angka sahaja.';
} elseif (strlen($data['no_telefon']) < 10 || strlen($data['no_telefon']) > 11) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah 10 atau 11 digit.';
}

if ($data['emel'] == '') {
    $ralat['emel'] = 'Sila isi e-mel.';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $ralat['emel'] = 'E-mel anda tidak lengkap.';
} elseif (strlen($data['emel']) > 100) {
    $ralat['emel'] = 'E-mel terlalu panjang (maksimum 100 aksara).';
}

if ($data['jantina'] == '') {
    $ralat['jantina'] = 'Sila pilih jantina.';
} elseif (!in_array($data['jantina'], array('Lelaki', 'Perempuan'))) {
    $ralat['jantina'] = 'Pilihan jantina tidak sah.';
}

if (count($ralat) > 0) {
    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama'] = $data;

    header('Location: index.php');
    exit;
}

$db = @mysqli_connect($db_host, $db_user, $db_pass, $db_nama);

if (!$db) {
    gagal('Tak boleh sambung MySQL: ' . mysqli_connect_error());
}

mysqli_set_charset($db, 'utf8mb4');

$semak = mysqli_query($db, "SELECT id FROM permohonan WHERE id = 1");

if (!$semak) {
    gagal('Gagal semak data: ' . mysqli_error($db));
}

if (mysqli_num_rows($semak) > 0) {

    $sql = "UPDATE permohonan SET
            nama = ?,
            no_matrik = ?,
            no_telefon = ?,
            emel = ?,
            jantina = ?
            WHERE id = 1";

} else {

    $sql = "INSERT INTO permohonan
            (id, nama, no_matrik, no_telefon, emel, jantina)
            VALUES (1, ?, ?, ?, ?, ?)";
}

$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    gagal('Gagal menyediakan arahan: ' . mysqli_error($db));
}

mysqli_stmt_bind_param(
    $stmt,
    'sssss',
    $data['nama'],
    $data['no_matrik'],
    $data['no_telefon'],
    $data['emel'],
    $data['jantina']
);

if (!mysqli_stmt_execute($stmt)) {
    gagal('Gagal simpan data: ' . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_close($db);

$_SESSION['permohonan'] = $data;

setcookie('permohonan', json_encode($data), time() + $tempoh_cookie, '/');

header('Location: index.php?sumber=session');
exit;

?>
