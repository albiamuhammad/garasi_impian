<?php
session_start();

// Koneksi database
$koneksi = new mysqli("localhost", "root", "", "garasi_impian");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Validasi konfirmasi password
    if ($password !== $confirm) {
        echo "<script>alert('Konfirmasi password tidak cocok!'); window.location='registrasi.html';</script>";
        exit();
    }

    // Cek apakah email sudah terdaftar
    $check_email = $koneksi->query("SELECT * FROM users WHERE email='$email'");
    if ($check_email->num_rows > 0) {
        echo "<script>alert('Email sudah terdaftar!'); window.location='registrasi.html';</script>";
        exit();
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert data pengguna
    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password_hash')";
    
    if ($koneksi->query($query)) {

        // --- LOGIN OTOMATIS ---
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;

        // Redirect langsung ke menu.php
        echo "<script>alert('Registrasi berhasil! Selamat datang $username'); window.location='login.html';</script>";
        exit();

    } else {
        echo "<script>alert('Registrasi gagal!'); window.location='registrasi.html';</script>";
        exit();
    }
}
?>
