<?php 
require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id    = $_POST['id'];
    $name  = $_POST['nama'];
    $email = $_POST['email'];
    $umur  = $_POST['umur'];
    $alamat = $_POST['alamat'];

    $query = "UPDATE students 
              SET name='$name', email='$email', age='$umur', alamat='$alamat'
              WHERE id=$id";

    if (!mysqli_query($conn, $query)) {
        die("Error: " . mysqli_error($conn));
    }

    header("Location: index.php");
    exit; /
}
?>
