<?php

$host = "localhost";
$username = "root";  
$password = "";      
$database = "dieng"; 

$koneksi = new mysqli($host, $username, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi ke database 'dieng' gagal: " . $koneksi->connect_error);
}
?>