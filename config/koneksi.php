<?php
$conn = mysqli_connect("localhost:3308", "root", "", "db_orangutan");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>