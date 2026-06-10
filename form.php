<?php
$koneksi = mysqli_connect("localhost", "root", "", "pertemuan_5");

if (mysqli_connect_errno()) {
    echo "Gagal Terkoneksi";
}

$nama = '';
$alamat = '';

if (isset($_GET['nama']) && isset($_GET['alamat'])) {
    $nama = $_GET['nama'];
    $alamat = $_GET['alamat'];

    $query = "INSERT INTO biodata (nama, alamat) VALUES ('$nama', '$alamat')";
    mysqli_query($koneksi, $query);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form</title>
</head>
<body>
    <form method="GET" action="form.php">
        Nama<br>
        <input type="text" name="nama" placeholder="Masukkan nama"><br>
        Alamat<br>
        <input type="text" name="alamat" placeholder="Masukkan alamat"><br>
        <input type="submit" value="Submit">
    </form>

    <?php if ($nama || $alamat): ?>
        <p><b>Nama:</b> <?php echo htmlspecialchars($nama); ?></p>
        <p><b>Alamat:</b> <?php echo htmlspecialchars($alamat); ?></p>
    <?php endif; ?>
</body>
</html>