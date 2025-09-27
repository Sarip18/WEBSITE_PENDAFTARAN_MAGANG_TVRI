<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_magang_tvri";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}