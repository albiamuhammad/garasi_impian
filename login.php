<?php
session_start();

// Koneksi Database
$koneksi = new mysqli("localhost", "root", "", "garasi_impian");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Cek email di database
    $result = $koneksi->query("SELECT * FROM users WHERE email='$email'");

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $row['password'])) {

            // Set session
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];

            echo "<script>alert('Login berhasil! Selamat datang ".$row['username']."'); window.location='menu.php';</script>";
        } else {
            echo "<script>alert('Password salah!'); window.location='login.html';</script>";
        }

    } else {
        echo "<script>alert('Email tidak ditemukan!'); window.location='login.html';</script>";
    }
}
?>
