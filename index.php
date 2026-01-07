<?php
require 'db/connection.php';

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . " - " .  $row['email'];
    echo ' <a href="edit.php?id='. $row['id'].' ">EDIT</a>';
    echo '   ';
    echo ' <a href="delete.php?id='. $row['id'].' " onclick="return confirm(\'Yakin mau dihapus\')">HAPUS</a> <br>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belajar Database</title>
</head>
<body>
    <h1>Message Form</h1>

<form action="create.php" method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Umur:</label><br>
    <input type="number" name="umur"><br><br>

    <label>Alamat:</label><br>
    <input type="text" name="alamat"><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>