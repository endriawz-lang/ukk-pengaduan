<?php
  //error_reporting(E_ALL);
  //ini_set('display_errors', 1);

  $host = 'sql100.infinityfree.com';
  $username = 'if0_41775254';
  $password = 'uQMsJXPy6ZROWwC';
  $dbname = 'if0_41775254_db_pengaduan';

  // buat koneksi
  $conn = new mysqli($host, $username, $password, $dbname);
  
  // cek koneksi
  if ($conn->connect_error) {
    error_log($conn->connect_error);
    die("Terjadi kesalahan koneksi");
}
?>