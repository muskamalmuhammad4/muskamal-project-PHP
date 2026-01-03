<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak Muh. Muskamal Irba</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 400px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 8px; }
        button { background-color: #007bff; color: white; border: none; padding: 10px; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>Isi Dibawah Ini</h2>
    
    <form action="index.php" method="POST">
        <div class="input-group">
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </div>
        
        <div class="input-group">
            <label>No. Telepon:</label>
            <input type="tel" name="no_telp" required>
        </div>
        
        <div class="input-group">
            <label>Pesan:</label>
            <textarea name="pesan" rows="4" required></textarea>
        </div>
        
        <button type="submit" name="submit">Kirim Pesan</button>
    </form>

    <hr>

    <?php
    if (isset($_POST['submit'])) {
        $nama = htmlspecialchars($_POST['nama']);
        $no_telp = htmlspecialchars($_POST['no_telp']);
        $pesan = htmlspecialchars($_POST['pesan']);

        echo "<h3>Hasil Input:</h3>";
        echo "Nama: " . $nama . "<br>";
        echo "No. Telp: " . $no_telp . "<br>";
        echo "Pesan: " . $pesan;
    }
    ?>
</div>

</body>
</html>