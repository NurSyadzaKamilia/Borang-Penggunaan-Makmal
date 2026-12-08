<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'] ?? '';
    $no_kp = $_POST['no_kp'] ?? '';
    $email = $_POST['email'] ?? '';
    $matrik = $_POST['matrik'] ?? '';
    $program = $_POST['program'] ?? '';
    $makmal = $_POST['makmal'] ?? '';
    $tarikh = $_POST['tarikh'] ?? '';
    $masa = $_POST['masa'] ?? '';
    $tujuan = $_POST['tujuan'] ?? '';
    $bilangan = $_POST['bilangan'] ?? '';

    echo "Form submitted successfully!";

} else {
    echo "Please submit the form first.";
}

?>