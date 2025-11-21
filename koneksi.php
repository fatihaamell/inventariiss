<?php
$mysqli = new mysqli("localhost", "root", "", "inventariss");

if ($mysqli->connect_errno) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}
?>
