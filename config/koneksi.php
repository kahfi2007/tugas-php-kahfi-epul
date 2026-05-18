<?php
// Membuat koneksi
$conn = mysqli_connect("localhost", "root", "", "db_absensi_kelas_xipplg2");
// Cek koneksi
if ($conn->connect_error) {
die("Koneksi gagal: ". $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");