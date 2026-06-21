<?php
$servername = "localhost"; 
$username = "root";       
$password = "";           
$dbname = "garasi_impian"; 
// Membuat koneksi
$connection = mysqli_connect($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($connection) {
    echo "Koneksi ke database berhasil!";
} else {
    die("Koneksi gagal: " . mysqli_connect_error());
}


// Jangan lupa untuk menutup koneksi setelah selesai
// $conn->close();
?>