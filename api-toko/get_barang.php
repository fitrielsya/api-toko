<?php
// File: get_barang.php

// Memberi tahu browser bahwa respons yang dikirim adalah format JSON
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Mengizinkan akses dari domain luar (frontend)

// Memanggil file koneksi
include 'koneksi.php';

// Membaca data dari tabel barang
$sql = "SELECT * FROM barang";
$result = $conn->query($sql);

$data = [];
if ($result->num_rows > 0) {
    // Memasukkan setiap baris data ke dalam array $data
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Menampilkan data yang dirangkai dalam format JSON
echo json_encode([
    "status" => "success",
    "data" => $data
]);

// Menutup koneksi database
$conn->close();
?>