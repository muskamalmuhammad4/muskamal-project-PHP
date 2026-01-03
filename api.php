<?php
if (isset($_GET['api']) && $_GET['api'] == 'true') {
    header('Content-Type: application/json'); 
    
    $response = [
        "status" => "success",
        "message" => "Halo Muskamal! API berhasil diakses.",
        "data" => [
            "server_time" => date("Y-m-d H:i:s"),
            "timezone" => date_default_timezone_get(),
            "developer" => "Muskamal & Gemini",
            "version" => "1.0.0"
        ]
    ];

    echo json_encode($response);
    exit; 
}
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (empty($nama)) $errors[] = "Nama tidak boleh kosong.";
    if (empty($no_telp)) {
        $errors[] = "Nomor telepon harus diisi.";
    } elseif (!ctype_digit($no_telp)) {
        $errors[] = "Nomor telepon harus berupa angka.";
    }
    if (empty($pesan)) $errors[] = "Pesan tidak boleh kosong.";

    if (empty($errors)) {
        $success_msg = "Data berhasil dikirim!";
    }
}