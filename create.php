<?php
require 'db/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['nama'];
    $email  = $_POST['email'];
    $umur   = $_POST['umur'];
    $alamat = $_POST['alamat'];

    $query = "INSERT INTO students (name, email, age, alamat) 
              VALUES ('$name', '$email', '$umur', '$alamat')";

    if (mysqli_query($conn, $query)) {
        echo "Data berhasil disimpan!<br>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h1>Input Data Siswa</h1>
<form action="" method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Umur:</label><br>
    <input type="number" name="umur" required><br><br>

    <label>Alamat:</label><br>
    <input type="text" name="alamat" required><br><br>

    <button type="submit">Simpan</button>
</form>
