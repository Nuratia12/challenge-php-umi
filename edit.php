<?php 
require'db/connection.php';

$id = $_GET['id'];
$query = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);
?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $student['id']; ?>"><br>

    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?= $student['name']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?= $student['email']; ?>" required><br><br>

    <label>Umur:</label><br>
    <input type="number" name="umur" value="<?= isset($student['age']) ? $student['age'] : ''; ?>" required><br><br>

    <label>Alamat:</label><br>
    <input type="text" name="alamat" value="<?= isset($student['alamat']) ? $student['alamat'] : ''; ?>" required><br><br>

    <button type="submit">Simpan</button>
</form>

</form>
