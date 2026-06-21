<?php

function getConnection() {
    $host     = "localhost";
    $username = "root";
    $password = ""; // Kosongkan jika menggunakan XAMPP bawaan
    
    // UBAH BAGIAN INI SESUAI NAMA DATABASE BARUMU
    $database = "my_portfolio_db"; 

    $conn = new mysqli($host, $username, $password, $database);

    if ($conn->connect_error) {
        die("Koneksi ke database gagal: " . $conn->connect_error);
    }

    return $conn;
}