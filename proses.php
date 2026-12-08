<?php
// SESSION SETTINGS
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// Connect to MySQL
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS makmal_db");
$conn->select_db("makmal_db");

// CREATE TABLE
$conn->query("CREATE TABLE IF NOT EXISTS permohonan (
    id INT PRIMARY KEY,
    nama VARCHAR(100),
    no_kp VARCHAR(12),
    email VARCHAR(100),
    matrik VARCHAR(30),
    program VARCHAR(100),
    makmal VARCHAR(100),
    tarikh DATE,
    masa VARCHAR(10),
    tujuan TEXT,
    bilangan INT
)");

// UPDATE OLD TABLE STRUCTURE IF NEEDED
$check = $conn->query("SHOW COLUMNS FROM permohonan LIKE 'no_kp'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE permohonan ADD no_kp VARCHAR(12)");
}

$check = $conn->query("SHOW COLUMNS FROM permohonan LIKE 'email'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE permohonan ADD email VARCHAR(100)");
}

    // RECEIVE FORM DATA
    $data = [
        "nama" => trim($_POST['nama'] ?? ''),
        "no_kp" => trim($_POST['no_kp'] ?? ''),
        "email" => trim($_POST['email'] ?? ''),
        "matrik" => trim($_POST['matrik'] ?? ''),
        "program" => trim($_POST['program'] ?? ''),
        "makmal" => trim($_POST['makmal'] ?? ''),
        "tarikh" => trim($_POST['tarikh'] ?? ''),
        "masa" => trim($_POST['masa'] ?? ''),
        "tujuan" => trim($_POST['tujuan'] ?? ''),
        "bilangan" => trim($_POST['bilangan'] ?? '')
    ];

    // VALIDATION
    $errors = [];

    if ($data['nama'] == '') {
        $errors['nama'] = "Sila isi nama penuh.";
    }

    if ($data['no_kp'] == '') {
        $errors['no_kp'] = "Sila isi nombor kad pengenalan.";
    } elseif (!preg_match('/^[0-9]{12}$/', $data['no_kp'])) {
        $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit angka sahaja.";
    }

    if ($data['email'] == '') {
        $errors['email'] = "Sila isi alamat e-mel.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Sila masukkan e-mel yang lengkap.";
    }

    if ($data['matrik'] == '') {
        $errors['matrik'] = "Sila isi nombor matrik.";
    }

    if ($data['program'] == '') {
        $errors['program'] = "Sila isi program.";
    }

    $validLabs = [
        "Makmal Komputer 1",
        "Makmal Komputer 2",
        "Makmal Komputer 3"
    ];

    if (!in_array($data['makmal'], $validLabs, true)) {
        $errors['makmal'] = "Sila pilih nama makmal.";
    }

    $date = DateTime::createFromFormat('!Y-m-d', $data['tarikh']);

    if (!$date || $date->format('Y-m-d') != $data['tarikh']) {
        $errors['tarikh'] = "Sila pilih tarikh penggunaan.";
    }

    if (!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $data['masa'])) {
        $errors['masa'] = "Sila pilih masa penggunaan.";
    }

    if ($data['tujuan'] == '') {
        $errors['tujuan'] = "Sila isi tujuan penggunaan.";
    }

    if (!ctype_digit($data['bilangan']) || (int)$data['bilangan'] < 1) {
        $errors['bilangan'] = "Sila masukkan bilangan pelajar yang sah.";
    }

    // IF VALIDATION FAILS
    if (!empty($errors)) {

        $_SESSION['form_errors'] = $errors;
        $_SESSION['old_input'] = $data;

        header("Location: index.php");
        exit();

// 1. SAVE SESSION
    $_SESSION['permohonan'] = $data;

// 2. SAVE COOKIES (2 MINUTES)
foreach ($data as $key => $value) {

    setcookie(
        'makmal_' . $key,
        (string)$value,
        time() + 120,
        '/'
    );

}

 // 3. CHECK MYSQL RECORD
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

// UPDATE IF RECORD EXISTS
if ($check->num_rows > 0) {

    $stmt = $conn->prepare(
        "UPDATE permohonan SET
        nama = ?,
        no_kp = ?,
        email = ?,
        matrik = ?,
        program = ?,
        makmal = ?,
        tarikh = ?,
        masa = ?,
        tujuan = ?,
        bilangan = ?
        WHERE id = 1"
    );

    $stmt->bind_param(
        "sssssssssi",
        $data['nama'],
        $data['no_kp'],
        $data['email'],
        $data['matrik'],
        $data['program'],
        $data['makmal'],
        $data['tarikh'],
        $data['masa'],
        $data['tujuan'],
        $data['bilangan']
    );

} else {

    // INSERT IF NO RECORD EXISTS
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_kp, email, matrik, program,
        makmal, tarikh, masa, tujuan, bilangan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssssssi",
        $data['nama'],
        $data['no_kp'],
        $data['email'],
        $data['matrik'],
        $data['program'],
        $data['makmal'],
        $data['tarikh'],
        $data['masa'],
        $data['tujuan'],
        $data['bilangan']
    );

}

// EXECUTE QUERY
if ($stmt->execute()) {

    header("Location: index.php?status=success");
    exit();

} else {

    die("Database error: " . $stmt->error);

}


    } else {

        echo "Validation successful!";

    }

} else {
    echo "Please submit the form first.";
}
?>