<?php
// SESSION SETTINGS
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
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

// Add new columns if using the previous table
$check = $conn->query("SHOW COLUMNS FROM permohonan LIKE 'no_kp'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE permohonan ADD no_kp VARCHAR(12)");
}

$check = $conn->query("SHOW COLUMNS FROM permohonan LIKE 'email'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE permohonan ADD email VARCHAR(100)");
}

// DEFAULT DATA
$data = [
    "nama" => "",
    "no_kp" => "",
    "email" => "",
    "matrik" => "",
    "program" => "",
    "makmal" => "",
    "tarikh" => "",
    "masa" => "",
    "tujuan" => "",
    "bilangan" => ""
];

// SELECT DATA SOURCE
$view = $_GET['view'] ?? 'session';

// SESSION DATA
if ($view == "session") {
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }
}

// COOKIES DATA
elseif ($view == "cookies") {
    foreach ($data as $key => $value) {
        $data[$key] = $_COOKIE['makmal_' . $key] ?? "";
    }
}

// MYSQL DATA
elseif ($view == "mysql") {
    $result = $conn->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    if ($result && $row = $result->fetch_assoc()) {
        foreach ($data as $key => $value) {
            $data[$key] = $row[$key] ?? "";
        }
    }
}        

// ERROR AND OLD INPUT
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];

unset($_SESSION['form_errors']);
unset($_SESSION['old_input']);

if (!empty($old)) {
    $data = array_merge($data, $old);
}

//Sediakan pemboleh ubah mesej ralat 
$error_nama='';
if (isset($errors['nama'])) { 
    $error_nama = e($errors['nama']);
}
     
$error_no_kp='';
if (isset($errors['no_kp'])) { 
    $error_no_kp = e($errors['no_kp']);
}       

$error_email='';
if (isset($errors['email'])) { 
    $error_email = e($errors['email']);
}       

$error_matrik='';
if (isset($errors['matrik'])) { 
    $error_matrik = e($errors['matrik']);
}       

$error_program='';
if (isset($errors['program'])) { 
    $error_program = e($errors['program']);
}       

$error_makmal='';
if (isset($errors['makmal'])) { 
    $error_makmal = '<div class="text-danger">' . e($errors['makmal']) . '</div>';
}       

$error_tarikh='';
if (isset($errors['tarikh'])) { 
    $error_tarikh = e($errors['tarikh']);
}       

$error_masa='';
if (isset($errors['masa'])) { 
    $error_masa = e($errors['masa']);
}       

$error_tujuan='';
if (isset($errors['tujuan'])) { 
    $error_tujuan = '<div class="text-danger">' . e($errors['tujuan']) . '</div>';
}       

$error_bilangan='';
if (isset($errors['bilangan'])) { 
    $error_bilangan = e($errors['bilangan']);
}       

// DISPLAY FUNCTION
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

 $options = [
             "Makmal Komputer 1",
             "Makmal Komputer 2",
             "Makmal Komputer 3"
            ];

// Bina senarai <option> siap-siap dalam index.php
$option_makmal_html = "";
foreach ($options as $option) {
    $selected = ($data['makmal'] == $option) ? 'selected' : '';
    $option_makmal_html .= '<option value="' . e($option) . '" ' . $selected . '>' . e($option) . '</option>';
}

// Sediakan pemboleh ubah mesej ralat
$error_makmal = "";
if (isset($errors['makmal'])) {
    $error_makmal = '<div class="text-danger">' . e($errors['makmal']) . '</div>';
}

if (isset($_GET['status']) && $_GET['status'] == 'success') { 
 $success_message = '<div class="alert alert-success" role="alert">
    Permohonan telah berjaya dihantar.</div>';
}

//LOAD VIEW
require 'borang.view.php'; 
    ?>