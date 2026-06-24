<?php
  $host = getenv('DB_HOST') ?: 'localhost';
  $username = getenv('DB_USERNAME') ?: 'root';
  $password = getenv('DB_PASSWORD') ?: '';
  $dbname = getenv('DB_NAME') ?: 'db_pengaduan';

  // buat koneksi
  $conn = new mysqli($host, $username, $password, $dbname);
  
  // cek koneksi
  if ($conn->connect_error) {
    error_log($conn->connect_error);
    die("Terjadi kesalahan koneksi");
}
?>
