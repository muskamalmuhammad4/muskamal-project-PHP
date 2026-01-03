<?php
$errors = [];
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $no_telp = trim($_POST['no_telp']);
    $pesan = trim($_POST['pesan']);

    if (empty($nama)) {
        $errors[] = "Nama tidak boleh kosong.";
    }

    if (empty($no_telp)) {
        $errors[] = "Nomor telepon harus diisi.";
    } elseif (!ctype_digit($no_telp)) {
        $errors[] = "Nomor telepon harus berupa angka.";
    }

    if (empty($pesan)) {
        $errors[] = "Pesan tidak boleh kosong.";
    }

    if (empty($errors)) {
        $success_msg = "Data berhasil dikirim!";
    }
}
?>