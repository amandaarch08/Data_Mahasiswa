<?php
$koneksi = new mysqli("localhost", "root", "", "crud_mhs");
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?> 