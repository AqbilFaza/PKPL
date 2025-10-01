<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (nama, email, password) VALUES ('$nama','$email','$password')";
    if (mysqli_query($kon, $sql)) {
        header("Location: login.php");
    } else {
        echo "Registrasi gagal: " . mysqli_error($kon);
    }
}
?>
